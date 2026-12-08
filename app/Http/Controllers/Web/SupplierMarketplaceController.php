<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\SupplierMaterialListing;

class SupplierMarketplaceController extends Controller
{
    public function index()
    {
        $listings = SupplierMaterialListing::query()
            ->with([
                'supplierProfile.user.media',
                'material.category',
                'material.measurementUnit',
                'media',
                'colors',
            ])
            ->latest()
            ->get();

        $suppliers = $listings
            ->pluck('supplierProfile')
            ->filter()
            ->unique('id')
            ->values();

        $categories = $listings
            ->pluck('material.category')
            ->filter()
            ->unique('id')
            ->values();

        return view('business_owner.supplier_marketplace', compact(
            'listings',
            'suppliers',
            'categories'
        ));
    }
}
