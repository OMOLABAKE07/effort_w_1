<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AppQuiz extends Model
{
    protected $connection = 'mysql';
    protected $table = 'app_quizzes';
    protected $guarded = [];


    public function questions()
    {
        return $this->hasMany(AppQuizQuestion::class);
    }
    // public function quizDuration()
    // {
    //     return $this->hasMany(QuizDuration::class);
    // }

    // public function quizTimeSpent()
    // {
    //     return $this->hasMany(QuizTimeSpent::class);
    // }

    // public function quizSesTerm()
    // {
    //     return $this->belongsTo(SessionTerm::class, 'session_term_id','id');
    // }
    public function quizSesTerm()
    {
        return $this->belongsTo(Session::class, 'session_term_id','id');
    }

    // public function user()
    // {
    //     return $this->belongsTo(User::class, 'created_by', 'id');
    // }

    // public function QuizRatings()
    // {
    //     return $this->morphMany(UserRating::class, 'ratingable');
    // }
}
