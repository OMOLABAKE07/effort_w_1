<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\MyPlan;
use App\Plan;
use App\Tenant\SubSchool;
use Illuminate\Support\Facades\Cookie;

class AgentsPlanController extends Controller
{
    //
    public function get_agent_plans(Request $request)
    {
        $data = $request->data;

        $plans = MyPlan::where('agent_id', tenant('agent_id'))
            // ->where('plan_id', '!=', 11)
            ->where('status', 'active')
            ->whereHas('plan', function ($q) use ($data) {
                $q->where('data', 'LIKE', '%' . $data . '%');
                $q->where('status', 'active');
            })->get();

        return  response()->json($plans);
    }

    public function get_agent_plans_per_user(Request $request)
    {

        $subschid = Cookie::get('current_sub_school');
        $subschool = SubSchool::where('id', $subschid)->first();

        $plans = MyPlan::where(['agent_id' => tenant('agent_id'), 'plan_id' => 11])->get();

        foreach ($plans as $pln) {
            $pln->price = $subschool->subscription_amount;
        }
        return  response()->json($plans);
    }

    public function get_higher_plans(Request $request)
    {
        $data = $request->data;
        $plan_id = $request->plan;
        $plans = MyPlan::where('agent_id', tenant('agent_id'))->where('plan_id', '>', $plan_id)->where('status', 'active')
            ->whereHas('plan', function ($q) use ($data) {
                $q->where('data', 'LIKE', '%' . $data . '%');
                $q->where('status', 'active');
            })->get();

        return  response()->json($plans);
    }

    public function plan_details(Request $request, $id)
    {
        $my_plan = MyPlan::where('id', $id)->first();
        $plan = Plan::with(['modules'])->where('id', $my_plan->plan_id)->first();
        return  response()->json($plan);
    }
}
