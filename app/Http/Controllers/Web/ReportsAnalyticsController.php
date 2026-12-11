<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\ReportsAnalytics;

class ReportsAnalyticsController extends Controller
{
    public function __construct(ReportsAnalytics $reports)
    {
        parent::__construct($reports);
    }
}
