<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\SupplierMaterialListings;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SupplierMaterialListingController extends Controller
{
    protected SupplierMaterialListings $supplierMaterialListings;

    public function __construct(
        SupplierMaterialListings $supplierMaterialListings
    ) {
        parent::__construct($supplierMaterialListings);

        $this->supplierMaterialListings = $supplierMaterialListings;
    }

    /**
     * Display supplier material listings.
     */
    public function index()
    {
        $data = $this->supplierMaterialListings->getSupplierListingPageData(
            auth()->id(),
            request()->query('search')
        );

        return view('supplier.material_listings', $data);
    }

    public function markNotificationsRead(Request $request, string $roleSlug): RedirectResponse
    {
        $this->supplierMaterialListings->markListingNotificationsRead((int) $request->user()->getKey());

        return redirect()->route('role.supplier.material-listings.index', [
            'roleSlug' => $roleSlug,
        ]);
    }

    public function notificationCenter(Request $request): View
    {
        abort_if($request->user()->can('manage system permissions'), 404);

        return view('notifications.index', $this->supplierMaterialListings->getNotificationPageData(
            (int) $request->user()->getKey()
        ));
    }

    public function markAllNotificationsRead(Request $request): RedirectResponse
    {
        abort_if($request->user()->can('manage system permissions'), 404);

        $this->supplierMaterialListings->markAllUserNotificationsRead((int) $request->user()->getKey());

        return redirect()->route('notifications.index');
    }

    public function markNotificationRead(Request $request, int $notification)
    {
        abort_if($request->user()->can('manage system permissions'), 404);

        $updated = $this->supplierMaterialListings->markNotificationRead(
            (int) $request->user()->getKey(),
            $notification
        );
        abort_unless($updated, 404);

        if ($request->expectsJson()) {
            return response()->json(['read' => true]);
        }

        return redirect()->route('notifications.index');
    }

    /** The base route ID lookup selects roleSlug on this role-prefixed route. */
    public function update(Request $request)
    {
        $listingId = (int) $request->route('listing');
        $listing = $this->supplierMaterialListings->findById($listingId);

        $this->authorize('update', $listing);

        $data = $this->getValidatedData($request);
        $updated = $this->updateResource($listing, $data);
        $successMessage = $this->customMessages->getMessage(
            $this->customVariables->get('UD_SUCC')
        );

        return $this->isApiRequest()
            ? $this->apiResponse($this->formatModelData($updated), 200, $successMessage)
            : $this->generateResponse($updated->toArray(), $successMessage);
    }

    /** The base route ID lookup selects roleSlug on this role-prefixed route. */
    public function destroy($id = null)
    {
        $listingId = (int) request()->route('listing');
        $listing = $this->fetchResource($listingId);

        $this->authorize('delete', $listing);
        $this->destroyResource($listingId);

        $successMessage = $this->customMessages->getMessage(
            $this->customVariables->get('DE_SUCC')
        );

        return $this->isApiRequest()
            ? $this->apiResponse([], 200, $successMessage)
            : $this->generateResponse([], $successMessage);
    }
}
