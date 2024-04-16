<?php

namespace App;

use Stancl\Tenancy\Database\Models\Tenant as BaseTenant;
use Stancl\Tenancy\Contracts\TenantWithDatabase;
use Stancl\Tenancy\Database\Concerns\HasDatabase;
use Stancl\Tenancy\Database\Concerns\HasDomains;

class Tenant extends BaseTenant implements TenantWithDatabase
{
    use HasDatabase, HasDomains;
    // protected $with = ['agent'];


    public static function getCustomColumns(): array
    {
        return [
            'id',
            'tenant_name',
            'tenant_short_name',
            'admin_email',
            'admin_phone',
            'social_link',
            'admin_lname',
            'admin_fname',
            'session_id',
            'agent_id',
            'address',
            'lga_id',
            'status',
            'data',
            'color',
            'modular',
            'school_code',
            'school_type',
            'settlement_account',
            'bank_name',
            'is_imported'
        ];
    }


    public function domains()
    {
        return $this->hasMany(config('tenancy.domain_model'), 'tenant_id');
    }

    public function tenantGateway()
    {
        return $this->hasOne(TenantGateway::class);
    }


    /**
     * Get the post that owns the comment.
     */
    public function agent()
    {
        return $this->belongsTo('App\Agent', 'agent_id', 'id');
    }

    /**
     * Get the post that owns the comment.
     */
    public function state_lga()
    {
        return $this->belongsTo('App\StateLga', 'lga_id', 'id');
    }
}
