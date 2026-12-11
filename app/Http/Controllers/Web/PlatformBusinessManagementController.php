<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\BusinessManagement;

class PlatformBusinessManagementController extends Controller
{
    public function __construct(BusinessManagement $businesses)
    {
        parent::__construct($businesses);
    }
}
