<?php

namespace App\Tenant\Quiz;

use Illuminate\Database\Eloquent\Model;

class QuizStyle extends Model
{
    protected $guarded = [];
    public function quizQuestions()
    {
        return $this->hasMany(QuizQuestion::class, 'quiz_question_id', 'id');
    }
}
