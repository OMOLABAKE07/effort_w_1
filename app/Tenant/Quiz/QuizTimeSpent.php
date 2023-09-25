<?php

namespace App\Tenant\Quiz;

use Illuminate\Database\Eloquent\Model;

class QuizTimeSpent extends Model
{
    protected $guarded = [];

    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }
    
}
