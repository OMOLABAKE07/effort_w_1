<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AgentGateway extends Model
{
    protected $connection = 'mysql';
    protected $fillable = [
        'gateway_id', 'agent_id', 'gateway_merchant_id', 'gateway_public_key', 'gateway_private_key', 'currency'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    // protected $hidden = [
    //     'gateway_merchant_id', 'gateway_public_key',
    //     'gateway_private_key'
    // ];

    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }

    public function gateway()
    {
        return $this->belongsTo(Gateway::class);
    }

}
