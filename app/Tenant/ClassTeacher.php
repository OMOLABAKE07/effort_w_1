<?php

namespace App\Tenant;

use App\Events\ClassTeacherCreated;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class ClassTeacher extends Model
{
    protected $fillable = ['user_id','class_description_id', 'session_term_id', 'status'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function sessionTerm()
    {
        return $this->hasOne(SessionTerm::class, 'id', 'session_term_id');
    }
    

    public static function boot()
    {
        parent::boot();

        static::created(function ($instance) {
            
            event(new ClassTeacherCreated($instance));
        });
    }
}

