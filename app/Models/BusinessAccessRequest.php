<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BusinessAccessRequest extends BaseModel
{
    protected $table = 'business_access_requests';

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }
}
