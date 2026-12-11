<?php

namespace App\Repositories;

use App\Contracts\CustomerInterface;
use App\Models\Customer;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CustomerRepository extends BaseRepository implements CustomerInterface
{
    public function __construct()
    {
        parent::__construct('Customer');
    }

    public function forCurrentOwner(): Builder
    {
        $ownerId = Auth::id();
        abort_unless($ownerId, 401);

        return $this->query()
            ->whereIn('business_id', function ($query) use ($ownerId): void {
                $query->select('id')
                    ->from('businesses')
                    ->where('owner_user_id', $ownerId);
            });
    }

    public function businessesForCurrentOwner(): Collection
    {
        $ownerId = Auth::id();
        abort_unless($ownerId, 401);

        return collect([$this->businessForCurrentOwner()]);
    }

    public function businessForCurrentOwner(): object
    {
        $user = Auth::user();
        abort_unless($user, 401);

        $business = DB::table('businesses')->where('owner_user_id', $user->id)->first();
        if ($business) return $business;

        $statusId = DB::table('master_data_items as items')
            ->join('master_data_categories as categories', 'categories.id', '=', 'items.master_data_category_id')
            ->where('categories.key', 'business-status')->where('items.key', 'active')->value('items.id');
        abort_unless($statusId, 500, 'Active business status is not configured.');

        $baseName = trim((string) ($user->first_name ?? ''));
        $baseName = $baseName !== '' ? $baseName . "'s Business" : Str::before((string) $user->email, '@');
        $id = DB::table('businesses')->insertGetId([
            'owner_user_id' => $user->id,
            'business_name' => $baseName ?: 'My Business',
            'business_code' => 'BUS-' . strtoupper(Str::random(10)),
            'business_email' => $user->email,
            'business_status_id' => $statusId,
            'created_at' => now(), 'updated_at' => now(),
        ]);

        return DB::table('businesses')->where('id', $id)->first();
    }

    public function allByRole(string $role)
    {
        abort_unless($role !== 'guest', 403);

        return $this->forCurrentOwner()
            ->with(['business:id,business_name', 'status:id,key,value'])
            ->orderBy('customer_name')
            ->paginate(10);
    }

    public function findById(int $id): Model
    {
        return $this->forCurrentOwner()->findOrFail($id);
    }

    public function create(array $data): Model
    {
        $data['business_id'] = $this->businessForCurrentOwner()->id;

        return parent::create($data);
    }

    public function update(int $id, array $data): Model
    {
        $customer = $this->findById($id);

        $data['business_id'] = $this->businessForCurrentOwner()->id;

        $customer->update($data);

        return $customer->refresh();
    }

    public function delete(int $id): bool
    {
        return (bool) $this->findById($id)->delete();
    }

    private function assertOwnedBusiness(int $businessId): void
    {
        abort_unless(
            DB::table('businesses')
                ->where('id', $businessId)
                ->where('owner_user_id', Auth::id())
                ->exists(),
            403
        );
    }
}
