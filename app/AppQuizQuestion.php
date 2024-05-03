<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AppQuizQuestion extends Model
{
    protected $connection = 'mysql';
    protected $table = 'app_quiz_questions';
    protected $guarded = [];
}
