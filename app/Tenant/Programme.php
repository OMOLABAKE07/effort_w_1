<?php

namespace App\Tenant;

use App\Events\ProgramCreated;
use Illuminate\Database\Eloquent\Model;

class Programme extends Model
{

    protected $guarded = [];

    /**
     * this function defines the relationship between Programme and classes
     */
    public function classes()
    {
        return $this->belongsToMany(Classes::class, 'program_class', 'program_id', 'class_id')->withPivot(['created_at', 'updated_at']);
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
        return $this->belongsToMany(Subject::class, 'programme_subject', 'programme_id', 'subject_id')->with('teachers');
    }

    /**
     * this function fires the below event when a programme is created
     */
    protected static function boot()
    {
        Parent::boot();
        // static::created(function ($model) {
        //     event(new ProgramCreated($model));
        // });
    }
}
