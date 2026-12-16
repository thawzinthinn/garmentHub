<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\RecordRfqPaymentRequest;
use App\Http\Requests\ReviewSupplierPaymentRequest;
use App\Models\Rfq;
use App\Services\RfqPaymentService;
use App\Services\Rfqs;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RfqController extends Controller
{
    public function __construct(
        Rfqs $rfqs,
        private readonly RfqPaymentService $paymentService
    ) {
        parent::__construct($rfqs);
    }

    public function store(Request $request): JsonResponse
    {
        $this->authorize('create', Rfq::class);

        $rfq = $this->service->create($this->getValidatedData($request));

        return response()->json([
            'message' => __('RFQ submitted successfully.'),
            'data' => $rfq,
        ], 201);
    }

    public function paymentPage(Request $request, string $roleSlug, int $id): View
    {
        $rfq = $this->service->findById($id);
        $this->authorize('view', $rfq);

        return view('rfqs.payment', $this->service->paymentPageData(
            $id,
            (int) $request->user()->getKey(),
            $roleSlug
        ));
    }

    public function recordPayment(RecordRfqPaymentRequest $request, int $id): JsonResponse|RedirectResponse
    {
        $rfqModel = Rfq::query()->findOrFail($id);
        $this->authorize('view', $rfqModel);
        $data = $request->validated();
        $transactionId = $this->paymentService->record(
            $id,
            (int) $data['quotation_id'],
            (int) $request->user()->id,
            $data,
            $request->file('screenshot')
        );

        if (!$request->expectsJson()) {
            return redirect()->route('rfqs.index', ['roleSlug' => (string) ($request->input('roleSlug') ?: $request->route('roleSlug'))])
                ->with('status', __('Payment record saved and awaiting supplier verification.'));
        }

        return response()->json(['message' => __('Payment record saved.'), 'id' => $transactionId]);
    }

    public function reviewPayment(ReviewSupplierPaymentRequest $request, int $id)
    {
        $data = $request->validated();
        $this->paymentService->review($id, (int) $request->user()->id, $data['decision'], $data['response'] ?? null);
        if (!$request->expectsJson()) {
            return back()->with('status', __('Payment record reviewed.'));
        }
        return response()->json(['message' => __('Payment record reviewed.'), 'status' => $data['decision']]);
    }
}
