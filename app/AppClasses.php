<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AppClasses extends Model
{
    protected $connection = 'mysql';
    protected $table = 'app_classes';
    protected $guarded = [];
}
