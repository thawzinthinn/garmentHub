<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\BusinessStatusRequest;
use App\Services\SupplierStatusService;
use Illuminate\Http\RedirectResponse;

class SupplierStatusController extends Controller
{
    public function __construct(private readonly SupplierStatusService $supplierStatuses)
    {
        parent::__construct();
    }

    public function updateStatus(BusinessStatusRequest $request, string $roleSlug, int $supplier): RedirectResponse
    {
        $status = $request->validated('status');
        $this->supplierStatuses->update($supplier, $status);

        return redirect()->route('role.platform-supplier-management.index', [
            'roleSlug' => $roleSlug,
        ])->with('success', "Supplier account status updated to {$status}.");
    }
}
