<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WageLedgerEntry extends BaseModel
{
    protected $table = 'manual_employee_wage_entries';

    protected $fillable = ['business_owner_id', 'employee_id', 'work_date', 'amount', 'notes', 'employee_accepted_at'];

    protected function casts(): array
    {
        return ['work_date' => 'date:Y-m-d', 'amount' => 'decimal:2', 'employee_accepted_at' => 'datetime'];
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
