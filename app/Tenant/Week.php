<?php

namespace App\Tenant;

use Illuminate\Database\Eloquent\Model;

class Week extends Model
{
    //
    protected $fillable = [
        'id', 'week_name', 'status'
    ];

    public function week_terms()
    {
        return $this->hasMany('App\Tenant\WeekTerm', 'week_id', 'id');
    }
}
