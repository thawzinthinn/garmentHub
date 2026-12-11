<?php

namespace App\Repositories;

use App\Contracts\RfqInterface;
use App\Models\Business;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class RfqRepository extends BaseRepository implements RfqInterface
{
    public function __construct()
    {
        parent::__construct('Rfq');
    }

    public function forCurrentOwner(): Builder
    {
        $ownerUserId = Auth::id();
        abort_unless($ownerUserId, 401);

        return $this->query()
            ->where(function (Builder $query) use ($ownerUserId): void {
                $query->where('created_by', $ownerUserId)
                    ->orWhereHas('business', fn (Builder $businessQuery) => $businessQuery
                        ->where('owner_user_id', $ownerUserId));
            })
            ->with(['business', 'creator', 'status', 'items', 'recipients']);
    }

    public function allByRole(string $role)
    {
        abort_unless($role !== 'guest', 403);

        return $this->forCurrentOwner()
            ->orderByDesc('request_date')
            ->paginate(10);
    }

    public function findById(int $id)
    {
        return $this->forCurrentOwner()->findOrFail($id);
    }

    public function create(array $data): Model
    {
        $businessId = $data['business_id'] ?? null;
        $this->assertBusinessOwnership($businessId === null ? null : (int) $businessId);

        return parent::create($data);
    }

    public function update(int $id, array $data): Model
    {
        $rfq = $this->findById($id);
        $businessId = array_key_exists('business_id', $data)
            ? ($data['business_id'] === null ? null : (int) $data['business_id'])
            : ($rfq->business_id === null ? null : (int) $rfq->business_id);
        $this->assertBusinessOwnership($businessId);
        $rfq->update($data);

        return $rfq;
    }

    public function delete(int $id): bool
    {
        return (bool) $this->findById($id)->delete();
    }

    private function assertBusinessOwnership(?int $businessId): void
    {
        if ($businessId === null) {
            return;
        }

        abort_unless(
            Business::query()
                ->whereKey($businessId)
                ->where('owner_user_id', Auth::id())
                ->exists(),
            403
        );
    }
}
