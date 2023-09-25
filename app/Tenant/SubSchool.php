<?php

namespace App\Tenant;

use App\Events\SubSchoolCreated;
use App\StateLga;
use App\Subscription;
use App\Tenant\Bursary\BursarySchedule;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Spatie\Activitylog\Traits\LogsActivity;

class SubSchool extends Model
{

    protected $with = ['school'];

    protected $fillable = [
        'school_id',
        'sub_sch_name',
        'sub_sch_title',
        'sub_sch_email',
        'sub_sch_phone',
        'sub_sch_type',
        'sub_sch_address',
        'image',
    ];

    /**
     * this function defines the relationship between stateLga and subschool
     */
    public function lgas(): HasOne
    {
        return $this->hasOne(StateLga::class, 'id', 'lga_id');
    }

    /**
     * this function defines the relationship between division and subschool
     */
    public function divisions()
    {
        return $this->hasMany(Division::class);
    }

    public function stage()
    {
        return $this->hasOne(Stage::class);
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class)->with('my_plans');
    }

    /**
     * this function defines the relationship between division and school
     */
    public function school()
    {
        return $this->belongsTo(School::class);
    }

    public function student()
    {
        return $this->hasMany(Student::class);
    }

    public function payschedules()
    {
        return $this->hasMany(BursarySchedule::class);
    }

    /**
     * this function checks if a subschool is created and emits events to create divisions and programmes
     */
    protected static function boot(){
        Parent::boot();
        SubSchool::created(function($model){
            event(new SubSchoolCreated($model));
        });
    }
}
