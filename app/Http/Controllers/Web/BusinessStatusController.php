<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\BusinessStatusRequest;
use App\Services\BusinessStatusService;
use Illuminate\Http\RedirectResponse;

class BusinessStatusController extends Controller
{
    public function __construct(private readonly BusinessStatusService $businessStatuses)
    {
        parent::__construct();
    }

    public function updateStatus(BusinessStatusRequest $request, string $roleSlug, int $business): RedirectResponse
    {
        $status = $request->validated('status');
        $this->businessStatuses->update($business, $status);

        return redirect()->route('role.module', [
            'roleSlug' => $roleSlug,
            'module' => 'platform-business-management',
        ])->with('success', "Business account status updated to {$status}.");
    }
}
