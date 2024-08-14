<?php

namespace App\Tenant\Bursary;

use Illuminate\Database\Eloquent\Model;

class BursarySettlement extends Model
{
    protected $guarded = [];

    protected $fillable = ['settlement_id'];

    public function transactions()
    {
        return $this->hasMany(BursaryPaymentTransaction::class, 'settlement_id', 'settlement_id');
    }
}
