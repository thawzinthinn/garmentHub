<?php

namespace App\Models;

class MeasurementUnit extends BaseModel
{
    protected $table = 'measurement_units';

    protected $fillable = [
        'unit_code',
        'unit_name',
        'unit_symbol',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
