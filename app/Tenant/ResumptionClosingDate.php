<?php

namespace App\Tenant;

use Illuminate\Database\Eloquent\Model;

class ResumptionClosingDate extends Model
{
    //
    protected $table = 'resumption_closing_dates';

    protected $fillable = [
        'id', 'session_term_id', 'resumption_date', 'closing_date', 'boarding_resumption_date', 'session_term_id'
    ];
}

