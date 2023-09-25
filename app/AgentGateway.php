<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AgentGateway extends Model
{
    protected $connection = 'mysql';
    protected $fillable = [
        'gateway_id', 'agent_id', 'gateway_merchant_id', 'gateway_public_key', 'gateway_private_key', 'currency'
    ];

    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }

    public function gateway()
    {
        return $this->belongsTo(Gateway::class);
    }

}
