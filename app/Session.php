<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Session extends Model
{
    protected $connection = 'mysql';
    protected $table = 'app_sessions';

    protected $fillable = [
        'sesname', 'status', 'is_current'
    ];

    public function subscriptions()
    {
        return $this->belongsTo(Subscription::class, 'session_id');
    }

}
