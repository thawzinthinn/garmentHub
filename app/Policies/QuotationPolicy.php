<?php

namespace App\Policies;

use App\Models\Quotation;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class QuotationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('view shipments and delivery')
            || $user->can('view goods receiving');
    }

    public function transfer(User $user, Quotation $quotation): bool
    {
        return $user->can('view shipments and delivery')
            && $quotation->recipient()
                ->whereHas('supplierProfile', fn ($query) => $query->where('user_id', $user->getKey()))
                ->exists();
    }

    public function receive(User $user, Quotation $quotation): bool
    {
        if (! $user->can('view goods receiving') || $quotation->supplier_transfer_status !== 'transferred' || $quotation->business_received_at !== null || $quotation->business_receipt_status !== null) {
            return false;
        }

        return DB::table('quotations')
            ->join('rfq_recipients as recipients', 'recipients.id', '=', 'quotations.rfq_recipient_id')
            ->join('rfqs', 'rfqs.id', '=', 'recipients.rfq_id')
            ->leftJoin('businesses', 'businesses.id', '=', 'rfqs.business_id')
            ->where('quotations.id', $quotation->getKey())
            ->whereExists(function ($query) use ($user): void {
                $query->selectRaw('1')
                    ->from('business_access_requests as access_requests')
                    ->join('master_data_items as statuses', 'statuses.id', '=', 'access_requests.request_status_id')
                    ->join('master_data_categories as categories', 'categories.id', '=', 'statuses.master_data_category_id')
                    ->where('access_requests.user_id', $user->getKey())
                    ->where('categories.key', 'status')
                    ->where('statuses.key', 'approved')
                    ->where(function ($membership): void {
                        $membership->whereColumn('access_requests.business_id', 'rfqs.business_id')
                            ->orWhereColumn('access_requests.business_owner_id', 'businesses.owner_user_id')
                            ->orWhereColumn('access_requests.business_owner_id', 'rfqs.created_by');
                    });
            })
            ->exists();
    }
}
