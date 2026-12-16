<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\SupplierMaterialListings;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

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
            auth()->id()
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
