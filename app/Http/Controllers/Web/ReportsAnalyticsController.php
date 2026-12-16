<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\ReportsAnalytics;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportsAnalyticsController extends Controller
{
    private readonly ReportsAnalytics $reports;

    public function __construct(ReportsAnalytics $reports)
    {
        parent::__construct($reports);
        $this->reports = $reports;
    }

    public function export(string $roleSlug): StreamedResponse
    {
        $report = $this->reports->exportCsvData();
        $filters = $report['filters'];
        $activity = $report['activity'];
        $filename = 'platform-activity-' . $filters['from'] . '-to-' . $filters['to'] . '.csv';

        return response()->streamDownload(function () use ($filters, $activity): void {
            $output = fopen('php://output', 'w');
            fputcsv($output, ['Platform activity report']);
            fputcsv($output, ['Date range', $filters['from'] . ' to ' . $filters['to']]);
            fputcsv($output, []);
            fputcsv($output, ['Month', 'Business accounts', 'Supplier profiles', 'Material listings', 'Total activity']);

            foreach ($activity as $month) {
                fputcsv($output, [
                    $month['label'],
                    $month['businesses'],
                    $month['suppliers'],
                    $month['listings'],
                    $month['total'],
                ]);
            }

            fclose($output);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
