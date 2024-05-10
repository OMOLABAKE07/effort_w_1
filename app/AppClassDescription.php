<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AppClassDescription extends Model
{
    protected $connection = 'mysql';
    protected $table = 'app_class_descriptions';
    protected $guarded = [];
}
