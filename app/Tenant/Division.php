<?php

namespace App\Tenant;

use App\Events\DivisionCreated;
use Illuminate\Database\Eloquent\Model;
use App\Tenant\Result\ResultMarksConfiguration;
use App\Tenant\Result\ResultGrade;
class Division extends Model
{
    protected $guarded = [];

    /**
     * this function defines the relationship between stateLga and subschool
     */
    public function classes()
    {
        return $this->hasMany(Classes::class)->with('myClass');
    }

    /**
     * this function defines the relationship between stateLga and subschool
     */
    public function programs()
    {
        return $this->hasMany(Programme::class);
    }

    /**
     * this function defines the relationship between stateLga and subschool
     */
    public function subSchool()
    {
        return $this->belongsTo(SubSchool::class);
    }

    public function result_marks_configuration() {
        return $this->hasMany(ResultMarksConfiguration::class, 'division_id' , 'id');
    }

    public function result_grades() {
        return $this->hasMany(ResultGrade::class, 'division_id' , 'id');
    }
    /**
     * this function defines the relationship between stateLga and subschool
     */
    protected static function boot()
    {
        Parent::boot();
        Division::created(function ($model) {
            event(new DivisionCreated($model));
        });
    }
}
