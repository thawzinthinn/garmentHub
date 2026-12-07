<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\SupplierProfile;
use App\Models\MaterialCategory;
use App\Models\MasterDataCategory;
use App\Models\MasterDataItem;
use App\Services\SupplierMaterialListings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\MeasurementUnit;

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
        // Find the supplier profile belonging to the logged-in user.
        $supplierProfile = SupplierProfile::where(
            'user_id',
            Auth::id()
        )->firstOrFail();

        // Retrieve only this supplier's material listings.
        $listings = $this->supplierMaterialListings
            ->getSupplierListings($supplierProfile->id);

        // Retrieve active material categories.
        $categories = MaterialCategory::where('is_active', true)
            ->orderBy('category_name')
            ->get();

        $measurementUnits = MeasurementUnit::where('is_active', true)
            ->orderBy('unit_name')
            ->get();

        // Find the General Status category.
        $statusCategoryId = MasterDataCategory::where('key', 'status')
            ->value('id');

        // Retrieve Active and Inactive availability statuses.
        $availabilityStatuses = MasterDataItem::where(
            'master_data_category_id',
            $statusCategoryId
        )
            ->whereIn('key', ['active', 'inactive'])
            ->get();

        // Send all database data to the Blade page.
        return view('supplier.material_listings', compact(
            'supplierProfile',
            'listings',
            'categories',
            'measurementUnits',
            'availabilityStatuses'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'material_name' => 'required|string|max:180',
            'material_code' => 'required|string|max:50|unique:material_catalog,material_code',
            'material_category_id' => 'required|exists:material_categories,id',
            'measurement_unit_id' => 'required|exists:measurement_units,id',
            'material_description' => 'nullable|string',
            'unit_price' => 'nullable|numeric|min:0',
            'minimum_order_quantity' => 'nullable|numeric|min:0',
            'availability_status_id' => 'required|exists:master_data_items,id',
            'listing_description' => 'nullable|string',
        ]);

        $supplierProfile = SupplierProfile::where('user_id', Auth::id())
            ->firstOrFail();

        $this->service->createListing($supplierProfile->id, $validated);

        return redirect()
            ->back()
            ->with('success', 'Material listing submitted successfully. Pending review.');
    }
}
