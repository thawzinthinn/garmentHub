<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\TransferPaidMaterialRequest;
use App\Http\Requests\RespondToGoodsReceiptRequest;
use App\Models\Quotation;
use App\Services\ShipmentDeliveries;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ShipmentDeliveryController extends Controller
{
    private readonly ShipmentDeliveries $shipments;

    public function __construct(ShipmentDeliveries $shipments)
    {
        parent::__construct($shipments);
        $this->shipments = $shipments;
    }

    public function transfer(TransferPaidMaterialRequest $request, string $roleSlug, Quotation $quotation): RedirectResponse
    {
        $this->authorize('transfer', $quotation);

        $this->shipments->transferPaidRequest(
            (int) $quotation->getKey(),
            (int) $request->user()->getKey(),
            $request->validated('transfer_note')
        );

        return redirect()->route('role.shipments-delivery.index', ['roleSlug' => $roleSlug])
            ->with('status', __('Paid material request marked as transferred.'));
    }

    public function respond(RespondToGoodsReceiptRequest $request, string $roleSlug, Quotation $quotation): RedirectResponse
    {
        $this->shipments->respondToGoodsReceipt(
            (int) $quotation->getKey(),
            (int) $request->user()->getKey(),
            $request->validated('delivery_response'),
            $request->validated('expected_remaining_delivery_date'),
            $request->validated('delivery_response_note')
        );

        return redirect()->route('role.shipments-delivery.show', ['roleSlug' => $roleSlug, 'quotation' => $quotation->getKey()])
            ->with('status', __('Delivery response sent to the business owner.'));
    }

    public function details(string $roleSlug, Quotation $quotation): View
    {
        return view('role.shipments-delivery.show', [
            'shipment' => $this->shipments->getSupplierShipmentDetails(
                (int) $quotation->getKey(),
                (int) request()->user()->getKey()
            ),
            'roleSlug' => $roleSlug,
        ]);
    }
}
