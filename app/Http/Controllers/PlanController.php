<?php

namespace App\Http\Controllers;

use App\Agent;
use App\Plan;
use App\Package;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PlanController extends Controller
{
    public function index(Request $request)
    {
        
        $plans = Plan::with(['modules'])->where('status', 'active')
                         ->where('data', 'like', '%' . $request->data . '%')
                        ->get();
        return  response()->json($plans);
    }

    public function plan(Request $request, $id)
    {
        $plan = Plan::with(['modules'])->where('id', $id)->first();
        return  response()->json($plan);
    }

    
    public function package_plan($id)
    {

        $packs = Package::whereHas('modules.plans', function (Builder $query) use ($id) {
            $query->where('plan_id', $id);
        })->with('modules')->get();

        return $packs;
    }

    public function get_lock_subscription(Request $request)
    {
        $super_agent = Agent::without('tenants')->where('org_title', 'OGMOEST')->first();

        dd("$super_agent");
        return $super_agent;
    }
}
