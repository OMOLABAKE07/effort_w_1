<?php

namespace App\Tenant\Result;

use Illuminate\Database\Eloquent\Model;

class Result extends Model
{
    
    protected $guarded = [];
    protected $casts = [
        'ca' => 'array',
    ];
}
