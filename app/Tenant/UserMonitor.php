<?php

namespace App\Tenant;

use Illuminate\Database\Eloquent\Model;

class UserMonitor extends Model
{
    protected $guarded = ['id'];

    public function monitorable()
    {
        return $this->morphTo();
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id', 'id');
    }
}
