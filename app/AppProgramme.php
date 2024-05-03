<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AppProgramme extends Model
{
    protected $connection = 'mysql';
    protected $table = 'app_programmes';
    protected $guarded = [];
}
