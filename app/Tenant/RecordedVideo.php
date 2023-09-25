<?php

namespace App\Tenant;

use Illuminate\Database\Eloquent\Model;

class RecordedVideo extends Model
{
    protected $guarded = ['id'];

    public function staffSubject()
    {
        return $this->belongsTo(StaffSubject::class ,'staff_subject_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'approved_by', 'id');
    }

     /**
     * Get all of the lesson note chats.
     */
    public function forumChats()
    {
        return $this->morphMany('App\Tenant\ForumChat', 'chatable');
    }


    /**
     * Get all of the lesson note student ratings.
     */
    public function UserRatings()
    {
        return $this->morphMany('App\Tenant\UserRating', 'ratingable');
    }

    /**
     * Get all of the lesson note student performance.
     */
    public function UserMonitor()
    {
        return $this->morphMany('App\Tenant\UserMonitor', 'monitorable');
    }
}
