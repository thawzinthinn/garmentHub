<?php

namespace App\Services;

use App\Contracts\ReportsAnalyticsInterface;

class ReportsAnalytics extends Common
{
    private readonly ReportsAnalyticsInterface $reports;

    public function __construct(ReportsAnalyticsInterface $reports)
    {
        parent::__construct($reports);
        $this->reports = $reports;
    }

    public function getIndexData(): array
    {
        return [
            'platformData' => $this->reports->reportsAnalyticsData(),
            'roleSlug' => (string) request()->route('roleSlug'),
        ];
    }
}
