<?php

namespace App;


use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Message extends Model
{
    protected $fillable = [
        'from', 'to', 'message', 'is_read', 'filename'
    ];
    
    protected $appends=['published'];

    public function getPublishedAttribute(){
        return Carbon::createFromTimeStamp(strtotime($this->attributes['created_at']) )->diffForHumans();
    }

    // set relationship for contact and messages
    public function agentFrom()
    {
        return $this->belongsTo('App\Agent', 'from', 'id');
    }

    // set relationship for contact and messages
    public function agentTo()
    {
        return $this->belongsTo('App\Agent', 'to', 'id');
    }
}
