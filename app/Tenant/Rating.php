<?php

namespace App\Tenant;

use Illuminate\Database\Eloquent\Model;

class Rating extends Model
{
    protected $guarded = ['id'];

    public function UserRatings()
    {
        return $this->hasMany(UserRating::class); 
    }
}
