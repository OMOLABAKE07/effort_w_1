<?php

namespace App\Tenant\Quiz;

use Illuminate\Database\Eloquent\Model;

class QuizCategory extends Model
{
    protected $table = 'quiz_categories';
    protected $guarded = [];

    public function quizzes()
    {
        return $this->HasMAny(Quiz::class);
    }

    public function quizCat()
    {
        return $this->belongsTo(Quiz::class, 'id');
    }
}
