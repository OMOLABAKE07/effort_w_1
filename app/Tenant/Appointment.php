<?php

namespace App\Tenant;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class Appointment extends Model
{
    
    protected $fillable = [
        'user_id','position_id','session_term_id','status'
    ];
}
