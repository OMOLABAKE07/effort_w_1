<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Holiday extends Model
{
    protected $fillable = [
        'week_id', 'session_term_id', 'holiday_description', 'holiday_date'
    ];
}
