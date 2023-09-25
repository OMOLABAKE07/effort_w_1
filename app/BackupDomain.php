<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class BackupDomain extends Model
{
    protected $connection = 'mysql_backup';
    protected $table = 'domains';
}
