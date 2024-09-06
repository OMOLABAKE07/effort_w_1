<?php

namespace App\Tenant\Bursary;

use App\Tenant\SessionTerm;
use App\Tenant\Student;
use App\Tenant\User;
use Illuminate\Database\Eloquent\Model;

class BursaryPaymentTransaction extends Model
{
    protected $table = 'bursary_payment_transactions';
    protected $guarded = [];

    public function student()
    {
        return $this->belongsTo(Student::class, 'user_id', 'user_id');
    }

    public function sesterm()
    {
        return $this->belongsTo(SessionTerm::class,);
    }

    public function payschedule()
    {
        return $this->belongsTo(BursarySchedule::class, 'bursary_schedule_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function bursary_schedules()
    {
        return $this->belongsTo(BursarySchedule::class, 'bursary_schedule_id', 'id');
    }

    public static function boot()
    {
        parent::boot();
        static::updated(function ($transaction) {
            dispatch(function () use ($transaction) {
                if ($transaction->status = 'APPROVED') {
                    // Call UpdateInvoicePayment function to update paid_amount in BursaryInvoice
                    UpdateInvoicePayment($transaction->user_id, $transaction->bursary_schedule_id, $transaction->amount_paid);
                }
            });
        });
    }
}
