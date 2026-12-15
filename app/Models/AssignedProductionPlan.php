<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssignedProductionPlan extends BaseModel
{
    protected $table = 'assigned_production_plans';

    protected $fillable = [
        'business_owner_id', 'employee_id', 'plan_number', 'product_id', 'variant_id', 'product_variant_label', 'product_name', 'quantity',
        'priority', 'start_date', 'expected_completion_date', 'materials', 'instructions', 'status', 'progress',
    ];

    protected function casts(): array
    {
        return ['materials' => 'array', 'start_date' => 'date:Y-m-d', 'expected_completion_date' => 'date:Y-m-d'];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'business_owner_id');
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

}
