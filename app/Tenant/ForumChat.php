<?php

namespace App\Tenant;

use Illuminate\Database\Eloquent\Model;

class ForumChat extends Model
{

    protected $guarded = ['id'];
    /**
     * Get the owning chatable model.
     */
    public function chatable()
    {
        return $this->morphTo();
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'sender_id', 'id');
    }
}
