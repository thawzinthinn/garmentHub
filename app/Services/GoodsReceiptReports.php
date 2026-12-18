<?php

namespace App\Services;

use App\Contracts\GoodsReceivingInterface;
use App\Models\Quotation;
use Illuminate\Pagination\LengthAwarePaginator;

class GoodsReceiptReports extends Common
{
    private readonly GoodsReceivingInterface $receipts;

    public function __construct(GoodsReceivingInterface $receipts)
    {
        parent::__construct($receipts);
        $this->receipts = $receipts;
    }

    public function getModelInstance(): Quotation
    {
        return $this->receipts->getModelInstance();
    }

    public function allByRole(?string $role = null)
    {
        // Report data is already scoped to the current business owner below.
        return collect();
    }

    public function reviewDamageReport(int $receiptId, int $ownerUserId, ?string $note): void
    {
        $this->receipts->reviewDamageReport($receiptId, $ownerUserId, $note);
    }

    public function getIndexData(): array
    {
        $receipts = $this->receipts->historyForBusinessOwner((int) auth()->id());
        $items = collect($receipts)->flatMap(fn (array $receipt) => $receipt['items']);
        $totalsByUnit = $items
            ->groupBy(fn (array $item): string => trim($item['unit']) !== '' ? $item['unit'] : 'Units')
            ->map(fn ($unitItems): array => [
                'unit' => $unitItems->first()['unit'] ?: 'Units',
                'accepted_quantity' => (float) $unitItems->sum('accepted_quantity'),
                'rejected_quantity' => (float) $unitItems->sum('rejected_quantity'),
            ])->values()->all();

        $receiptCollection = collect($receipts);
        $perPage = 2;
        $page = LengthAwarePaginator::resolveCurrentPage();
        $receiptPages = new LengthAwarePaginator(
            $receiptCollection->forPage($page, $perPage)->values(),
            $receiptCollection->count(),
            $perPage,
            $page,
            ['path' => LengthAwarePaginator::resolveCurrentPath(), 'query' => request()->query()]
        );

        return [
            'receipts' => $receipts,
            'receiptPages' => $receiptPages,
            'totalsByUnit' => $totalsByUnit,
            'summary' => [
                'receipt_count' => count($receipts),
                'line_count' => $items->count(),
                'rejected_line_count' => $items->filter(fn (array $item): bool => $item['rejected_quantity'] > 0)->count(),
            ],
            'roleSlug' => (string) request()->route('roleSlug'),
        ];
    }
}
