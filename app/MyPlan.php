<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class MyPlan extends Model
{
    protected $connection = 'mysql';

    protected $table = 'agent_plans';

    protected $fillable = [
        'agent_id', 'plan_id', 'display_name', 'price', 'status',

    ];

    public function plan()
    {
        return $this->hasOne(Plan::class, 'id' , 'plan_id');
    }


}
