<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GoodsReceiptItem extends BaseModel
{
    protected $table = 'rfq_goods_receipt_items';

    protected $fillable = [
        'goods_receipt_id', 'quotation_item_id', 'order_quantity', 'received_quantity',
        'rejected_quantity', 'accepted_quantity', 'rejection_reason', 'previous_stock', 'new_stock',
    ];

    protected $casts = [
        'order_quantity' => 'decimal:3',
        'received_quantity' => 'decimal:3',
        'rejected_quantity' => 'decimal:3',
        'accepted_quantity' => 'decimal:3',
        'previous_stock' => 'decimal:3',
        'new_stock' => 'decimal:3',
    ];

    public function goodsReceipt(): BelongsTo
    {
        return $this->belongsTo(GoodsReceipt::class, 'goods_receipt_id');
    }

    public function quotationItem(): BelongsTo
    {
        return $this->belongsTo(QuotationItem::class, 'quotation_item_id');
    }
}
