<?php

namespace App\Models;
use App\Models\Media;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class SupplierMaterialListing extends BaseModel
{
    protected $table = 'supplier_material_listings';

    protected $fillable = [
        'supplier_profile_id',
        'material_catalog_id',
        'unit_price',
        'minimum_order_quantity',
        'availability_status_id',
        'listing_review_status_id',
        'reviewed_by',
        'reviewed_at',
        'rejection_reason',
        'description',
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'minimum_order_quantity' => 'decimal:3',
        'reviewed_at' => 'datetime',
    ];

    public function supplierProfile(): BelongsTo
    {
        return $this->belongsTo(
            SupplierProfile::class,
            'supplier_profile_id'
        );
    }

    public function material(): BelongsTo
    {
        return $this->belongsTo(
            MaterialCatalog::class,
            'material_catalog_id'
        );
    }

    public function reviewStatus(): BelongsTo
    {
        return $this->belongsTo(MasterDataItem::class, 'listing_review_status_id');
    }

    public function availabilityStatus(): BelongsTo
    {
        return $this->belongsTo(MasterDataItem::class, 'availability_status_id');
    }

    public function media()
    {
        return $this->morphMany(Media::class, 'mediable');
    }
    public function colors(): BelongsToMany
    {
        return $this->belongsToMany(
            Color::class,
            'supplier_material_listing_colors',
            'supplier_material_listing_id',
            'color_id'
        )->withTimestamps();
    }
}
