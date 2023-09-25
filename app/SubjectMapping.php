<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SubjectMapping extends Model
{
    //
    protected $fillable = [
        'moest_prog_subject_id', 'moest_prog_id', 'ogsera_school_prog_subject_id'
    ];
}
