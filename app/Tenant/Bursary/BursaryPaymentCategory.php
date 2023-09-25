<?php

namespace App\Tenant\Bursary;

use App\Tenant\StudentRegistration;
use Illuminate\Database\Eloquent\Model;

class BursaryPaymentCategory extends Model
{
    protected $table = 'bursary_payment_categories';
    protected $fillable = ['name','description','status'];

    public function payschedules()
    {
        return $this->hasMany(BursarySchedule::class);
    }

    public function registrations()
    {
        return $this->hasMany(StudentRegistration::class);
    }
}
