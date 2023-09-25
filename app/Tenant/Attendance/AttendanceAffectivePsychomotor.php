<?php

namespace App\Tenant\Attendance;

use Illuminate\Database\Eloquent\Model;

class AttendanceAffectivePsychomotor extends Model
{
    //
    protected $table = "attendance_affective_psychomotor";

    protected $fillable = [
        'student_id', 'week_term_id', 'affective' , 'psychomotor', 'average_domain'
    ];

    public function student()
    { 
        return $this->belongsTo('App\Tenant\StudentRegistration', 'student_id', 'id');
    }
}
