<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class BackUpSchool extends Model
{
    protected $connection = 'mysql_backup';
    protected $table = 'tenants';
    protected $keyType = 'string';
    public $incrementing = false;
    protected $primaryKey = 'id';

    public static function getCustomColumns(): array
    {
        return [
            'id',
            'tenant_name',
            'tenant_short_name',
            'admin_email',
            'admin_phone',
            'admin_lname',
            'admin_fname',
            'session_id',
            'agent_id',
            'address',
            'lga_id',
            'status',
            'color',
            'modular',
            'school_code',
            'school_type',
            'settlement_account',
            'bank_name'
        ];
    }
}
