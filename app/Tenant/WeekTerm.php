<?php

namespace App\Tenant;

use Illuminate\Database\Eloquent\Model;

class WeekTerm extends Model
{
    //
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected $fillable = [
        'id', 'week_id',  'session_term_id', 'start_date', 'end_date', 'status',
    ];

    public function weeks()
    {
        return $this->belongsTo('App\Tenant\Week', 'week_id', 'id');
    }

    public function session_terms()
    {
        return $this->belongsTo('App\Tenant\SessionTerm', 'session_term_id', 'id');
    }
}
