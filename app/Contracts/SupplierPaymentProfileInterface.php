<?php

namespace App\Contracts;

use App\Models\SupplierPaymentProfile;

interface SupplierPaymentProfileInterface extends BaseInterface
{
    public function supplierProfileId(int $userId): ?int;

    public function profilesForSupplier(int $supplierProfileId);

    public function profilesByIds(int $supplierProfileId, array $profileIds);

    public function latestForSupplier(int $supplierProfileId): ?SupplierPaymentProfile;

    public function findForSupplier(int $supplierProfileId, int $profileId): ?SupplierPaymentProfile;

    public function createForSupplier(int $supplierProfileId, array $methods, array $details): SupplierPaymentProfile;

    public function updateForSupplier(SupplierPaymentProfile $profile, array $methods, array $details): SupplierPaymentProfile;
}
