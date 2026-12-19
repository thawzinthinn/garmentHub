<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Rfq;
use App\Services\SupplierMarketplace;
use Illuminate\View\View;

class BusinessOwnerSupplierMarketplaceController extends Controller
{
    public function __construct(SupplierMarketplace $marketplace)
    {
        parent::__construct($marketplace);
    }

    public function createRfq(): View
    {
        $this->authorize('create', Rfq::class);

        return view('supplier.marketplace.index', array_merge(
            $this->service->getIndexData(),
            ['rfqPage' => true]
        ));
    }
}
