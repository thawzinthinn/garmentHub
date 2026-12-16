<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SupplierProfile extends BaseModel
{
    protected $table = 'supplier_profiles';

    protected $fillable = [
        'user_id',
        'supplier_name',
        'supplier_code',
        'description',
        'supplier_status_id',
    ];
    public function materialListings(): HasMany
    {
        return $this->hasMany(
            SupplierMaterialListing::class,
            'supplier_profile_id'
        );
    }
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(MasterDataItem::class, 'supplier_status_id');
    }

    public function paymentProfile(): HasOne
    {
        return $this->hasOne(SupplierPaymentProfile::class, 'supplier_profile_id')
            ->latestOfMany()
            ->select('supplier_payment_profiles.*');
    }
}
