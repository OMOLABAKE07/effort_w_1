<?php

namespace App\Tenant;

use App\Events\SubjectTeacherCreated;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Spatie\Activitylog\Traits\LogsActivity;

class StaffSubject extends Pivot
{
    protected $fillable = [
        'id', 'user_id', 'subject_id','programme_id', 'class_description_id', 'session_term_id', 'status'
    ];

    public function lessonNotes()
    {
        return $this->hasMany(LessonNote::class, 'staff_subject_id', 'id');
    }

    public function RecordedVideos()
    {
        return $this->hasMany(RecordedVideo::class, 'staff_subject_id', 'id');
    }

    public function sessionTerm()
    {
        return $this->hasOne(SessionTerm::class, 'id', 'session_term_id');
    }

    public function schemeOfWork()
    {
        return $this->belongsTo(SchemeofWork::class, 'subject_id', 'subject_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function myClassDesc()
    {
        return $this->belongsTo(ClassDescription::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public static function boot()
    {
        parent::boot();

        static::created(function ($instance) {
            event(new SubjectTeacherCreated($instance));
        });
    }
}
