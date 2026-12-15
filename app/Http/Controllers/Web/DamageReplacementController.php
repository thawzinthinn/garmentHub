<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\DamageReplacements;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DamageReplacementController extends Controller
{
    public function __construct(private readonly DamageReplacements $replacements)
    {
        parent::__construct($replacements);
    }

    public function supplierIndex(Request $request, string $roleSlug): View
    {
        return view('supplier.damage_reports.index', [
            'reports' => $this->replacements->supplierReports((int) $request->user()->getKey()),
            'roleSlug' => $roleSlug,
        ]);
    }

    public function supplierShow(Request $request, string $roleSlug, int $receipt): View
    {
        return view('supplier.damage_reports.show', [
            'report' => $this->replacements->supplierReport($receipt, (int) $request->user()->getKey()),
            'roleSlug' => $roleSlug,
        ]);
    }

    public function storeSupplierDelivery(Request $request, string $roleSlug, int $receipt): RedirectResponse
    {
        $data = $request->validate([
            'quantities' => ['required', 'array', 'min:1'],
            'quantities.*' => ['required', 'numeric', 'min:0'],
            'supplier_note' => ['nullable', 'string', 'max:1000'],
        ]);
        $this->replacements->createSupplierDelivery(
            $receipt,
            (int) $request->user()->getKey(),
            $data['quantities'],
            $data['supplier_note'] ?? null
        );

        return redirect()->route('role.shipments-delivery.index', ['roleSlug' => $roleSlug])
            ->with('status', 'Replacement shipment created. Mark it as transferred when it is sent to the business.');
    }

    public function transferSupplierDelivery(Request $request, string $roleSlug, int $delivery): RedirectResponse
    {
        $receipt = $this->replacements->transferSupplierDelivery($delivery, (int) $request->user()->getKey());

        return redirect()->route('role.shipments-delivery.index', ['roleSlug' => $roleSlug])
            ->with('status', 'Replacement shipment marked as transferred to the business.');
    }

    public function employeeIndex(Request $request, string $roleSlug): View
    {
        return view('role.replacement-deliveries.index', [
            'deliveries' => $this->replacements->employeeDeliveries((int) $request->user()->getKey()),
            'roleSlug' => $roleSlug,
        ]);
    }

    public function employeeShow(Request $request, string $roleSlug, int $delivery): View
    {
        $record = collect($this->replacements->employeeDeliveries((int) $request->user()->getKey()))
            ->firstWhere('id', $delivery);
        abort_unless($record, 404);

        return view('role.replacement-deliveries.show', [
            'delivery' => $record,
            'roleSlug' => $roleSlug,
        ]);
    }

    public function receive(Request $request, string $roleSlug, int $delivery): RedirectResponse
    {
        $data = $request->validate([
            'received_quantity' => ['required', 'array', 'min:1'],
            'received_quantity.*' => ['required', 'numeric', 'min:0'],
            'rejected_quantity' => ['required', 'array'],
            'rejected_quantity.*' => ['required', 'numeric', 'min:0'],
            'rejection_reason' => ['nullable', 'array'],
            'rejection_reason.*' => ['nullable', 'string', 'max:500'],
        ]);
        $this->replacements->receiveDelivery(
            $delivery,
            (int) $request->user()->getKey(),
            $data['received_quantity'],
            $data['rejected_quantity'],
            $data['rejection_reason'] ?? []
        );

        return redirect()->route('role.replacement-deliveries.show', ['roleSlug' => $roleSlug, 'delivery' => $delivery])
            ->with('status', 'Replacement delivery receipt recorded.');
    }
}
