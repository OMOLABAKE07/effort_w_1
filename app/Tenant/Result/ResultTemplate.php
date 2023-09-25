<?php

namespace App\Tenant\Result;

use Illuminate\Database\Eloquent\Model;

class ResultTemplate extends Model
{
    //
    protected $table = "result_templates";

    protected $fillable = [
        'result_sample', 'enable_ca_report' ,'sub_school_id', 'session_term_id','division_id'
    ];
}
