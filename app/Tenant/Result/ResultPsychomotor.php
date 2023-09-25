<?php

namespace App\Tenant\Result;

use Illuminate\Database\Eloquent\Model;

class ResultPsychomotor extends Model
{
    //
    protected $table = "result_psychomotors";

    protected $fillable = [
        'name', 'status', 'session_term_id'
    ];
}
