<?php

namespace App\Tenant\Homework;

use App\Tenant\User;
use App\Tenant\UserRating;
use Illuminate\Database\Eloquent\Model;

class Homework extends Model
{
    protected $table = 'homeworks';
    protected $guarded = [];
    
    public function questions()
    {
        return $this->hasMany(HomeworkQuestion::class);
    }

    public function category()
    {
        return $this->belongsTo(HomeworkCategory::class, 'homework_cat_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function HomeworkRatings()
    {
        return $this->morphMany(UserRating::class, 'ratingable');
    }
}
