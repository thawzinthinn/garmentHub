<?php

namespace App\Repositories;

use App\Contracts\SupplierPaymentProfileInterface;
use App\Models\SupplierPaymentProfile;
use Illuminate\Support\Facades\DB;

class SupplierPaymentProfileRepository extends BaseRepository implements SupplierPaymentProfileInterface
{
    public function __construct()
    {
        parent::__construct('SupplierPaymentProfile');
    }

    public function supplierProfileId(int $userId): ?int
    {
        $supplierId = DB::table('supplier_profiles')
            ->where('user_id', $userId)
            ->value('id');

        return $supplierId === null ? null : (int) $supplierId;
    }

    public function profilesForSupplier(int $supplierProfileId)
    {
        return SupplierPaymentProfile::query()
            ->where('supplier_profile_id', $supplierProfileId)
            ->latest()
            ->get();
    }

    public function profilesByIds(int $supplierProfileId, array $profileIds)
    {
        return SupplierPaymentProfile::query()
            ->where('supplier_profile_id', $supplierProfileId)
            ->whereIn('id', $profileIds)
            ->get();
    }

    public function latestForSupplier(int $supplierProfileId): ?SupplierPaymentProfile
    {
        return SupplierPaymentProfile::query()
            ->where('supplier_profile_id', $supplierProfileId)
            ->latest('id')
            ->first();
    }

    public function findForSupplier(int $supplierProfileId, int $profileId): ?SupplierPaymentProfile
    {
        return SupplierPaymentProfile::query()
            ->where('supplier_profile_id', $supplierProfileId)
            ->whereKey($profileId)
            ->first();
    }

    public function createForSupplier(int $supplierProfileId, array $methods, array $details): SupplierPaymentProfile
    {
        return SupplierPaymentProfile::query()->create([
            'supplier_profile_id' => $supplierProfileId,
            'methods' => array_values(array_unique($methods)),
            'details' => $details,
        ]);
    }

    public function updateForSupplier(SupplierPaymentProfile $profile, array $methods, array $details): SupplierPaymentProfile
    {
        $profile->update([
            'methods' => array_values(array_unique($methods)),
            'details' => $details,
        ]);

        return $profile->refresh();
    }

    public function allByRole(string $role)
    {
        return SupplierPaymentProfile::query()
            ->whereHas('supplierProfile', fn ($query) => $query->where('user_id', auth()->id()))
            ->latest()
            ->paginate(10);
    }
}
