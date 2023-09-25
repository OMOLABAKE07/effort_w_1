<?php

namespace App\Tenant;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class Position extends Model
{
    public $incrementing = false;

    protected $fillable = [
        'id','sub_school_id', 'staff_id','position_name','is_sys', 'abbreviate', 'status'
    ];

    
    public function appointments()
    {
        return $this->belongsToMany(Staff::class, 'appointments', 'position_id', 'user_id')->withPivot('start_date', 'end_date', 'session_term_id', 'status');
    }
}
