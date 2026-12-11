<?php

namespace App\Repositories;

use App\Contracts\AccessRequestInterface;
use Illuminate\Support\Facades\DB;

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
            ->whereIn('business_id', $ownedBusinessIds)
            ->latest()
            ->paginate(15);
    }

    public function accessRequestsData(int $ownerUserId): array
    {
        return DB::table('business_access_requests as requests')
            ->join('businesses', 'businesses.id', '=', 'requests.business_id')
            ->join('users', 'users.id', '=', 'requests.user_id')
            ->join('roles', 'roles.id', '=', 'requests.requested_business_role_id')
            ->leftJoin('master_data_items as statuses', 'statuses.id', '=', 'requests.request_status_id')
            ->where('businesses.owner_user_id', $ownerUserId)
            ->orderByDesc('requests.created_at')
            ->get([
                'requests.id',
                'users.first_name',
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
                'name' => trim($request->first_name . ' ' . $request->last_name),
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
}
