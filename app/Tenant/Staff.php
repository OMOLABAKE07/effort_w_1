<?php

namespace App\Tenant;

use App\Events\StaffCreated;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use App\Tenant\Role;

class Staff extends Model
{
    protected $fillable = [
        'user_id', 'emp_date','confirm_date','guarantor_name', 'guarantor_address',
        'guarantor_phone', 'nxt_kin_name','nxt_kin_phone', 'nxt_kin_address', 'nxt_kin_relationship',
        'staff_type', 'type_id', 'date_of_first_appointment', 'employment_status_id', 'specialization_id', 
        'grade_id', 'date_posted_to_school', 'major_subject_id', 'minor_subject_id', 'staff_status'
    ];

    public $incrementing = false;

    protected $primaryKey = 'user_id';

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function teachersQualification()
    {
        return $this->hasMany(TeacherQualification::class, 'user_id','id');
    }

    public function subjects(){
        return $this->belongsToMany(Subject::class, 'staff_subject', 'user_id', 'subject_id');
    }
    
    public function appointments()
    {
        return $this->belongsToMany(Position::class, 'appointments', 'user_id', 'position_id');
    }

    /**
     * Boot the Model.
     */
    public static function boot()
    {
        parent::boot();

        static::created(function ($instance) {
            event(new StaffCreated($instance));
        });
    }
}
