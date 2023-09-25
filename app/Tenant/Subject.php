<?php

namespace App\Tenant;

use App\Events\StudentCreated;
use App\Tenant\Curriculum;
use App\Events\SubjectCreated;
use App\Subject as AppSubject;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    protected $guarded = [];
    protected $with = ['programme_subject'];

    /**
     * this functioin shs the relationship between curriculum and subject
     */
    public function curriculum(){
        return $this->belongsTo(Curriculum::class);
    }

    /**
     * this functioin shows the relationship between subject and class
     */
    public function programmes()
    {
        return $this->belongsToMany(Programme::class, 'programme_subject', 'subject_id', 'programme_id');
    }

    public function teachers(){
        return $this->belongsToMany(Staff::class, 'staff_subject', 'subject_id', 'user_id')->withPivot('status');
    }

    public function schemeOfWork()
    {
        return $this->hasMany(SchemeofWork::class);
    }

    public function programme_subject()
    {
        return $this->hasMany(ProgrammeSubject::class, 'subject_id');
    }

    public function staffSubjects()
    {
        return $this->hasMany(StaffSubject::class);
    }

    public function subjectRegistrations()
    {
        return $this->hasMany(CourseRegistration::class);
    }

    public function studentRegistration()
    {
        return $this->hasMany(StudentRegistration::class);
    }

    // public function
    public static function boot()
    {
        parent::boot();
        static::created(function($instance){
            event(new SubjectCreated($instance));
        });
    }
}
