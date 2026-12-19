<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rfq extends BaseModel
{
    protected $table = 'rfqs';

    protected $fillable = [
        'business_id',
        'rfq_number',
        'created_by',
        'rfq_status_id',
        'request_date',
        'quotation_deadline',
        'required_date',
        'total_amount',
        'delivery_address',
        'state_id',
        'district_id',
        'township_id',
        'ward_id',
        'payment_preference',
        'notes',
    ];

    protected $casts = [
        'request_date' => 'datetime',
        'quotation_deadline' => 'date',
        'required_date' => 'date',
        'total_amount' => 'decimal:2',
    ];

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class, 'business_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function state(): BelongsTo
    {
        return $this->belongsTo(State::class);
    }

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }

    public function township(): BelongsTo
    {
        return $this->belongsTo(Township::class);
    }

    public function ward(): BelongsTo
    {
        return $this->belongsTo(Ward::class);
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(MasterDataItem::class, 'rfq_status_id');
    }

    public function items(): BelongsToMany
    {
        return $this->belongsToMany(
            MaterialCatalog::class,
            'rfq_items',
            'rfq_id',
            'material_catalog_id'
        )->withPivot([
            'id',
            'requested_quantity',
            'measurement_unit_id',
            'specifications',
        ])->withTimestamps();
    }

    public function recipients(): BelongsToMany
    {
        return $this->belongsToMany(
            SupplierProfile::class,
            'rfq_recipients',
            'rfq_id',
            'supplier_profile_id'
        )->withPivot([
            'id',
            'response_status_id',
            'sent_at',
            'responded_at',
        ])->withTimestamps();
    }

    public function lineItems(): HasMany
    {
        return $this->hasMany(RfqItem::class, 'rfq_id');
    }

    public function recipientRows(): HasMany
    {
        return $this->hasMany(RfqRecipient::class, 'rfq_id');
    }
}
