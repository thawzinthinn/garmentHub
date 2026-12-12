<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SupplierPaymentProfile extends BaseModel
{
    protected $table = 'supplier_payment_profiles';

    protected $fillable = ['supplier_profile_id', 'methods', 'details'];

    protected $casts = [
        'methods' => 'array',
        'details' => 'array',
    ];

    public function supplierProfile(): BelongsTo
    {
        return $this->belongsTo(SupplierProfile::class, 'supplier_profile_id');
    }
}
