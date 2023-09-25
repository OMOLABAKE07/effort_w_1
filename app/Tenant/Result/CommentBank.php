<?php

namespace App\Tenant\Result;

use Illuminate\Database\Eloquent\Model;

class CommentBank extends Model
{
    protected $guarded = [];

    public function CommentGrade()
    {
        return $this->belongsTo(CommentGrade::class, 'comment_grade_id');
    }
}
