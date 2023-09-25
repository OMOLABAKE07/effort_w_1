<?php

namespace App\Tenant\Homework;

use Illuminate\Database\Eloquent\Model;

class HomeworkQuestion extends Model
{
    protected $guarded = [];

    public function homework()
    {
       return $this->belongsTo(Homework::class);
    }

    public function answer()
    {
        return $this->hasMany(HomeworkAnswer::class);
    }
}
