<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Customer extends BaseModel
{
    protected $table = 'customers';

    protected $fillable = [
        'business_id',
        'customer_name',
        'customer_code',
        'company_name',
        'phone',
        'customer_status_id',
        'notes',
    ];

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class, 'business_id');
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(MasterDataItem::class, 'customer_status_id');
    }
}
