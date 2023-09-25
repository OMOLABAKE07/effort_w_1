<?php

namespace App\Listeners;

use App\Events\AgentCreated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

use App\Agent;
use App\Plan;
use App\MyPlan;

class AgentPlanListener
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  AgentCreated  $event
     * @return void
     */
    public function handle(AgentCreated $event)
    {
        //

        $agentId = $event->agent->id;
        $plans = Plan::where('status','active')->get();
        
           
            foreach($plans as $plan) {
                $my_plan = MyPlan::create([
                    'agent_id' => $agentId,
                    'plan_id' => $plan->id,
                    'display_name' => $plan->name,
                    'price' =>$plan->price,
                    'status' => 'active'
                ]);
            }

    }
}
