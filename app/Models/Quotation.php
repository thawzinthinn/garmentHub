<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quotation extends BaseModel
{
    protected $table = 'quotations';

    protected $casts = [
        'payment_methods' => 'array',
        'payment_details' => 'array',
    ];

    public function recipient(): BelongsTo
    {
        return $this->belongsTo(RfqRecipient::class, 'rfq_recipient_id');
    }

    public function paymentTransactions(): HasMany
    {
        return $this->hasMany(RfqPaymentTransaction::class, 'quotation_id');
    }
}
