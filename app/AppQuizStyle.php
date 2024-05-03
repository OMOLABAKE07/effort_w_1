<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AppQuizStyle extends Model
{
    protected $connection = 'mysql';
    protected $table = 'app_quiz_styles';
    protected $guarded = [];
}
