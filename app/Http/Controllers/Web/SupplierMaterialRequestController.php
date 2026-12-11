<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\SupplierMaterialRequests;

class SupplierMaterialRequestController extends Controller
{
    public function __construct(SupplierMaterialRequests $requests)
    {
        parent::__construct($requests);
    }
}
