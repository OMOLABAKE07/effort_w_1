<?php

namespace App\Tenant;

use App\Events\ClassCreated;
use App\Tenant\Bursary\BursarySchedule;
use Illuminate\Database\Eloquent\Model;

class Classes extends Model
{
    protected $guarded = [];

    public function programClass()
    {
        return $this->hasOne(ProgrammeClass::class,'class_id');
    }
    
    /**
     * this function defines the relationship between Classes and programmes
     */
    public function programmes()
    {
        return $this->belongsToMany(Programme::class, 'program_class', 'class_id', 'program_id')->with('classes');
    }

    /**
     * this function defines the relationship between Classes and division
     */
    public function division()
    {
        return $this->belongsTo(Division::class);
    }

    /**
     * this function defines the relationship between Classes and division
     */
    public function subjects()
    {
        return $this->belongsToMany(Subject::class);
    }

    public function programClassNew()
    {
        return $this->hasMany(ProgrammeClass::class,'class_id');
    }

    /**
     * this function defines the relationship between Classes and Class description
     */
    // public function classDescription()
    // {
    //     return $this->hasMany(ClassDescription::class, 'class_id', 'id')->with('myClass');
    // }

    /**
     * this function defines the relationship between Classes and Bursary schedule
     */
    public function payschedules()
    {
        return $this->hasMany(BursarySchedule::class);
    }

    /**
     * this function immediately emits event when a class is created
     */
    protected static function boot()
    {
        Parent::boot();
        Classes::created(function ($model) {
            event(new ClassCreated($model));
        });

        self::deleting(function ($class) {
            $class->programmes()->each(function ($prog) {
                $prog->delete();
            });

            $class->classDescription()->each(function ($class_desc) {
                $class_desc->delete();
            });
        });
    }
}
