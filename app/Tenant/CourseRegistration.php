<?php

namespace App\Tenant;

use App\Tenant\Result\Result;
use Illuminate\Database\Eloquent\Model;

class CourseRegistration extends Model
{
    protected $table = 'course_registration';
    protected $fillable = [
        'user_id', 'subject_id', 'session_term_id', 'cleared', 'status', 'student_reg_id'
    ];
    protected $with = ['result', 'subject'];

    public function subject(){
        return $this->belongsTo(Subject::class);
    }

    public function result(){
        return $this->belongsTo(Result::class, 'id', 'course_reg_id');
    }

    public function user(){
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
