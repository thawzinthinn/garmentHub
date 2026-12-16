<?php

namespace App\Services;

use App\Contracts\ReportsAnalyticsInterface;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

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
        $filters = request()->validate([
            'period' => ['nullable', Rule::in(['30d', '90d', '6m', '12m', 'custom'])],
            'from' => ['nullable', 'required_if:period,custom', 'date', 'before_or_equal:today'],
            'to' => ['nullable', 'required_if:period,custom', 'date', 'after_or_equal:from', 'before_or_equal:today'],
        ]);

        $period = $filters['period'] ?? '6m';
        $end = now()->endOfDay();

        if ($period === 'custom') {
            $start = Carbon::parse($filters['from'])->startOfDay();
            $end = Carbon::parse($filters['to'])->endOfDay();
            abort_if($start->diffInDays($end->copy()->startOfDay()) > 730, 422, 'Custom report ranges are limited to 24 months.');
        } else {
            $start = match ($period) {
                '30d' => now()->subDays(29)->startOfDay(),
                '90d' => now()->subDays(89)->startOfDay(),
                '12m' => now()->startOfMonth()->subMonths(11),
                default => now()->startOfMonth()->subMonths(5),
            };
        }

        $durationDays = $start->copy()->startOfDay()->diffInDays($end->copy()->startOfDay()) + 1;
        $previousEnd = $start->copy()->startOfDay()->subSecond();
        $previousStart = $start->copy()->startOfDay()->subDays($durationDays);

        return [
            'platformData' => $this->reports->reportsAnalyticsData($start, $end, $previousStart, $previousEnd),
            'filters' => [
                'period' => $period,
                'from' => $start->format('Y-m-d'),
                'to' => $end->format('Y-m-d'),
            ],
            'roleSlug' => (string) request()->route('roleSlug'),
        ];
    }

    public function exportCsvData(): array
    {
        $data = $this->getIndexData();

        return [
            'filters' => $data['filters'],
            'activity' => $data['platformData']['monthly_activity'],
        ];
    }
}
