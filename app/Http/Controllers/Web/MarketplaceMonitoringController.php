<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\MarketplaceMonitoring;

class MarketplaceMonitoringController extends Controller
{
    public function __construct(MarketplaceMonitoring $monitoring)
    {
        parent::__construct($monitoring);
    }
}
