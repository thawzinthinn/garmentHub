<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\AccessRequests;

class AccessRequestController extends Controller
{
    public function __construct(AccessRequests $requests)
    {
        parent::__construct($requests);
    }
}
