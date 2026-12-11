<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\SupplierManagement;

class PlatformSupplierManagementController extends Controller
{
    public function __construct(SupplierManagement $suppliers)
    {
        parent::__construct($suppliers);
    }
}
