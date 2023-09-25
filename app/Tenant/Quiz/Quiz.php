<?php

namespace App\Tenant\Quiz;

use App\Tenant\SessionTerm;
use App\Tenant\User;
use App\Tenant\UserRating;
use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    protected $guarded = [];
    protected $with =["quizSesTerm", "quizCategory"];
    public function questions()
    {
        return $this->hasMany(QuizQuestion::class);
    }

    public function category()
    {
        return $this->belongsTo(QuizCategory::class, 'quiz_category_id', 'id');
    }

    public function quizDuration()
    {
        return $this->hasMany(QuizDuration::class);
    }

    public function quizTimeSpent()
    {
        return $this->hasMany(QuizTimeSpent::class);
    }

    public function quizSesTerm()
    {
        return $this->belongsTo(SessionTerm::class, 'session_term_id','id');
    }

    public function quizCategory()
    {
        return $this->belongsTo(QuizCategory::class, 'quiz_category_id','id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function QuizRatings()
    {
        return $this->morphMany(UserRating::class, 'ratingable');
    }
}
