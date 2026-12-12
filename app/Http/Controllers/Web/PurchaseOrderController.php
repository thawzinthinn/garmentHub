<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\PurchaseOrders;
use Illuminate\Support\Str;

class PurchaseOrderController extends Controller
{
    public function __construct(PurchaseOrders $purchaseOrders)
    {
        parent::__construct($purchaseOrders);
    }

    public function index()
    {
        $role = Str::beforeLast((string) request()->route('roleSlug'), '--');
        $permission = request()->routeIs('purchase-history.index')
            ? 'view purchase history'
            : 'view purchase orders';
        abort_unless(request()->user()->can($permission), 403);

        if ($role === 'supplier' && request()->routeIs('purchase-orders.index')) {
            return view('supplier.purchase_orders', $this->service->getSupplierIndexData());
        }

        abort_unless($role === 'business-owner', 403);

        return parent::index();
    }
}
