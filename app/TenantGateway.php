<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class TenantGateway extends Model
{
    protected $connection = 'mysql';
    protected $fillable = [
        'gateway_id', 'tenant_id', 'gateway_merchant_id', 'gateway_public_key', 'gateway_private_key', 'currency'
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function gateway()
    {
        return $this->belongsTo(Gateway::class);
    }

}
