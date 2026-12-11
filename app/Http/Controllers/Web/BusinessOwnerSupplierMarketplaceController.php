<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\SupplierMarketplace;

class BusinessOwnerSupplierMarketplaceController extends Controller
{
    public function __construct(SupplierMarketplace $marketplace)
    {
        parent::__construct($marketplace);
    }
}
