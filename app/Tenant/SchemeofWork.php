<?php

namespace App\Tenant;

use Illuminate\Database\Eloquent\Model;

class SchemeofWork extends Model
{
    //
    protected $table = 'scheme_of_works';

    protected $fillable = [
        'id', 'subject_id', 'classes_id', 'term_id', 'week_id', 'sub_school_id' ,'topic' , 'sub_topic', 'resource_links'
    ];

    public function term()
    {
        return $this->hasOne(Term::class , 'id', 'term_id');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class ,'subject_id', 'id');
    }

    public function subjectTeacher()
    {
        return $this->hasOne(StaffSubject::class ,'subject_id', 'subject_id');
    }

    public function classes()
    {
        return $this->hasOne(Classes::class ,'id', 'classes_id');
    }

    public function week()
    {
        return $this->hasOne(Week::class ,'id', 'week_id');
    }

    public function sub_school()
    {
        return $this->belongsTo(SubSchool::class);
    }
}
