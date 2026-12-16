<?php

namespace App\Contracts;

use Illuminate\Support\Carbon;

interface ReportsAnalyticsInterface extends BaseInterface
{
    public function reportsAnalyticsData(Carbon $start, Carbon $end, Carbon $previousStart, Carbon $previousEnd): array;
}
