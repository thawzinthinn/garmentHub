<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sale extends BaseModel
{
    protected $table = 'sales';

    protected $fillable = [
        'business_id',
        'customer_id',
        'sale_number',
        'sale_type_id',
        'sale_status_id',
        'sale_date',
        'subtotal',
        'discount_amount',
        'total_amount',
        'created_by',
        'notes',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }
}
