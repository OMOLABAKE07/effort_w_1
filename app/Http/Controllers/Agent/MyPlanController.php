<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\MyPlan;
use App\Plan;
use App\Agent;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;

class MyPlanController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($id = null)
    {
        if (is_null($id)) {
            $id = Auth::user()->id;
        }

        $plan = MyPlan::with('plan')->where('agent_id', $id)->paginate(100);

        return Inertia::render('Agent/MyPlans/Index', ['plans' => $plan]);
    }


    /**
     * Method to update plans
     */
    public function update(Request $request)
    {
        //
        $myplan = MyPlan::where('id', $request->input('id'));
        $plan = Plan::where('id', $request->input('plan_id'))->first();

        $validated = $request->validate([
            'display_name' => 'required',
            'price' => 'required',
        ]);

        if ($plan->price > $request->input('price')) {

            return response()->json(['message' => "Your price cannot be less than the system's default price for this plan"], 422);
        } else {
            $myplan->update([
                'display_name' => $request->display_name,
                'price' => $request->price,
            ]);

            return Redirect::route('agent.my_plan')->with('success', 'Plan Details Updated Successfully ');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function seed_agent_plans()
    {

        $agents = Agent::without('tenants')->where('status','active')->get();
        // $agents = Agent::without('tenants')->where(['org_title' => 'Wema Bank', 'status' => 'active'])->get();
        $plans = Plan::where('status', 'active')->get();

        foreach ($agents as $agent) {
            foreach ($plans as $plan) {
                $my_plan = MyPlan::firstOrNew([
                    'agent_id' => $agent->id,
                    'plan_id' => $plan->id,
                    'display_name' => $plan->name,
                    'price' => $plan->price
                ]);
                $my_plan->status = 'active';

                $my_plan->save();
            }
        }
        
        dd("Process completed");
    }

    public function manage_status(Request $request)
    {
        return $this->switch_session_status($request->get('id'), $request->get('status'));
    }

    private function switch_session_status($id, $status)
    {
        return MyPlan::where('id', $id)
            ->update([
                'status' => $status
            ]);
    }
    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
