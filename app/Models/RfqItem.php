<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RfqItem extends BaseModel
{
    protected $table = 'rfq_items';

    public function material(): BelongsTo
    {
        return $this->belongsTo(MaterialCatalog::class, 'material_catalog_id');
    }

    public function measurementUnit(): BelongsTo
    {
        return $this->belongsTo(MeasurementUnit::class, 'measurement_unit_id');
    }
}
