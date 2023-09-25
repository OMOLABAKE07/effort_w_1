<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ResultGradeModel extends Model
{
    protected $fillable = [
        'min_score','max_score','grade','remark','sub_school_id', 'session_term_id'
    ];
}
