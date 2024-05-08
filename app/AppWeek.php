<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AppWeek extends Model
{
    protected $connection = 'mysql';
    protected $table = 'app_weeks';
    protected $guarded = [];
}
