<?php

namespace App\Tenant\Attendance;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    //
    protected $table = "attendances";

    protected $fillable = [
        'student_id', 'week_term_id', 'date', 'content'
    ];

    public function student()
    { 
        return $this->belongsTo('App\Tenant\StudentRegistration', 'student_id', 'id');
    }
}
