<?php

namespace App\Repositories;

use App\Contracts\BusinessManagementInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BusinessManagementRepository extends BaseRepository implements BusinessManagementInterface
{
    public function __construct()
    {
        parent::__construct('Business');
    }

    public function allByRole(string $role)
    {
        abort_unless($role !== 'guest', 403);

        return $this->query()->latest()->paginate(15);
    }

    public function businessManagementData(): array
    {
        $businessOwnerIds = DB::table('model_has_roles as assignments')
            ->join('roles', 'roles.id', '=', 'assignments.role_id')
            ->where('assignments.model_type', \App\Models\User::class)
            ->where('roles.name', 'business_owner')
            ->select('assignments.model_id');

        // Include registered owner accounts even before they create a business profile.
        $businesses = DB::table('users as owners')
            ->leftJoin('businesses as businesses', 'businesses.owner_user_id', '=', 'owners.id')
            ->leftJoin('master_data_items as statuses', 'statuses.id', '=', 'businesses.business_status_id')
            ->where(function ($query) use ($businessOwnerIds) {
                $query->where('owners.account_type', 'business_owner')
                    ->orWhereIn('owners.id', $businessOwnerIds)
                    ->orWhereNotNull('businesses.id');
            })
            ->select([
                'businesses.id', 'businesses.business_code',
                'owners.first_name as owner_first_name', 'owners.middle_name as owner_middle_name',
                'owners.last_name as owner_last_name', 'owners.email as owner_email',
                'owners.phone as owner_phone',
                'statuses.value as status', 'statuses.key as status_key',
            ])
            ->selectRaw('COALESCE(businesses.created_at, owners.created_at) as created_at')
            ->selectRaw("COALESCE(NULLIF(businesses.business_name, ''), NULLIF(CONCAT_WS(' ', owners.first_name, owners.middle_name, owners.last_name), ''), owners.email) as business_name")
            ->selectRaw('COALESCE(businesses.business_email, owners.email) as business_email')
            ->selectRaw('COALESCE(businesses.business_phone, owners.phone) as business_phone')
            ->orderByDesc(DB::raw('COALESCE(businesses.created_at, owners.created_at)'))
            ->get();

        $statusCounts = DB::table('businesses as businesses')
            ->leftJoin('master_data_items as statuses', 'statuses.id', '=', 'businesses.business_status_id')
            ->selectRaw('statuses.key as status_key, COUNT(*) as total')
            ->groupBy('statuses.key')
            ->pluck('total', 'status_key');

        return [
            'metrics' => [
                'total' => $businesses->count(),
                'active' => (int) ($statusCounts['active'] ?? 0),
                'inactive' => (int) ($statusCounts['inactive'] ?? 0),
                'suspended' => (int) ($statusCounts['suspended'] ?? 0),
            ],
            'businesses' => $businesses->map(function ($business) {
                $business->owner_name = trim(implode(' ', array_filter([
                    $business->owner_first_name,
                    $business->owner_middle_name,
                    $business->owner_last_name,
                ]))) ?: '—';

                $business->initials = Str::of($business->business_name)
                    ->explode(' ')
                    ->filter()
                    ->take(2)
                    ->map(fn ($part) => Str::upper(Str::substr($part, 0, 1)))
                    ->implode('');

                return $business;
            }),
        ];
    }
}
