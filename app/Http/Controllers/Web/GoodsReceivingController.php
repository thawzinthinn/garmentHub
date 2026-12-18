<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\ConfirmGoodsReceiptRequest;
use App\Models\Quotation;
use App\Services\GoodsReceiving;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class GoodsReceivingController extends Controller
{
    private readonly GoodsReceiving $receiving;

    public function __construct(GoodsReceiving $receiving)
    {
        parent::__construct($receiving);
        $this->receiving = $receiving;
    }

    public function index(): JsonResponse|View
    {
        $modelClass = $this->receiving->getModelInstance()::class;
        $this->authorize('viewAny', $modelClass);
        $role = current_role() ?? 'guest';
        $items = $this->receiving->allByRole($role);
        $extraData = $this->receiving->getIndexData();
        $serviceName = strtolower(class_basename($this->receiving));
        $viewData = array_merge(
            [$serviceName => $this->formatModelData($items)],
            $extraData
        );

        return $this->isApiRequest()
            ? $this->apiResponse($viewData)
            : view($this->getBladePath(), $viewData);
    }

    public function details(string $roleSlug, int $quotation): View
    {
        $transfer = collect($this->receiving->getIndexData()['transferredRequests'])
            ->firstWhere('id', $quotation);

        abort_unless($transfer, 404);

        return view('role.goods-receiving.show', [
            'roleSlug' => $roleSlug,
            'transfer' => $transfer,
        ]);
    }

    public function confirm(ConfirmGoodsReceiptRequest $request, string $roleSlug, Quotation $quotation): RedirectResponse
    {
        $this->authorize('receive', $quotation);

        $data = $request->validated();
        $this->receiving->recordReceipt(
            (int) $quotation->getKey(),
            (int) $request->user()->getKey(),
            $data['received_quantity'],
            $data['rejected_quantity'],
            $data['rejection_reason'] ?? [],
            $data['receipt_note'] ?? null
        );

        return redirect()->route('role.goods-receiving.index', ['roleSlug' => $roleSlug])
            ->with('status', 'Goods receipt and item quantities recorded.');
    }
}
