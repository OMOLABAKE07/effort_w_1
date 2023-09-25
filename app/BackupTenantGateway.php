<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class BackupTenantGateway extends Model
{
    protected $connection = 'mysql_backup';
    protected $table = 'tenant_gateways';
}
