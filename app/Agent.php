<?php

namespace App;

use App\Events\AgentCreated;
use App\Notifications\Agent\MailResetPasswordToken;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Ramsey\Uuid\Uuid;
use Spatie\Activitylog\Traits\LogsActivity;

class Agent extends Authenticatable implements MustVerifyEmail
{
    use Notifiable;

    protected $connection = 'mysql';

    protected $guard = 'agent';
    protected $with = ['tenants'];
    public $incrementing = false;

    /**
     * Boot the Model.
     */
    public static function boot()
    {
        Parent::boot();

        static::creating(function ($instance) {
            $instance->id = Uuid::uuid4();
        });

        // Parent::boot();

        Agent::created(function($model){
            event(new AgentCreated($model));
        });
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'email',
        'password', 'phone',
        'image', 'status',
        'address', 'is_super_admin',
        'referer',
        'id', 'lga_id',
        'access_level',
        'permissions', 'org_name', 'org_title',
        'bank_name', 'bank_code',
        'account_number',
        'account_name',
        'commission',
        'color',
        'revenue_code'
    ];



    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];


    /**
     * Set the user's email.
     *
     * @param  string  $value
     * @return void
     */
    public function setEmailAttribute($value)
    {
        $this->attributes['email'] = strtolower($value);
    }
    /**
     * Send a password reset email to the user
     */
    public function sendPasswordResetNotification($token)
    {
        $this->notify(new MailResetPasswordToken($token));
    }

    /**
     * Get the subagent for the Agent.
     */
    public function sub_agents()
    {
        return $this->hasMany('App\Agent', 'referer', 'id');
    }

    /**
     * Get the post that owns the comment.
     */
    public function super_agent()
    {
        return $this->belongsTo('App\Agent', 'referer', 'id');
    }

    /**
     * Get the post that owns the comment.
     */
    public function state_lga()
    {
        return $this->belongsTo('App\StateLga', 'lga_id', 'id');
    }


    /**
     * Get the tenant for the Agent.
     */
    public function tenants()
    {
        return $this->hasMany('App\Tenant', 'agent_id', 'id');
    }

    public function sentMessage()
    {
        return $this->hasMany('App\Message', 'from', 'id');
    }

    public function receivedMessage()
    {
        return $this->hasMany('App\Message', 'to', 'id');
    }

    public function agentGateway()
    {
        return $this->hasOne(AgentGateway::class);
    }
}
