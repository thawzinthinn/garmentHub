<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Color extends Model
{
    protected $fillable = [
        'color_name',
        'color_code',
        'is_active',
    ];

    public function materialListings(): BelongsToMany
    {
        return $this->belongsToMany(
            SupplierMaterialListing::class,
            'supplier_material_listing_colors',
            'color_id',
            'supplier_material_listing_id'
        )->withTimestamps();
    }
}