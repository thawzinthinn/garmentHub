<?php

namespace App\Contracts;

use Illuminate\Http\Request;

interface PurchaseOrderInterface extends BaseInterface
{
    public function businessOwnerPurchaseOrderData(Request $request, int $ownerUserId): array;
}
