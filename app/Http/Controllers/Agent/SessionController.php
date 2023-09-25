<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Session;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;

class SessionController extends Controller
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
        return Inertia::render('Agent/Session/Index');
    }

    /**
     * function to get all sessions in Sessions table
     */
    public function get_sessions(Request $request)
    {
        $session = Session::select('*');

        if ($request->has('filter')) {
            //todo: query for filters
        }
        return $session->paginate(10);
    }

    /**
     * Create session method
     */
    public function create_session(Request $request)
    {
        $data = $request->sess_name;
        $expand = explode("/", $data);
        if ($expand[1] - $expand[0] == 1) {
            $this->validate($request, [
                'sess_name' => 'required | unique:app_sessions,sesname',
                'status' => 'required',
            ]);
            Session::create([
                'sesname' => $request->input('sess_name'),
                'status' => $request->input('status'),
            ]);
            return Redirect::route('agent.session')->with('success', 'Your changes are saved now.');
        } else {
            return Redirect::route('agent.session')->with('error', 'Session not created.');
        }
    }

    /*
        ** function to change session status 
    */
    public function manage_status(Request $request)
    {
        return $this->switch_session_status($request->get('id'), $request->get('status'));
    }

    private function switch_session_status($id, $status)
    {
        return Session::where('id', $id)
            ->update([
                'status' => $status
            ]);
    }

    private function switch_session_current($id)
    {
        Session::where('is_current', 'yes')
            ->update([
                'is_current' => 'no'
            ]);

        return Session::where('id', $id)
            ->update([
                'is_current' => 'yes'
            ]);
    }

    public function switch_current(Request $request)
    {
        return $this->switch_session_current($request->get('id'));
    }

    /*
        * Update session details method
    */
    public function update_session(Request $request)
    {

        $session = Session::where('id', $request->input('id'));
        $validated = $request->validate([
            'sess_name' => 'required|unique:app_sessions,sesname,' . $request->input('id'),
            'status' => 'required',
        ]);

        $session->update([
            'sesname' => $request->input('sess_name'),
            'status' => $request->status
        ]);



        return Redirect::route('agent.session')->with('success', 'Session Details Updated Successfully ');
    }
}
