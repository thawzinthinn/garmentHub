<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GoodsReceipt extends BaseModel
{
    protected $table = 'rfq_goods_receipts';

    protected $fillable = [
        'quotation_id', 'business_owner_id', 'received_by', 'decision', 'received_at', 'notes',
        'supplier_delivery_response', 'supplier_delivery_response_note', 'supplier_delivery_response_at', 'supplier_delivery_response_by',
        'supplier_remaining_expected_date', 'damage_reviewed_at', 'damage_reviewed_by', 'damage_review_note',
    ];

    protected $casts = ['received_at' => 'datetime', 'supplier_delivery_response_at' => 'datetime', 'damage_reviewed_at' => 'datetime'];

    public function quotation(): BelongsTo
    {
        return $this->belongsTo(Quotation::class);
    }

    public function businessOwner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'business_owner_id');
    }

    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(GoodsReceiptItem::class, 'goods_receipt_id');
    }
}
