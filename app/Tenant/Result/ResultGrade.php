<?php

namespace App\Tenant\Result;

use Illuminate\Database\Eloquent\Model;

class ResultGrade extends Model
{
    //
    protected $table = "result_grades";

    protected $fillable = [
        'min_score', 'max_score', 'grade', 'remark' , 'session_term_id', 'status' , 'division_id','point'
    ];

        
    public function division()
    { 
        return $this->belongsTo('App\Tenant\Division', 'division_id', 'id');
    }
}
