<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class BackupSubscription extends Model
{
    protected $connection = 'mysql_backup';
    protected $table = 'subscriptions';
}
