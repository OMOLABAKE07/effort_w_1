<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Gateway extends Model
{

    protected $connection = 'mysql';
    protected $fillable = [
        'gateway_name', 'status', 'code'
    ];

    public function tenantGateways()
    {
        return $this->hasMany(TenantGateway::class);
    }
}
