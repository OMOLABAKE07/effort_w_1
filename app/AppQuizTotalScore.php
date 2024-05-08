<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AppQuizTotalScore extends Model
{
    protected $connection = 'mysql';
    protected $table = 'app_quiz_total_scores';
    protected $guarded = [];
}
