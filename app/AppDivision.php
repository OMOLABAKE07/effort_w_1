<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AppDivision extends Model
{
    protected $connection = 'mysql';
    protected $table = 'app_divisions';
    protected $guarded = [];
}
