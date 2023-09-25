<?php

namespace App\Tenant\Bursary;

use App\Tenant\Student;
use Illuminate\Database\Eloquent\Model;

class BursaryPaymentTransaction extends Model
{
    protected $table = 'bursary_payment_transactions';
    protected $guarded = ['id'];

    public function student()
    {
        return $this->belongsTo(Student::class, 'user_id', 'user_id');
    }

    public function sesterm()
    {
        return $this->belongsTo(SessionTerm::class);
    }

    public function payschedule()
    {
        return $this->belongsTo(BursarySchedule::class, 'bursary_schedule_id', 'id');
    }

    
}
