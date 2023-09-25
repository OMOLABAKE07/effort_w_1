<?php

namespace App;

use App\Tenant\SubSchool;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class Subscription extends Model
{
    protected $connection = 'mysql';
    protected $table = 'subscriptions';
    protected $with = ['my_plans'];

    protected $fillable = [
        'tenant_id', 'sub_school_id', 'session_id', 'term_id', 'plan_id', 'agent_plan_id','discount', 'status', 'amount',
        'subscription_mode', 'sub_sch_type'
    ];

    public function sessions()
    {
        return $this->hasOne(Session::class, 'id', 'session_id');
    }

    public function terms()
    {
        return $this->hasOne(Term::class, 'id', 'term_id');
    }

    public function plans()
    {
        return $this->hasOne(Plan::class, 'id', 'plan_id');
    }

    public function my_plans()
    {
        return $this->hasOne(MyPlan::class, 'id', 'agent_plan_id');
    }

    public function transactions()
    {
        return $this->hasMany(SubscriptionTransaction::class, 'trans_id', 'subscription_id');
    }

    public function school()
    {
        return $this->belongsTo(SubSchool::class);
    }
}
