<?php

namespace App\Http\Controllers\Agent;

use App\Agent;
use App\Http\Controllers\Controller;
use App\Package;
use App\Module;
use Illuminate\Http\Request;
use App\Plan;
use App\MyPlan;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Illuminate\Support\Facades\Redirect;

class PlanController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $plan = Plan::paginate(100);
        return Inertia::render('Agent/Plan/Index', ['plans' => $plan]);
    }

    public function get_all_plans()
    {
        // query to get all the plans;
        $plans = Plan::where('status', 'active')->get();

        // return the plans
        return  response()->json($plans);
    }

    public function get_plan(Request $request, $id)
    {
      return Plan::where('id', $id)->get();
    }

    /**
     * Method to add new plan
     */
    public function create(Request $request)
    {
        ////Input validation

        $validatedData = $request->validate([
            // 'name' => 'required | unique:plans',
            'description' => 'required',
            'price' => 'required',
            'status' => 'required'
        ]);

        /////Here the plan is added to database after the data has been validated
        $data = array("students_limit"=>$request->input('students_limit'));
        Plan::create([
            'name' => $request->input('name'),
            'description' => $request->input('description'),
            'price' => $request->input('price'),
            'status' => $request->input('status'),
            'data' =>json_encode($data)
        ]);

        return Redirect::route('agent.plan')->with('success', 'Your changes are saved now.');
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $plan = Plan::where('id', $request->input('id'));
        $validated = $request->validate([
            'name' => 'required',
            'description' => 'required',
            'price' => 'required',
            'status' => 'required'
        ]);
        $data = array("students_limit"=>$request->input('students_limit'));
        $plan->update([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'status' => $request->status,
            'data' =>json_encode($data)
        ]);



        return Redirect::route('agent.plan')->with('success', 'Plan Details Updated Successfully ');
    }


    /**
     * Method to change plan status
     */

    public function manage_status(Request $request)
    {
        //this method redirects to the  switch plan status function to update the plan status
        return $this->switch_plan_status($request->get('id'), $request->get('status'));
    }

    private function switch_plan_status($id, $status)
    {
        return Plan::where('id', $id)
            ->update([
                'status' => $status
            ]);
    }

    /////////get all modules with their respective plan and selected package
    public function package_plan($id)
    {

        $packs = Package::with(['modules.plans' => function ($query) use ($id) {
            $query->where('plan_id', $id);
        }])->where('pac_status', 'active')->get();

        return $packs;
    }

    public function plan_module(Request $request, $id)
    {

        //////find selected plan
        $plan = Plan::find($id);

        /////declare empty array variable
        $postData = [];

        //////decode post data
        $datas = json_decode($request->input('data'), true);

        /////loop through package to get modules
        foreach ($datas as $key => $data) {

            //////loop through modules to get single module data
            foreach ($data['modules'] as $key => $module) {

                //////push the ID of only selected modules to the empty array
                if ($module['ckmstatus'] == true) {
                    array_push($postData, $module['id']);
                }
            }
        }

        ///////delete all relationship in the pivot table
        $plan->modules()->detach();

        /////add the new rationship data to the pivot table
        $plan->modules()->attach($postData);

        ////return true
        return true;
    }

    public function toggle_lock_subscription(Request $request)
    {


       if($request->value == false){
            $super_agent= Agent::without('tenants')->where('org_title', 'OGMOEST')->update([
                'lock_subscription' => 'no'
            ]);
            activity()->log("Disable lock subscription");
       }
       elseif($request->value == true){
            $super_agent=Agent::without('tenants')->where('org_title', 'OGMOEST')->update([
                'lock_subscription' => 'yes'
            ]);
            activity()->log("Enabled lock subscription");
       }

       return true;
    }

    public function lock_subscription()
    {
        
        $super_agent = Agent::without('tenants')->where('org_title', 'OGMOEST')->first();

        // dd("$super_agent");

        return response()->json(['status' => true, 'data' => $super_agent]);

    }

    
}
