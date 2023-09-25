<?php

namespace App\Tenant;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class Session extends Model
{
    protected $table = 'sessions';

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected $fillable = [
        'id', 'sesname', 'status',
    ];
    

    public function terms()
    {
        return $this->belongsToMany(Term::class, 'session_terms', 'session_id', 'term_id')->withPivot('status', 'id', 'sub_school_id');
    }

}
