<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class LessonNote extends Model
{
    protected $connection = 'mysql';
    protected $table = 'app_lesson_notes';
    protected $guarded = [];
}
