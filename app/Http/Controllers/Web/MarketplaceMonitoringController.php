<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\RemoveMarketplaceListingRequest;
use App\Services\MarketplaceMonitoring;
use Illuminate\Http\RedirectResponse;

class MarketplaceMonitoringController extends Controller
{
    private readonly MarketplaceMonitoring $monitoring;

    public function __construct(MarketplaceMonitoring $monitoring)
    {
        parent::__construct($monitoring);
        $this->monitoring = $monitoring;
    }

    public function removeListing(RemoveMarketplaceListingRequest $request, string $roleSlug, int $listing): RedirectResponse
    {
        $this->monitoring->removeListing(
            $listing,
            (int) $request->user()->getKey(),
            $request->validated('reason')
        );

        return redirect()->route('role.marketplace-monitoring.index', [
            'roleSlug' => $roleSlug,
        ])->with('success', 'Listing removed. The supplier can now see the removal reason.');
    }

    public function approveListing(string $roleSlug, int $listing): RedirectResponse
    {
        abort_unless(request()->user()?->can('manage system permissions'), 403);

        $this->monitoring->approveListing($listing, (int) request()->user()->getKey());

        return redirect()->route('role.marketplace-monitoring.index', [
            'roleSlug' => $roleSlug,
        ])->with('success', 'Listing approved. The supplier has been notified.');
    }
}
