<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Module;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;

class ModuleController extends Controller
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
        return Inertia::render('Agent/Module/Index');
    }

    /**
     * function to get all data in Module table
     */
    public function get_modules(Request $request)
    {
        $module = Module::select('*');

        if ($request->has('filters')) {
            //todo: query for filters
            if (!is_null($request->input('filters.search'))) {
                $searchData = $request->input('filters.search');
                $module->where('mod_name', 'like', "%{$searchData}%");
            }
        }
        return $module->paginate(10);
    }

       /**
     * Create module method
     */
    public function create_module(Request $request)
    {
        $validatedData = $request->validate([

            'mod_name' => 'required | unique:modules',
            'mod_status' => 'required',
            'mod_link' => 'required',
            'mod_description' => 'required',
        ]);


        Module::create([
            'mod_name' => $request->input('mod_name'),
            'mod_status' => $request->input('mod_status'),
            'mod_links' => $request->input('mod_link'),
            'mod_description' => $request->input('mod_description'),


        ]);

        return Redirect::route('agent.module')->with('success', 'Your changes are saved now.');
    }

     /**
     * Update module method
     */
    public function update_module(Request $request)
    {

        $module = Module::where('id', $request->input('id'));



            $validated = $request->validate([

                'mod_name' => 'required',
                'mod_status' => 'required|nullable',
                'mod_link' => 'required',
                'mod_description' => 'required',
            ]);

            $module->update([
                'mod_name' => $request->mod_name,
                'mod_status' => $request->mod_status,
                'mod_links' => $request->mod_link,
                'mod_description' =>$request->mod_description,

            ]);



        return Redirect::route('agent.module')->with('success', 'Module Details Updated Successfully ');;
    }


    public function manage_status(Request $request)
    {
        return $this->switch_module_status($request->get('id'), $request->get('status'));
    }

    private function switch_module_status($id, $status)
    {
        return Module::where('id', $id)
            ->update([
                'mod_status' => $status
            ]);
    }

    ////////////function to delete module
    public function delete_module($id){
        $module = Module::find($id);

        $module->packages()->detach();
        $module->plans()->detach();
        $module->delete();

        return true;
    }









}
