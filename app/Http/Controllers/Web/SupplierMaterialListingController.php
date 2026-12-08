<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\SupplierProfile;
use App\Models\MaterialCategory;
use App\Models\MasterDataCategory;
use App\Models\MasterDataItem;
use App\Models\MeasurementUnit;
use App\Models\Color;
use App\Models\SupplierMaterialListing;
use App\Services\SupplierMaterialListings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class SupplierMaterialListingController extends Controller
{
    protected SupplierMaterialListings $supplierMaterialListings;

    public function __construct(SupplierMaterialListings $supplierMaterialListings)
    {
        parent::__construct($supplierMaterialListings);

        $this->supplierMaterialListings = $supplierMaterialListings;
    }

    public function index()
    {

        // Supplier registration creates the user and role, but some existing
        // registration flows do not create the supplier profile. Provision it
        // on first visit so the listings page is usable for those accounts.
        $statusCategoryId = MasterDataCategory::where('key', 'status')
            ->value('id');
        $activeStatusId = MasterDataItem::where(
            'master_data_category_id',
            $statusCategoryId
        )
            ->where('key', 'active')
            ->value('id');

        abort_unless($activeStatusId, 500, 'Supplier status is not configured.');

        $user = Auth::user();
        $supplierProfile = SupplierProfile::firstOrCreate(
            ['user_id' => $user->id],
            [
                'supplier_name' => $user->name ?: 'Supplier ' . $user->id,
                'supplier_code' => 'SUP-' . $user->id,
                'supplier_status_id' => $activeStatusId,
            ]
        );

        $listings = $this->supplierMaterialListings
            ->getSupplierListings($supplierProfile->id);

        $categories = MaterialCategory::where('is_active', true)
            ->orderBy('category_name')
            ->get();

        $measurementUnits = MeasurementUnit::where('is_active', true)
            ->orderBy('unit_name')
            ->get();

        $availabilityStatuses = MasterDataItem::where(
            'master_data_category_id',
            $statusCategoryId
        )
            ->whereIn('key', ['active', 'inactive'])
            ->get();

        $colors = Color::where('is_active', true)
            ->orderBy('color_name')
            ->get();

        return view('supplier.material_listings', compact(
            'supplierProfile',
            'listings',
            'categories',
            'measurementUnits',
            'availabilityStatuses',
            'colors'
        ));
    }

    /**
     * Create a new supplier material listing.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'material_name' => 'required|string|max:180',
            'material_code' => 'required|string|max:50',
            'material_category_id' => 'required|exists:material_categories,id',
            'measurement_unit_id' => 'required|exists:measurement_units,id',
            'material_description' => 'nullable|string',

            'unit_price' => 'nullable|numeric|min:0',
            'minimum_order_quantity' => 'nullable|numeric|min:0',
            'availability_status_id' => 'required|exists:master_data_items,id',
            'listing_description' => 'nullable|string',

            // Selected colors
            'colors' => 'nullable|array',
            'colors.*' => 'integer|distinct|exists:colors,id',

            // Material photos
            'photos' => 'nullable|array|max:5',
            'photos.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $supplierProfile = SupplierProfile::where('user_id', Auth::id())
            ->firstOrFail();

        $this->supplierMaterialListings->createListing(
            $supplierProfile->id,
            $validated,
            $request->file('photos', [])
        );

        return redirect()
            ->back()
            ->with('success', 'Material listing submitted successfully. Pending review.');
    }

    /**
     * Update an existing supplier material listing.
     */
    public function update($id = null)
    {
        $request = request();

        $listingId = $request->route('listing') ?? $id;
        $roleSlug = $request->route('roleSlug');

        $supplierProfile = SupplierProfile::where('user_id', Auth::id())
            ->firstOrFail();

        // Only allow the supplier to edit their own listing.
        $supplierListing = SupplierMaterialListing::where(
            'supplier_profile_id',
            $supplierProfile->id
        )->findOrFail($listingId);

        $validated = $request->validate([
            'material_name' => 'required|string|max:180',

            'material_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('material_catalog', 'material_code')
                    ->ignore($supplierListing->material_catalog_id),
            ],

            'material_category_id' => 'required|exists:material_categories,id',
            'measurement_unit_id' => 'required|exists:measurement_units,id',
            'material_description' => 'nullable|string',

            'unit_price' => 'nullable|numeric|min:0',
            'minimum_order_quantity' => 'nullable|numeric|min:0',
            'availability_status_id' => 'required|exists:master_data_items,id',
            'listing_description' => 'nullable|string',

            // Selected colors
            'colors' => 'nullable|array',
            'colors.*' => 'integer|distinct|exists:colors,id',

            // New material photos
            'photos' => 'nullable|array|max:5',
            'photos.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',

            // Existing photos to remove
            'remove_photo_ids' => 'nullable|array',
            'remove_photo_ids.*' => 'integer',
        ]);

        $this->supplierMaterialListings->updateListing(
            $supplierListing,
            $validated,
            $request->file('photos', []),
            $validated['remove_photo_ids'] ?? []
        );

        return redirect()
            ->route('role.supplier.material-listings.index', [
                'roleSlug' => $roleSlug,
            ])
            ->with('success', 'Material listing updated successfully.');
    }

    /**
     * Delete a supplier material listing.
     */
    public function destroy($id = null)
    {
        $roleSlug = request()->route('roleSlug');
        $listingId = request()->route('listing') ?? $id;

        $supplierProfile = SupplierProfile::where('user_id', Auth::id())
            ->firstOrFail();

        // Only allow the supplier to delete their own listing.
        $supplierListing = SupplierMaterialListing::where(
            'supplier_profile_id',
            $supplierProfile->id
        )->findOrFail($listingId);

        $this->supplierMaterialListings->deleteListing($supplierListing);

        return redirect()
            ->route('role.supplier.material-listings.index', [
                'roleSlug' => $roleSlug,
            ])
            ->with('success', 'Material listing deleted successfully.');
    }
}
