<?php

namespace App\Tenant\Result;

use Illuminate\Database\Eloquent\Model;

class ResultMarksConfiguration extends Model
{
    protected $table = "result_marks_configurations";

    protected $fillable = [
        'exam_max_score', 'ca_max_score', 'no_of_ca', 'ca_content',
        'session_term_id','division_id','max_point','term_percentage',
        'use_decimal', 'student_position_method', 'result_upload_choice'
    ];

    
    public function division()
    { 
        return $this->belongsTo('App\Tenant\Division', 'division_id', 'id');
    }
}
