<?php

namespace App\Services;

use App\Contracts\SupplierManagementInterface;

class SupplierManagement extends Common
{
    private readonly SupplierManagementInterface $suppliers;

    public function __construct(SupplierManagementInterface $suppliers)
    {
        parent::__construct($suppliers);
        $this->suppliers = $suppliers;
    }

    public function getIndexData(): array
    {
        return [
            'platformData' => $this->suppliers->supplierManagementData(),
            'roleSlug' => (string) request()->route('roleSlug', ''),
        ];
    }
}
