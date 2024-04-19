<?php

namespace App\Tenant;

use App\Tenant\Bursary\BursarySchedule;
use Illuminate\Database\Eloquent\Model;

class BursaryInvoice extends Model
{
    protected $guarded = [];
    protected $with = ['scheduleInfo'];

    public function scheduleInfo() 
    {
        return $this->belongsTo(BursarySchedule::class, 'bursary_schedule_id');
    }
}
