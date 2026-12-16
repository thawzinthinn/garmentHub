<?php

namespace App\Services;

use App\Contracts\BusinessManagementInterface;

class BusinessManagement extends Common
{
    private readonly BusinessManagementInterface $businesses;

    public function __construct(BusinessManagementInterface $businesses)
    {
        parent::__construct($businesses);
        $this->businesses = $businesses;
    }

    public function getIndexData(): array
    {
        return [
            'platformData' => $this->businesses->businessManagementData(),
            'roleSlug' => (string) request()->route('roleSlug', ''),
        ];
    }
}
