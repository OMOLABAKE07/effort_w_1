<?php

namespace App;

use App\Tenant\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentTransaction extends Model
{
    protected $guarded=[];
    protected $connection = 'mysql';

    public function paymentRevenuHead():BelongsTo
    {
      return $this->belongsTo(PaymentRevenueHead::class, 'payment_revenue_head_id', 'id');
    }

    public function tenant():BelongsTo
    {
      return $this->belongsTo(Tenant::class, 'tenant_id', 'id');
    }

    public function users():BelongsTo
    {
      return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
