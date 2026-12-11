<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class RfqRecipient extends BaseModel
{
    protected $table = 'rfq_recipients';

    public function supplierProfile(): BelongsTo
    {
        return $this->belongsTo(SupplierProfile::class, 'supplier_profile_id');
    }

    public function responseStatus(): BelongsTo
    {
        return $this->belongsTo(MasterDataItem::class, 'response_status_id');
    }

    public function quotation(): HasOne
    {
        return $this->hasOne(Quotation::class, 'rfq_recipient_id');
    }
}
