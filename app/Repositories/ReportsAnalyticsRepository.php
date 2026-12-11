<?php

namespace App\Repositories;

use App\Contracts\ReportsAnalyticsInterface;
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

    public function reportsAnalyticsData(): array
    {
        $periodStart = now()->startOfMonth()->subMonths(5);

        $monthlyActivity = collect(range(0, 5))
            ->map(function (int $offset) use ($periodStart): array {
                $month = $periodStart->copy()->addMonths($offset);

                return [
                    'key' => $month->format('Y-m'),
                    'label' => $month->format('M'),
                    'businesses' => 0,
                    'suppliers' => 0,
                    'listings' => 0,
                ];
            })
            ->keyBy('key')
            ->all();

        foreach ([
            'businesses' => 'businesses',
            'suppliers' => 'supplier_profiles',
            'listings' => 'supplier_material_listings',
        ] as $activityKey => $table) {
            DB::table($table)
                ->whereBetween('created_at', [$periodStart, now()])
                ->pluck('created_at')
                ->each(function ($createdAt) use (&$monthlyActivity, $activityKey): void {
                    $monthKey = \Illuminate\Support\Carbon::parse($createdAt)->format('Y-m');

                    if (isset($monthlyActivity[$monthKey])) {
                        $monthlyActivity[$monthKey][$activityKey]++;
                    }
                });
        }

        $monthlyActivity = collect($monthlyActivity)
            ->map(function (array $month): array {
                $month['total'] = $month['businesses'] + $month['suppliers'] + $month['listings'];
                return $month;
            })
            ->values();

        return [
            'metrics' => [
                ['label' => 'Businesses', 'value' => DB::table('businesses')->count()],
                ['label' => 'Supplier profiles', 'value' => DB::table('supplier_profiles')->count()],
                ['label' => 'Material listings', 'value' => DB::table('supplier_material_listings')->count()],
            ],
            'monthly_activity' => $monthlyActivity,
        ];
    }
}
