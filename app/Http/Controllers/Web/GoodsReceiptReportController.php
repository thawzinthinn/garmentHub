<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\GoodsReceiptReports;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class GoodsReceiptReportController extends Controller
{
    public function __construct(GoodsReceiptReports $reports)
    {
        parent::__construct($reports);
    }

    public function reviewPage(string $roleSlug, int $receipt): \Illuminate\Contracts\View\View
    {
        $data = $this->service->getIndexData();
        $record = collect($data['receipts'])->firstWhere('id', $receipt);
        abort_unless($record, 404);
        abort_unless(collect($record['items'])->contains(fn (array $item): bool => $item['rejected_quantity'] > 0), 404);

        return view('role.goods-receipt-report.review', [
            'receipt' => $record,
            'roleSlug' => $roleSlug,
        ]);
    }

    public function reviewDamage(Request $request, string $roleSlug, int $receipt): RedirectResponse
    {
        abort_unless($request->user()?->can('view goods receiving'), 403);
        $data = $request->validate(['review_note' => ['nullable', 'string', 'max:1000']]);

        $this->service->reviewDamageReport($receipt, (int) $request->user()->getKey(), $data['review_note'] ?? null);

        return redirect()->route('role.goods-receipt-report.review', ['roleSlug' => $roleSlug, 'receipt' => $receipt])
            ->with('status', 'Damage report reviewed and forwarded to the supplier.');
    }
}
