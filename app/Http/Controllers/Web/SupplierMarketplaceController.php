<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\SupplierMarketplace;
use Illuminate\Http\Request;

class SupplierMarketplaceController extends Controller
{
    public function __construct(SupplierMarketplace $marketplace)
    {
        parent::__construct($marketplace);
    }

    public function index()
    {
        $request = request();
        $suppliers = $this->service->getPublicSupplierProfiles(
            $request->filled('q') ? trim((string) $request->query('q')) : null
        );

        return view('supplier.marketplace.suppliers', compact('suppliers'));
    }

    public function materials(Request $request)
    {
        return view('supplier.marketplace.materials', $this->service->getPublicMaterialListingPageData(
            $request->filled('q') ? trim((string) $request->query('q')) : null,
            $request->filled('category') ? trim((string) $request->query('category')) : null
        ));
    }
}
