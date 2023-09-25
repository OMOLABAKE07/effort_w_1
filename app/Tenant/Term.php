<?php

namespace App\Tenant;

use Illuminate\Database\Eloquent\Model;

class Term extends Model
{

    protected $fillable = [
        'id', 'term_name', 'status'
    ];

    public function sessions()
    {
        return $this->belongsToMany(Session::class, 'session_terms', 'term_id', 'session_id')->withPivot('status');
    }


}
