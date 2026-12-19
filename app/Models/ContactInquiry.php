<?php

namespace App\Models;

class ContactInquiry extends BaseModel
{
    protected $fillable = [
        'user_id',
        'name',
        'email',
        'message',
    ];
}
