<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Tenant\Session;
use App\Session as AgentSession;

class SessionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        return Inertia::render('App/Academic/Session');
    }

    /**
     * function to get all sessions in Sessions table
     */
    public function get_sessions(Request $request)
    {
        $session = Session::all();
        return $session;
    }

    public function get_agent_sessions(Request $request)
    {

        $sch_init_session = tenant('session_id');

        $agent_session = AgentSession::whereNotIn('id',Session::pluck('id')->toArray())->get();

        // $agent_session = AgentSession::where('id','>=', $sch_init_session)->whereNotIn('id',Session::select('id')->get())->where('status','active')->get();

        return $agent_session;
    }

    public function manage_status(Request $request)
    {
        return $this->switch_status($request->get('id'), $request->get('status'));
    }

    private function switch_status($id, $status)
    {
        $session = Session::where('id',$id)->first();
        if ($status == 'active') {
            $deactivate = Session::where('status', 'active')->update(['status' => 'inactive']);
        }
       $update = Session::where('id', $id)->update(['status' => $status]);

       activity()
       ->withProperties(['status' => $status])
       ->log('Changed session status from '.$session->status.' to '.$status);

       return $update;
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
            $this->validate($request, [
                'sesname' => 'required | unique:sessions,sesname',
                'status' => 'required',
            ]);
            Session::create([
                'id' => $request->input('sesid'),
                'sesname' => $request->input('sesname'),
                'status' => $request->input('status'),
            ]);

            activity()->log('Create a new sesssion');

            return true;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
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
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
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
