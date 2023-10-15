<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PayCashSubscription extends Model
{

    protected $fillable = [
        'payment_method',
        'bank_paid_amount',
        'bank_ref_no',
        'bank_pay_date',
    ];

    public function subscription(): BelongsTo
    {
        return $this->belongsTo(Subscription::class);
    }
}
