<?php

namespace App\Models;

class MaterialCategory extends BaseModel
{
    protected $table = 'material_categories';

    protected $fillable = [
        'category_code',
        'category_name',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
