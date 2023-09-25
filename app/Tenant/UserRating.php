<?php

namespace App\Tenant;

use Illuminate\Database\Eloquent\Model;
 
class UserRating extends Model
{

    protected $guarded = ['id']; 
    /** 
     * Get the  ratingable model.
     */ 
    public function ratingable() 
    { 
        return $this->morphTo(); 
    } 

    public function student() 
    { 
        return $this->belongsTo(User::class, 'student_id', 'id'); 
    } 

    public function rating() 
    { 
        return $this->belongsTo(Rating::class, 'rating_id', 'id');  
    } 
} 
