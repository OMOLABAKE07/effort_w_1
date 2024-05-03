<?php

namespace App\Tenant;

use App\Events\CreateStudentRegistration;
use App\Tenant\Bursary\BursaryPaymentCategory;
use App\Tenant\Attendance\Attendance;
use App\Tenant\Attendance\AttendanceAffectivePsychomotor;
use App\Tenant\Bursary\BursaryPaymentTransaction;
use App\Tenant\Result\SubjectGroupResult;
use Illuminate\Database\Eloquent\Model;


class StudentRegistration extends Model
{
    protected $fillable = [
        'user_id', 'study_mod_id', 'session_term_id', 'curriculum_id', 'programme_id',
        'class_description_id', 'bursary_payment_category_id', 'promotion_recommendation',
        'overall_class_position', 'overall_arm_position', 'subjects_taken', 'obtained_point',
        'obtainable_point', 'sync_status', 'total_attendance', 'invoice_generated'
    ];
    protected $with = ['users', 'session_term'];

    public function user()
    {
        return $this->belongsTo(User::class, 'id', 'user_id');
    }

    public function session_term()
    {
        return $this->belongsTo(SessionTerm::class, 'session_term_id', 'id');
    }

    public function study_mode()
    {
        return $this->belongsTo(Studymode::class);
    }

    public function curriculum()
    {
        return $this->belongsTo(Curriculum::class);
    }


    public function programme()
    {
        return $this->belongsTo(Programme::class);
    }

    public function class_description()
    {
        return $this->belongsTo(ClassDescription::class);
    }

    public function paycategory()
    {
        return $this->belongsTo(BursaryPaymentCategory::class);
    }

    public function myClassDesc()
    {
        return $this->belongsTo(ClassDescription::class);
    }

    public function attendance()
    {
        return $this->hasMany(Attendance::class, 'student_id', 'id');
    }

    public function subjects()
    {
        return $this->hasMany(CourseRegistration::class, 'student_reg_id', 'id');
    }

    public function groupSubjects()
    {
        return $this->hasMany(SubjectGroupResult::class, 'student_reg_id', 'id');
    }

    public function users()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function bursaryInvoice()
    {
        return $this->hasMany(BursaryInvoice::class, 'user_id', 'user_id');
    }

    // public function transactions()
    // {
    //     return $this->hasMany(BursaryPaymentTransaction::class, 'user_id', 'user_id');
    // }

    public function attendanceAffectivePsychomotor()
    {
        return $this->belongsTo(AttendanceAffectivePsychomotor::class, 'id', 'student_id');
    }

    public static function boot()
    {
        parent::boot();

        static::created(function ($instance) {
            // event(new CreateStudentRegistration($instance));
        });
    }
}
