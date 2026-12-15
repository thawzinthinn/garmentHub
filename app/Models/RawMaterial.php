<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RawMaterial extends BaseModel
{
    protected $table = 'raw_materials';

    protected $fillable = [
        'business_id', 'business_owner_id', 'material_catalog_id', 'material_code', 'material_name',
        'measurement_unit_id', 'reorder_level', 'material_status_id', 'storage_volume_per_unit_m3',
        'recent_stock', 'total_stock',
    ];

    protected $casts = [
        'reorder_level' => 'decimal:3',
        'recent_stock' => 'decimal:3',
        'total_stock' => 'decimal:3',
    ];

    public function businessOwner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'business_owner_id');
    }

    public function materialCatalog(): BelongsTo
    {
        return $this->belongsTo(MaterialCatalog::class, 'material_catalog_id');
    }

    public function measurementUnit(): BelongsTo
    {
        return $this->belongsTo(MeasurementUnit::class, 'measurement_unit_id');
    }
}
