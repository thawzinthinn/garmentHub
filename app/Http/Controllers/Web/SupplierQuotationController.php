<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\DeclineSupplierRfqRequest;
use App\Http\Requests\StoreSupplierQuotationRequest;
use App\Services\SupplierQuotations;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SupplierQuotationController extends Controller
{
    public function __construct(private readonly SupplierQuotations $quotations)
    {
        parent::__construct();
    }

    public function submitQuotation(StoreSupplierQuotationRequest $request): JsonResponse
    {
        $data = $request->validated();
        $quotation = $this->quotations->submit((int) $request->user()->getKey(), $data);

        return response()->json([
            'message' => __('Quotation submitted to the Business Owner.'),
            'data' => $quotation,
        ]);
    }

    public function decline(DeclineSupplierRfqRequest $request, int $rfqRecipient): JsonResponse
    {
        $this->quotations->decline(
            (int) $request->user()->getKey(),
            $rfqRecipient,
            $request->validated('reason')
        );

        return response()->json(['message' => __('RFQ declined successfully.')]);
    }

}
