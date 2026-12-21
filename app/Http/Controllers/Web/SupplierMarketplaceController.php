<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\SupplierMarketplace;
use App\Support\AdminDashboardAccess;
use Illuminate\Http\Request;

class SupplierMarketplaceController extends Controller
{
    public function __construct(SupplierMarketplace $marketplace)
    {
        parent::__construct($marketplace);
    }

    public function landing()
    {
        return view('home', $this->service->getPublicLandingPageData() + [
            'materials' => $this->service->getFeaturedPublicMaterialListings(),
        ]);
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
        $user = $request->user();
        $canOpenMarketplace = $user && (
            $user->can('manage material listings')
            || $user->can('view supplier marketplace')
            || $user->can('manage system permissions')
        );
        $marketplaceRole = $canOpenMarketplace
            ? AdminDashboardAccess::activeRole($user)
            : null;

        return view('supplier.marketplace.materials', array_merge(
            $this->service->getPublicMaterialListingPageData(
                $request->filled('q') ? trim((string) $request->query('q')) : null,
                $request->filled('category') ? trim((string) $request->query('category')) : null
            ),
            ['marketplaceRoleSlug' => $marketplaceRole ? AdminDashboardAccess::slugFor($marketplaceRole) : null]
        ));
    }
}
