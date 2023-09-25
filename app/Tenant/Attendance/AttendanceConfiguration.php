<?php

namespace App\Tenant\Attendance;
use App\Tenant\SubSchool;
use Illuminate\Database\Eloquent\Model;

class AttendanceConfiguration extends Model
{
    //
    protected $table = "attendance_configurations";

    protected $fillable = [
        'name', 'value', 'description', 'status', 'sub_school_id'
    ];

    /**
     * this function defines the relationship between attendance configuration and subschool
     */
    public function subSchool()
    {
        return $this->belongsTo(SubSchool::class);
    }
}
