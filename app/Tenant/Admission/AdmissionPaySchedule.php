<?php

namespace App\Tenant\Admission;

use Illuminate\Database\Eloquent\Model;

class AdmissionPaySchedule extends Model
{
    //
    protected $table = "adm_pay_schedules";
    
    protected $fillable = [
        'payment_schedule_id', 'admission_batch_id', 'pay_stage'
    ];
}
