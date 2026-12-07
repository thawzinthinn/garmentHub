<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaterialCatalog extends Model
{
    protected $table = 'material_catalog';

    protected $fillable = [
        'material_category_id',
        'measurement_unit_id',
        'material_name',
        'material_code',
        'description',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(
            MaterialCategory::class,
            'material_category_id'
        );
    }

    public function measurementUnit(): BelongsTo
    {
        return $this->belongsTo(
            MeasurementUnit::class,
            'measurement_unit_id'
        );
    }
}
