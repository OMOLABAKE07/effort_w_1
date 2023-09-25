<?php

namespace App\Tenant;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class ClassDescription extends Model
{
    protected $fillable = [
        'arm_name',
        'program_class_id',
        'status',
        'created_at',
        'updated_at',
    ];
    


    // public function myClass()
    // {
    //     return $this->belongsTo(Classes::class, 'class_id', 'id');
    // }


    public function myClass()
    {
        return $this->belongsTo(ProgrammeClass::class, 'program_class_id', 'id');
    }
    public function classes()
    {
        return $this->belongsTo(Classes::class, 'class_id', 'id');
    }

    public function classTeacher()
    {
        return $this->hasMany(ClassTeacher::class);
    }

    public function staffSubjects()
    {
        return $this->hasMany(StaffSubject::class);
    }

    public function studentRegistrations()
    {
        return $this->hasMany(StudentRegistration::class);
    }
}
