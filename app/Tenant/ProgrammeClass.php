<?php

namespace App\Tenant;

use Illuminate\Database\Eloquent\Model;

class ProgrammeClass extends Model
{

    protected $table = 'program_class';

    public function myClass()
    {
        return $this->belongsTo(Classes::class, 'class_id', 'id');
    }

    public function myProgramme()
    {
        return $this->belongsTo(Programme::class, 'program_id', 'id');
    }

    public function myClassDescription()
    {
        return $this->hasMany(ClassDescription::class, 'program_class_id', 'id');
    }


}
