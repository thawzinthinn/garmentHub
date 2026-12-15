<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\GoodsReceiptReports;

class GoodsReceiptReportController extends Controller
{
    public function __construct(GoodsReceiptReports $reports)
    {
        parent::__construct($reports);
    }
}
