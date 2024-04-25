<?php

namespace App\Tenant\Bursary;

use App\Tenant\Classes;
use App\Tenant\SessionTerm;
use App\Tenant\SubSchool;
use Illuminate\Database\Eloquent\Model;

class BursarySchedule extends Model
{
    protected $fillable = ['sub_school_id','class_id','session_term_id', 'bursary_payment_category_id', 'bursary_instalment_id', 'bursary_payment_name_id', 'amount'];

    protected $with = ['paymentname'];

    public function subschool()
    {
        return $this->belongsTo(SubSchool::class);
    }

    public function myClass()
    {
        return $this->belongsTo(Classes::class, 'class_id', 'id');
    }

    public function sesterm()
    {
        return $this->belongsTo(SessionTerm::class,'session_term_id');
    }

    public function paycategory()
    {
        return $this->belongsTo(BursaryPaymentCategory::class);
    }

    public function payinstalment()
    {
        return $this->belongsTo(BursaryInstalment::class, 'bursary_instalment_id', 'id');
    }

    public function paymentname()
    {
        return $this->belongsTo(BursaryPaymentName::class, 'bursary_payment_name_id', 'id');
    }

    public function paytransactions()
    {
        return $this->hasMany(BursaryPaymentTransaction::class, 'bursary_schedule_id', 'id');
    }

}
