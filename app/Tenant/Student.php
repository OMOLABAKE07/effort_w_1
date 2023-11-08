<?php

namespace App\Tenant;

use App\Events\StudentCreated;
use App\Tenant\Bursary\BursaryPaymentTransaction;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class Student extends Model
{
    protected $fillable = [
        'user_id', 'status', 'study_mod_id', 'learner_id', 'birth_cert_no',
        'physically_challenged', 'challenges_value', 'lga_of_birth_id',
        'rejection_reason'
    ];


    protected $primaryKey = 'user_id';

    public $incrementing = false;

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function sub_school()
    {
        return $this->belongsTo(SubSchool::class);
    }

    public function study_mode()
    {
        return $this->belongsTo(Studymode::class);
    }

    public function paytransactions()
    {
        return $this->hasMany(BursaryPaymentTransaction::class, 'user_id', 'user_id');
    }

    public function birthLga() 
    {
        return $this->belongsTo(StateLga::class, 'lga_of_birth_id', 'id');
    }

    /**
     * Boot the Model.
     */
    public static function boot()
    {
        parent::boot();

        static::created(function ($instance) {
            event(new StudentCreated($instance));
        });
    }
}
