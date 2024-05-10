<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AppReadingLessonNoteMode extends Model
{
    protected $connection = 'mysql';
    protected $table = 'app_reading_lesson_note_modes';
    protected $guarded = [];
}
