<?php

namespace App\Tenant\Quiz;

use Illuminate\Database\Eloquent\Model;

class QuizQuestion extends Model
{
    protected $guarded = [];

    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }

    public function style()
    {
        return $this->belongsTo(QuizStyle::class, 'quiz_style_id', 'id');
    }

    public function answer()
    {
        return $this->hasMany(QuizAnswer::class);
    }
}
