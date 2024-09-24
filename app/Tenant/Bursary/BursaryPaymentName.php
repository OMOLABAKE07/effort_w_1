<?php

namespace App\Tenant\Bursary;

use Illuminate\Database\Eloquent\Model;

class BursaryPaymentName extends Model
{

    protected $table = 'bursary_payment_names';
    protected $fillable = ['name', 'applicable_to_prospective', 'pay_option', 'bank_name', 'bank_code', 'account_number', 'account_name', 'rev_code', 'old_revenue_code', 'modules', 'status', 'created_at', 'updated_at'];

    public function payschedules()
    {
        return $this->hasMany(BursarySchedule::class);
    }
}
