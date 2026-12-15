<?php

namespace App\Models;

class ProductionPlanDailyOutput extends BaseModel
{
    protected $table = 'production_plan_daily_outputs';

    protected $fillable = [
        'production_plan_id',
        'employee_id',
        'work_date',
        'quantity_completed',
    ];

    protected $casts = [
        'work_date' => 'date:Y-m-d',
        'quantity_completed' => 'integer',
    ];
}
