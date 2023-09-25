<?php

namespace App\Tenant;

use Illuminate\Database\Eloquent\Model;

class chatMessage extends Model
{
    protected $fillable = [
        'from', 'to', 'message', 'is_read', 'filename'
    ];

    // set relationship for contact and messages
    public function userFrom()
    {
        return $this->belongsTo('App\Tenant\User', 'from', 'id');
    }

    // set relationship for contact and messages
    public function userTo()
    {
        return $this->belongsTo('App\Tenant\User', 'to', 'id');
    }
}
