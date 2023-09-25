<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\MyPlan;

class Plan extends Model
{
    protected $connection = 'mysql';

    protected $fillable = [
        'name', 'price', 'description', 'status', 'type', 'data'

    ];

    public function modules()
    {
        return $this->belongsToMany('App\Module', 'plan_module', 'plan_id', 'module_id');
    }

    public function subscriptions()
    {
        return $this->belongsTo('App\Subscription','plan_id');
    }

    public function my_plan() {
        return $this->belongsTo('App\MyPlan', 'plan_id');
    }
}
