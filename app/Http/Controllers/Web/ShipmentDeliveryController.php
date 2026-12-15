<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\TransferPaidMaterialRequest;
use App\Models\Quotation;
use App\Services\ShipmentDeliveries;
use Illuminate\Http\RedirectResponse;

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
}
