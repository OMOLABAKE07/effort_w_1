<?php

namespace App\Tenant\Bursary;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BursarySettlement extends Model
{
    use HasFactory;

    public function transactions()
    {
        return $this->hasMany(BursaryPaymentTransaction::class, 'settlement_id', 'settlement_id');
    }
}
