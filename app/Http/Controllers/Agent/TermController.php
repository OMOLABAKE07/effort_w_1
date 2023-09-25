<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Term;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;

class TermController extends Controller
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
        return Inertia::render('Agent/Term/Index');
    }

    /**
     * function to get all Terms in Terms table
     */
    public function get_terms(Request $request)
    {
        $term = Term::select('*')->get();

        return $term;
    }

    /**
     * Create Term method
    */
    public function create_term(Request $request)
    {
        $this->validate($request,[
            'term_name' => 'required | unique:app_terms,term_name',
            'status' => 'required',
        ]);
        Term::create([
            'term_name' => $request->input('term_name'),
            'status' => $request->input('status'),
        ]);
        return Redirect::route('agent.term')->with('success', 'Your changes are saved now.');
    }

    /*
        ** function to change Term status 
    */
    public function manage_status(Request $request)
    {
        return $this->switch_term_status($request->get('id'), $request->get('status'));
    }

    private function switch_term_status($id, $status)
    {
        return Term::where('id', $id)
            ->update([
                'status' => $status
            ]);
    }

    /*
        * Update session details method
    */
    public function update_term(Request $request)
    {

        $term= Term::where('id', $request->input('id'));
            $validated = $request->validate([
                'term_name' => 'required|unique:app_terms,'.$request->input('id'),
                'status' => 'required'
            ]);

            $term->update([
                'term_name' => $request->input('term_name'),
                'status' => $request->status
            ]);



        return Redirect::route('agent.term')->with('success', 'Session Details Updated Successfully ');
    }
}
