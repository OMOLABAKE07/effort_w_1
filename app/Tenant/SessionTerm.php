<?php

namespace App\Tenant;

use App\Events\SessionTermActivated;
use App\Tenant\Bursary\BursarySchedule;
use App\Tenant\Quiz\Quiz;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class SessionTerm extends Model
{
    protected $table = 'session_terms';

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected $fillable = [
        'id', 'session_id', 'term_id', 'status', 'sub_school_id'
    ];

    protected $with = ['term','session'];


    public function term()
    {
        return $this->belongsTo(Term::class);
    }

    public function quizTerm()
    {
        return $this->belongsTo(Quiz::class, 'id');
    }

    public function session()
    {
        return $this->belongsTo(Session::class);
    }

    public function week_terms()
    {
        return $this->hasMany('App\WeekTerm', 'session_term_id', 'id');
    }

    public function payschedules()
    {
        return $this->hasMany(BursarySchedule::class);
    }

    public function paytransactions()
    {
        return $this->hasMany(BursarySchedule::class);
    }
    /**
     * this function checks if a session is created and emits events to create result setup
     */
    protected static function boot(){
        Parent::boot();
        SessionTerm::created(function($model){
            event(new SessionTermActivated($model));
        });
    }
}
