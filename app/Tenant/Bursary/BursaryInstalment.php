<?php

namespace App\Tenant\Bursary;

use Illuminate\Database\Eloquent\Model;

class BursaryInstalment extends Model
{
    protected $table = 'bursary_instalments';
    protected $fillable = ['inst1','inst2','status'];

    public function payschedules()
    {
        return $this->hasMany(BursarySchedule::class);
    }
    
}
