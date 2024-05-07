<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AppClassProgramme extends Model
{
    protected $connection = 'mysql';
    protected $table = 'app_class_programmes';
    protected $guarded = [];
}
