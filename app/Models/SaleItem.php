<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SaleItem extends BaseModel
{
    protected $table = 'sale_items';

    protected $fillable = [
        'sale_id',
        'variant_id',
        'product_name_snapshot',
        'variant_label_snapshot',
        'quantity',
        'unit_price',
        'discount_amount',
        'line_total',
    ];

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }
}
