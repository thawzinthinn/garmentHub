<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\SaveSupplierPaymentProfileRequest;
use App\Http\Requests\DeclineSupplierRfqRequest;
use App\Http\Requests\StoreSupplierQuotationRequest;
use App\Services\SupplierPaymentProfileService;
use App\Services\SupplierQuotations;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SupplierQuotationController extends Controller
{
    public function __construct(private readonly SupplierPaymentProfileService $paymentProfiles, private readonly SupplierQuotations $quotations)
    {
        parent::__construct();
    }

    public function savePaymentProfile(SaveSupplierPaymentProfileRequest $request): JsonResponse
    {
        $profile = $this->paymentProfiles->save(
            (int) $request->user()->id,
            $request->validated(),
            $request->file('qr_files', [])
        );

        return response()->json(['message' => __('Payment profile saved.')] + $profile);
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