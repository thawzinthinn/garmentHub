<?php

namespace App\Repositories;

use App\Contracts\ReportsAnalyticsInterface;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ReportsAnalyticsRepository extends BaseRepository implements ReportsAnalyticsInterface
{
    public function __construct()
    {
        parent::__construct('Business');
    }

    public function allByRole(string $role)
    {
        abort_unless($role !== 'guest', 403);

        return $this->query()->latest()->paginate(15);
    }

    public function reportsAnalyticsData(Carbon $start, Carbon $end, Carbon $previousStart, Carbon $previousEnd): array
    {
        $trackedTables = [
            'businesses' => 'businesses',
            'suppliers' => 'supplier_profiles',
            'listings' => 'supplier_material_listings',
        ];

        $monthlyActivity = collect();
        $cursor = $start->copy()->startOfMonth();
        $lastMonth = $end->copy()->startOfMonth();
        while ($cursor->lessThanOrEqualTo($lastMonth)) {
            $monthlyActivity->put($cursor->format('Y-m'), [
                'key' => $cursor->format('Y-m'),
                'label' => $cursor->format('M Y'),
                'businesses' => 0,
                'suppliers' => 0,
                'listings' => 0,
                'total' => 0,
            ]);
            $cursor->addMonth();
        }

        $metrics = [];
        foreach ($trackedTables as $key => $table) {
            $allTime = DB::table($table)->count();
            $currentCount = DB::table($table)->whereBetween('created_at', [$start, $end])->count();
            $previousCount = DB::table($table)->whereBetween('created_at', [$previousStart, $previousEnd])->count();

            $metrics[] = [
                'key' => $key,
                'label' => match ($key) {
                    'businesses' => 'Business accounts',
                    'suppliers' => 'Supplier profiles',
                    default => 'Material listings',
                },
                'all_time' => (int) $allTime,
                'in_period' => (int) $currentCount,
                'change_pct' => $previousCount > 0
                    ? round((($currentCount - $previousCount) / $previousCount) * 100, 1)
                    : null,
                'previous_count' => (int) $previousCount,
            ];

            $monthlyCounts = DB::table($table)
                ->whereBetween('created_at', [$start, $end])
                ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as month_key, COUNT(*) as total")
                ->groupBy('month_key')
                ->pluck('total', 'month_key');

            foreach ($monthlyCounts as $monthKey => $count) {
                if ($monthlyActivity->has($monthKey)) {
                    $month = $monthlyActivity->get($monthKey);
                    $month[$key] = (int) $count;
                    $month['total'] += (int) $count;
                    $monthlyActivity->put($monthKey, $month);
                }
            }
        }

        $monthlyActivity = $monthlyActivity->values();

        return [
            'metrics' => $metrics,
            'period_total' => $monthlyActivity->sum('total'),
            'range_start' => $start->toDateString(),
            'range_end' => $end->toDateString(),
            'monthly_activity' => $monthlyActivity,
        ];
    }
}
