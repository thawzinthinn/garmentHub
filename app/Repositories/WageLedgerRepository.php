<?php

namespace App\Repositories;

use App\Contracts\WageLedgerInterface;
use App\Models\WageLedgerEntry;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class WageLedgerRepository extends BaseRepository implements WageLedgerInterface
{
    public function __construct()
    {
        parent::__construct('WageLedgerEntry');
    }

    public function allByRole(string $role)
    {
        return $this->query()->where('business_owner_id', auth()->id())
            ->with('employee:id,first_name,middle_name,last_name')
            ->orderByDesc('work_date')->orderByDesc('id')->paginate(15);
    }

    public function findById(int $id): Model
    {
        return $this->query()->where('business_owner_id', auth()->id())->findOrFail($id);
    }

    public function create(array $data): Model
    {
        $ownerId = (int) auth()->id();
        $this->assertApprovedEmployee($ownerId, (int) $data['employee_id']);
        $data['business_owner_id'] = $ownerId;

        return DB::transaction(function () use ($data, $ownerId): Model {
            $entry = parent::create($data);
            $notificationTypeId = DB::table('master_data_items as statuses')
                ->join('master_data_categories as categories', 'categories.id', '=', 'statuses.master_data_category_id')
                ->where('categories.key', 'status')
                ->where('statuses.key', 'pending')
                ->value('statuses.id');

            if ($notificationTypeId) {
                DB::table('notifications')->insert([
                    'user_id' => $entry->employee_id,
                    'notification_type_id' => $notificationTypeId,
                    'title' => 'Wage payment recorded',
                    'message' => 'Your business owner recorded a wage payment of MMK '
                        . number_format((float) $entry->amount, 2)
                        . ' for ' . $entry->work_date->toDateString() . '.',
                    'related_type' => 'employer_wage_entry',
                    'related_id' => $entry->getKey(),
                    'created_at' => now(),
                ]);
            }

            return $entry;
        });
    }

    public function update(int $id, array $data): Model
    {
        $ownerId = (int) auth()->id();
        $entry = $this->findById($id);
        $this->assertApprovedEmployee($ownerId, (int) ($data['employee_id'] ?? $entry->employee_id));
        unset($data['business_owner_id']);
        $data['employee_accepted_at'] = null;
        $entry->update($data);

        return $entry->refresh();
    }

    public function delete(int $id): bool
    {
        return (bool) $this->findById($id)->delete();
    }

    public function employees(int $ownerId): array
    {
        return DB::table('business_access_requests as requests')
            ->join('master_data_items as statuses', 'statuses.id', '=', 'requests.request_status_id')
            ->join('master_data_categories as categories', 'categories.id', '=', 'statuses.master_data_category_id')
            ->join('roles', 'roles.id', '=', 'requests.requested_business_role_id')
            ->join('users', 'users.id', '=', 'requests.user_id')
            ->where('requests.business_owner_id', $ownerId)
            ->where('roles.name', 'employer')
            ->where('categories.key', 'status')->where('statuses.key', 'approved')
            ->select('users.id', 'users.first_name', 'users.middle_name', 'users.last_name')
            ->distinct()->orderBy('users.first_name')->get()
            ->map(fn ($employee): array => [
                'id' => (int) $employee->id,
                'name' => trim(implode(' ', array_filter([$employee->first_name, $employee->middle_name, $employee->last_name]))),
            ])->all();
    }

    public function entries(int $ownerId): array
    {
        return $this->query()->with('employee:id,first_name,middle_name,last_name')
            ->where('business_owner_id', $ownerId)->orderByDesc('work_date')->orderByDesc('id')->get()
            ->map(fn (WageLedgerEntry $entry): array => [
                'id' => (int) $entry->id,
                'employee_id' => (int) $entry->employee_id,
                'employee' => trim(implode(' ', array_filter([
                    $entry->employee?->first_name,
                    $entry->employee?->middle_name,
                    $entry->employee?->last_name,
                ]))),
                'date' => $entry->work_date->toDateString(),
                'amount' => (float) $entry->amount,
                'notes' => $entry->notes,
                'accepted_at' => $entry->employee_accepted_at?->toIso8601String(),
            ])->all();
    }

    public function entriesForEmployee(int $employeeId): array
    {
        return $this->query()->with('owner:id,first_name,middle_name,last_name')
            ->where('employee_id', $employeeId)->orderByDesc('work_date')->orderByDesc('id')->get()
            ->map(fn (WageLedgerEntry $entry): array => [
                'id' => (int) $entry->id,
                'business_owner' => trim(implode(' ', array_filter([
                    $entry->owner?->first_name,
                    $entry->owner?->middle_name,
                    $entry->owner?->last_name,
                ]))),
                'date' => $entry->work_date->toDateString(),
                'amount' => (float) $entry->amount,
                'notes' => $entry->notes,
                'accepted_at' => $entry->employee_accepted_at?->toIso8601String(),
            ])->all();
    }

    public function employeeEntry(int $entryId, int $employeeId): WageLedgerEntry
    {
        return $this->query()->where('employee_id', $employeeId)->findOrFail($entryId);
    }

    public function acceptForEmployee(int $entryId, int $employeeId): void
    {
        $entry = $this->employeeEntry($entryId, $employeeId);
        if ($entry->employee_accepted_at === null) {
            $entry->forceFill(['employee_accepted_at' => now()])->save();
        }
    }

    private function assertApprovedEmployee(int $ownerId, int $employeeId): void
    {
        $approved = DB::table('business_access_requests as requests')
            ->join('master_data_items as statuses', 'statuses.id', '=', 'requests.request_status_id')
            ->join('master_data_categories as categories', 'categories.id', '=', 'statuses.master_data_category_id')
            ->join('roles', 'roles.id', '=', 'requests.requested_business_role_id')
            ->where('requests.business_owner_id', $ownerId)->where('requests.user_id', $employeeId)
            ->where('roles.name', 'employer')
            ->where('categories.key', 'status')->where('statuses.key', 'approved')->exists();

        if (! $approved) {
            throw ValidationException::withMessages([
                'employee_id' => 'Select an active Production & Inventory Manager approved to join your business.',
            ]);
        }
    }
}
