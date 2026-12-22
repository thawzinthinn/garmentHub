<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\SalesRecordRequest;
use App\Services\SalesRecords;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SalesRecordController extends Controller
{
    public function __construct(SalesRecords $sales)
    {
        parent::__construct($sales);
    }

    public function salesIndex(): View
    {
        abort_unless(request()->user()->can('view sales'), 403);

        return view('business_owner.sales_records', $this->service->dashboardData((int) request()->user()->getKey()));
    }

    public function storeSale(SalesRecordRequest $request, string $roleSlug): RedirectResponse
    {
        $this->service->createSale(
            (int) $request->user()->getKey(),
            (int) $request->user()->getKey(),
            $request->validated()
        );

        return redirect()->route('role.sales.index', ['roleSlug' => $roleSlug])
            ->with('status', 'Sale recorded and finished goods stock updated.');
    }
}
