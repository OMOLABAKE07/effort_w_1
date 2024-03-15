<?php

namespace App\Http\Controllers\Agent;

use App\Agent;
use App\Http\Controllers\Controller;
use App\Mail\AgentCreatedMail;
use App\Mail\AgentRegisterMail;
use App\MyPlan;
use App\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;


class AgentController extends Controller
{
    /**
     * This is the constructor path
     */
    public function __construct()
    {
        $this->middleware(['auth']);
    }

    /**
     * this is the index
     *
     */
    public function index(Request $request)
    {
        return Inertia::render('Agent/Agent/Index');
    }


    /**
     * this get the agent data
     */
    public function get_agents(Request $request)
    {
        //dd(Auth::user()->id);
        $agent = Agent::with(['sub_agents', 'super_agent', 'state_lga', 'agentGateway.gateway']);

        if ($request->has('filters')) {
            if (!is_null($request->input('filters.level'))) {
                $agent->where('access_level', $request->input('filters.level'));
            }

            if (!is_null($request->input('filters.lga_id'))) {
                $agent->where('lga_id', $request->input('filters.lga_id'));
            }

            if (!is_null($request->input('filters.search'))) {
                $searchData = $request->input('filters.search');
                $agent->where('org_name', 'like', "%{$searchData}%");
                $agent->orWhere('org_title', 'like', "%{$searchData}%");
                $agent->orWhere('name', 'like', "%{$searchData}%");
                $agent->orWhere('email', 'like', "%{$searchData}%");
            }
        }



        if (Auth::user()->access_level > 1) {
            $agent->where('referer', Auth::user()->id);
        }

        $agent->where('id', '!=', Auth::user()->id);

        return $agent->orderBy('access_level')->paginate(10);
    }

    /**
     * this get all the agent data without pagination
     */
    public function get_all_agents(Request $request)
    {
        //dd(Auth::user()->id);
        $agent = Agent::without('tenants')->with(['sub_agents', 'super_agent', 'state_lga', 'agentGateway.gateway']);

        if ($request->has('filters')) {
            if (!is_null($request->input('filters.level'))) {
                $agent->where('access_level', $request->input('filters.level'));
            }

            if (!is_null($request->input('filters.lga_id'))) {
                $agent->where('lga_id', $request->input('filters.lga_id'));
            }

            if (!is_null($request->input('filters.search'))) {
                $searchData = $request->input('filters.search');
                $agent->where('org_name', 'like', "%{$searchData}%");
                $agent->orWhere('org_title', 'like', "%{$searchData}%");
                $agent->orWhere('name', 'like', "%{$searchData}%");
                $agent->orWhere('email', 'like', "%{$searchData}%");
            }
        }



        if (Auth::user()->access_level > 1) {
            $agent->where('referer', Auth::user()->id);
        }

        $agent->where('id', '!=', Auth::user()->id);

        return $agent->orderBy('access_level')->get();
    }

    /**
     * this get the tenant-agent data
     */
    public function get_tenant_agents(Request $request)
    {
        //dd(Auth::user()->id);
        $agent = Agent::without('tenants')->with(['sub_agents', 'super_agent', 'state_lga']);

        if ($request->has('filters')) {
            if (!is_null($request->input('filters.level'))) {
                $agent->where('access_level', $request->input('filters.level'));
            }

            if (!is_null($request->input('filters.lga_id'))) {
                $agent->where('lga_id', $request->input('filters.lga_id'));
            }
        }



        if (Auth::user()->access_level > 1) {
            $agent->where('referer', Auth::user()->id);
        }

        $agent->where('id', '!=', Auth::user()->id);

        return $agent->orderBy('access_level')->get();
    }

    /**
     *this function is used to get all referer
     */
    public function get_referer(Request $request, $id)
    {
        // return Agent::where([['access_level', '<', 3], ['id', '!=', $id]])->get();
        return Agent::without('tenants')->where('access_level', '<', 3)
            ->where('id', '!=', $id)->get();
    }


    /**
     * Create agent method
     */
    public function create_agent(Request $request)
    {
        $request->validate([
            'org_name' => 'required',
            'org_title' => 'required',
            'email' => 'required|unique:agents|max:255',
            'phone' => 'required|unique:agents|max:255',
            'name' => 'required',
            'address' => 'required',
            'lga_id' => 'required',
        ]);

        $color = array("headcolor" => $request->input('headcolor'), "sidecolor" => $request->input('sidecolor'), "bodycolor" => $request->input('bodycolor'));

        $agent = Agent::create([
            'org_name' => $request->input('org_name'),
            'org_title' => $request->input('org_title'),
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'phone' => $request->input('phone'),
            'image' => 'https://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848',
            'address' => $request->input('address'),
            'password' => bcrypt('12345'),
            'status' => 'inactive',
            'lga_id' => $request->input('lga_id'),
            'access_level' => 3,
            'permissions' => json_encode(['add_tenant']),
            'referer' => Auth::id(),
            'color' => json_encode($color),
        ]);

        Mail::to($agent)->queue(new AgentCreatedMail($agent));

        Mail::to(config('mail.admin.address'))
            ->queue(new AgentRegisterMail($agent));

        return Redirect::route('agent.agent'); //->with('success', 'Your changes are saved now.');
    }



    /**
     * Update agent method and also set permissions
     */
    public function update_agent(Request $request)
    {

        $agent = Agent::without('tenants')->where('id', $request->input('id'));

        if ($request->has('permissions')) {
            $agent->update([
                'access_level' => $request['access_level'],
                'permissions' => json_encode($request['permissions'])
            ]);
        } else {
            $validated = $request->validate([
                $request->email == '' ? '' : 'email' => 'required|max:255|unique:agents,email,' . $request->input('id'),
                $request->phone == '' ? '' : 'phone' => 'required|max:255|unique:agents,phone,' . $request->input('id'),
                'org_name' => 'required',
                'org_title' => 'required',
                'name' => 'required',
                'address' => 'required',
                'id' => 'required'
            ]);

            $agent->update([
                'email' => $request->email,
                'phone' => $request->phone,
                'org_name' => $request->org_name,
                'org_title' => $request->org_title,
                'name' => $request->name,
                'address' => $request->address,
                'lga_id' => $request->lga_id,
            ]);
        }


        return Redirect::route('agent.agent')->with('success', 'Agent Details Updated Successfully ');
    }

    /**
     * Update agent commission method
     */
    public function update_commission(Request $request)
    {

        $agent = Agent::without('tenants')->where('id', $request->input('id'))->first();

        ///Variable to store authenticated user
        $referrer = Auth::user();

        //// Condition to check if the person attempting to set commission is a referrer or agent level 1
        if ($agent->referer != $referrer['id'] && $referrer['access_level'] != 1) {
            return Redirect::route('agent.agent')->with('error', 'You are not allowed to set commission');
        }
        //// Check if the value submitted is less than o or greater than 100
        elseif (($request->commission < 0) || ($request->commission > 100)) {
            return Redirect::route('agent.agent')->with('error', 'The value you entered is out of range');
        } else {
            $validated = $request->validate([
                'commission' => 'required',
                'id' => 'required'
            ]);

            $agent->update([
                'commission' => $request->commission,
            ]);

            return Redirect::route('agent.agent')->with('success', 'Commission Updated Successfully ');
        }
    }

    public function update_referer(Request $request)
    {
        $agent = Agent::without('tenants')->where('id', $request->input('id'));
        $agent_access_level = Agent::without('tenants')->where('id', $request->input('id'))->value('access_level');
        $referer_access_level = Agent::without('tenants')->where('id', $request->input('referer'))->value('access_level');

        $validated = $request->validate([
            'referer' => 'required|nullable',
            'id' => 'required'
        ]);

        if ($referer_access_level == '1') {
            $agent->update([
                'referer' => ($request->referer == '') ? NULL : $request->referer,
                'access_level' => '2'
            ]);
        } else if ($referer_access_level == '2' && $agent_access_level == '3') {
            $agent->update([
                'referer' => ($request->referer == '') ? NULL : $request->referer,
            ]);
        } else if ($referer_access_level == '2' && $agent_access_level == '2') {
            $agent->update([
                'referer' => ($request->referer == '') ? NULL : $request->referer,
                'access_level' => '3'
            ]);
        }

        return Redirect::route('agent.agent')->with('success', 'Agent Referer Set Successfully ');;
    }

    public function manage_status(Request $request)
    {
        return $this->switch_agent_status($request->get('id'), $request->get('status'));
    }

    private function switch_agent_status($id, $status)
    {
        return Agent::without('tenants')->where('id', $id)
            ->update([
                'status' => $status
            ]);
    }


    public function profile(Request $request)
    {
        return Inertia::render('Agent/Agent/Profile');
    }

    public function color($id)
    {
        $color = Agent::without('tenants')->where('id', $id)->first(['color']);
        return response()->json($color);
    }

    public function savecolor(Request $request, $id)
    {

        $color = array("headcolor" => $request->input('headcolor'), "sidecolor" => $request->input('sidecolor'), "bodycolor" => $request->input('bodycolor'));

        if ($request->input('type') == 'agent') {
            return Agent::without('tenants')->where('id', $id)
                ->update([
                    'color' => json_encode($color)
                ]);
        }

        if ($request->input('type') == 'tenant') {
            return Tenant::where('id', $id)
                ->update([
                    'color' => json_encode($color)
                ]);
        }
    }

    /**
     * Function to delete agent
     */
    public function delete(Request $request)
    {
        $id = $request->input('id');
        MyPlan::where('agent_id', $id)->delete();
        Agent::without('tenants')->where('id', $id)->delete();
    }

    /**
     * get subschools in school
     */
    public function getAgentSchools(Request $request, $id)
    {

        $schools = Tenant::where('agent_id', $id)->paginate(10);
        return $schools;
    }
}
