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
        $businesses = DB::table('businesses as businesses')
            ->join('users as owners', 'owners.id', '=', 'businesses.owner_user_id')
            ->leftJoin('master_data_items as statuses', 'statuses.id', '=', 'businesses.business_status_id')
            ->select([
                'businesses.id', 'businesses.business_name', 'businesses.business_code',
                'businesses.business_email', 'businesses.business_phone', 'businesses.created_at',
                'owners.first_name as owner_first_name', 'owners.last_name as owner_last_name',
                'owners.email as owner_email', 'statuses.value as status', 'statuses.key as status_key',
            ])
            ->latest('businesses.created_at')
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
                $business->owner_name = trim(
                    $business->owner_first_name . ' ' . $business->owner_last_name
                ) ?: '—';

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
