<?php

namespace App\Repositories;

use App\Contracts\AccessRequestInterface;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AccessRequestRepository extends BaseRepository implements AccessRequestInterface
{
    public function __construct()
    {
        parent::__construct('BusinessAccessRequest');
    }

    public function allByRole(string $role)
    {
        abort_unless($role !== 'guest', 403);

        $ownedBusinessIds = DB::table('businesses')
            ->where('owner_user_id', auth()->id())
            ->select('id');

        return $this->query()
            ->where(fn ($query) => $query
                ->where('business_owner_id', auth()->id())
                ->orWhereIn('business_id', $ownedBusinessIds))
            ->latest()
            ->paginate(15);
    }

    public function accessRequestsData(int $ownerUserId): array
    {
        return DB::table('business_access_requests as requests')
            ->leftJoin('businesses', 'businesses.id', '=', 'requests.business_id')
            ->leftJoin('users', 'users.id', '=', 'requests.user_id')
            ->leftJoin('roles', 'roles.id', '=', 'requests.requested_business_role_id')
            ->leftJoin('master_data_items as statuses', 'statuses.id', '=', 'requests.request_status_id')
            ->where(function ($query) use ($ownerUserId): void {
                // Employee registration targets an owner account directly.
                // Keep the business join for older requests created before
                // business_owner_id was introduced.
                $query->where('requests.business_owner_id', $ownerUserId)
                    ->orWhere('businesses.owner_user_id', $ownerUserId);
            })
            ->orderByDesc('requests.created_at')
            ->get([
                'requests.id',
                'users.first_name',
                'users.middle_name',
                'users.last_name',
                'users.email',
                'roles.name as requested_role',
                'requests.created_at',
                'statuses.key as status_key',
                'statuses.value as status_value',
                'requests.request_reason',
            ])
            ->map(fn (object $request): array => [
                'id' => (int) $request->id,
                'name' => trim(implode(' ', array_filter([
                    $request->first_name,
                    $request->middle_name,
                    $request->last_name,
                ]))),
                'email' => $request->email,
                'role' => $request->requested_role,
                'requestDate' => $request->created_at
                    ? substr((string) $request->created_at, 0, 10)
                    : null,
                'status' => strtolower((string) ($request->status_key ?? $request->status_value ?? 'pending')),
                'message' => $request->request_reason ?? '',
            ])
            ->all();
    }

    public function businessesForEmployeeRegistration(): array
    {
        return DB::table('users as owners')
            ->leftJoin('businesses', 'businesses.owner_user_id', '=', 'owners.id')
            ->where(function ($query): void {
                $query->where('owners.account_type', 'business_owner')
                    ->orWhereIn('owners.id', $this->businessOwnerRoleUserIds());
            })
            ->orderBy('owners.first_name')
            ->orderBy('owners.last_name')
            ->select([
                'owners.id',
                'owners.first_name',
                'owners.middle_name',
                'owners.last_name',
                'owners.email',
            ])
            ->selectRaw('GROUP_CONCAT(DISTINCT businesses.business_name ORDER BY businesses.business_name SEPARATOR " / ") as business_names')
            ->selectRaw('GROUP_CONCAT(DISTINCT businesses.business_code ORDER BY businesses.business_code SEPARATOR ", ") as business_codes')
            ->selectRaw(
                '(SELECT media.id FROM media WHERE media.mediable_type = ? AND media.mediable_id = owners.id ORDER BY media.id ASC LIMIT 1) as profile_media_id',
                [User::class]
            )
            ->groupBy('owners.id', 'owners.first_name', 'owners.middle_name', 'owners.last_name', 'owners.email')
            ->get()
            ->map(fn (object $business): array => [
                'id' => (int) $business->id,
                'owner_name' => trim(implode(' ', array_filter([
                    $business->first_name,
                    $business->middle_name,
                    $business->last_name,
                ]))),
                'email' => $business->email,
                'business_name' => $business->business_names,
                'business_code' => $business->business_codes,
                'profile_photo_url' => $business->profile_media_id
                    ? route('business-owner.profile-image', ['user' => $business->id])
                    : null,
            ])
            ->all();
    }

    public function createEmployeeRegistrationRequest(int $userId, int $businessOwnerId): void
    {
        $ownerExists = DB::table('users as owners')
            ->where('owners.id', $businessOwnerId)
            ->where(function ($query): void {
                $query->where('owners.account_type', 'business_owner')
                    ->orWhereIn('owners.id', $this->businessOwnerRoleUserIds());
            })
            ->exists();
        abort_unless($ownerExists, 422, 'The selected business owner is not available for employee registration.');

        $businessId = DB::table('businesses')
            ->where('owner_user_id', $businessOwnerId)
            ->orderBy('id')
            ->value('id');

        $roleId = DB::table('roles')->where('name', 'employer')->where('guard_name', 'web')->value('id');
        $pendingStatusId = DB::table('master_data_items as items')
            ->join('master_data_categories as categories', 'categories.id', '=', 'items.master_data_category_id')
            ->where('categories.key', 'status')
            ->where('items.key', 'pending')
            ->value('items.id');
        $requestTypeId = DB::table('master_data_items as items')
            ->join('master_data_categories as categories', 'categories.id', '=', 'items.master_data_category_id')
            ->where('categories.key', 'business-access-request-type')
            ->where('items.key', 'join-business')
            ->value('items.id');

        abort_unless($roleId && $pendingStatusId && $requestTypeId, 500, 'Employee access request data is not configured.');

        DB::table('business_access_requests')->insert([
            'business_id' => $businessId,
            'business_owner_id' => $businessOwnerId,
            'user_id' => $userId,
            'request_type_id' => $requestTypeId,
            'requested_business_role_id' => $roleId,
            'request_reason' => 'Employee registration request.',
            'request_status_id' => $pendingStatusId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function reviewRequest(int $requestId, int $ownerUserId, string $decision): void
    {
        abort_unless(in_array($decision, ['approved', 'rejected'], true), 422);

        DB::transaction(function () use ($requestId, $ownerUserId, $decision): void {
            $accessRequest = DB::table('business_access_requests as requests')
                ->leftJoin('businesses', 'businesses.id', '=', 'requests.business_id')
                ->where('requests.id', $requestId)
                ->where(fn ($query) => $query
                    ->where('requests.business_owner_id', $ownerUserId)
                    ->orWhere('businesses.owner_user_id', $ownerUserId))
                ->lockForUpdate()
                ->select('requests.*')
                ->first();

            abort_unless($accessRequest, 404);

            $currentStatus = DB::table('master_data_items')
                ->where('id', $accessRequest->request_status_id)
                ->value('key');

            if ($currentStatus !== 'pending') {
                throw ValidationException::withMessages([
                    'request' => 'This join request has already been reviewed.',
                ]);
            }

            $statusId = DB::table('master_data_items as items')
                ->join('master_data_categories as categories', 'categories.id', '=', 'items.master_data_category_id')
                ->where('categories.key', 'status')
                ->where('items.key', $decision)
                ->value('items.id');

            abort_unless($statusId, 500, 'The access request status is not configured.');

            if ($decision === 'approved') {
                // In this application the owner account is the business
                // profile. Keep the approved request as the access grant;
                // create a membership row only when a separate business
                // entity already exists for legacy data.
                if ($accessRequest->business_id) {
                    $activeStatusId = DB::table('master_data_items as items')
                        ->join('master_data_categories as categories', 'categories.id', '=', 'items.master_data_category_id')
                        ->where('categories.key', 'status')
                        ->where('items.key', 'active')
                        ->value('items.id');
                    abort_unless($activeStatusId, 500, 'The active membership status is not configured.');

                    $membershipId = DB::table('business_memberships')
                        ->where('business_id', $accessRequest->business_id)
                        ->where('user_id', $accessRequest->user_id)
                        ->value('id');

                    if ($membershipId) {
                        DB::table('business_memberships')->where('id', $membershipId)->update([
                            'business_role_id' => $accessRequest->requested_business_role_id,
                            'membership_status_id' => $activeStatusId,
                            'joined_at' => now(),
                            'left_at' => null,
                            'updated_at' => now(),
                        ]);
                    } else {
                        $membershipId = DB::table('business_memberships')->insertGetId([
                            'business_id' => $accessRequest->business_id,
                            'user_id' => $accessRequest->user_id,
                            'business_role_id' => $accessRequest->requested_business_role_id,
                            'membership_status_id' => $activeStatusId,
                            'joined_at' => now(),
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }

                    DB::table('business_access_requests')->where('id', $requestId)->update([
                        'membership_id' => $membershipId,
                    ]);
                }
            }

            DB::table('business_access_requests')->where('id', $requestId)->update([
                'request_status_id' => $statusId,
                'reviewed_by' => $ownerUserId,
                'reviewed_at' => now(),
                'updated_at' => now(),
            ]);
        });
    }

    private function businessOwnerRoleUserIds()
    {
        return DB::table('model_has_roles as assignments')
            ->join('roles', 'roles.id', '=', 'assignments.role_id')
            ->where('assignments.model_type', User::class)
            ->where('roles.name', 'business_owner')
            ->select('assignments.model_id');
    }
}
