<?php

namespace App\Tenant\Result;

use Illuminate\Database\Eloquent\Model;

class ResultAffective extends Model
{
    //
    protected $table = "result_affectives";

    protected $fillable = [
        'name', 'status', 'session_term_id'
    ];
}
