<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Module;
use App\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;
use stdClass;

class PackageController extends Controller
{
    //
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

        return Inertia::render('Agent/Package/Index');
    }
    /**
     * this get the packages
     */

    public function get_packages(Request $request)
    {

        $package = Package::select('*');

        if ($request->has('filter')) {
            //todo: query for filters
        }
        return $package->paginate(10);
    }

    /*
        create package method
    */
    public function create_package(Request $request)
    {
        // dd($request->all());

        $validatedData = $request->validate([
            'pac_name' => 'required | unique:packages',
            'pac_description' => 'required',
            'pac_icon' => 'required',
            'pac_status' => 'required'
        ]);


        Package::create([
            'pac_name' => $request->input('pac_name'),
            'pac_description' => $request->input('pac_description'),
            'pac_icon' => $request->input('pac_icon'),
            'pac_status' => $request->input('pac_status')
        ]);

        return Redirect::route('agent.package')->with('success', 'Your changes are saved now.');
    }

    /*
        * Update package details method
    */
    public function update_package(Request $request)
    {

        $package = Package::where('id', $request->input('id'));
            $validated = $request->validate([
                'pac_name' => 'required',
                'pac_description' => 'required',
                'pac_icon' => 'required',
                'pac_status' => 'required'
            ]);

            $package->update([
                'pac_name' => $request->pac_name,
                'pac_description' => $request->pac_description,
                'pac_icon' => $request->pac_icon,
                'pac_status' => $request->pac_status
            ]);



        return Redirect::route('agent.package')->with('success', 'Package Details Updated Successfully ');;
    }

    /**
     * Method to change package status
     */

    public function manage_status(Request $request)
    {
        return $this->switch_package_status($request->get('id'), $request->get('status'));
    }

    private function switch_package_status($id, $status)
    {
        return Package::where('id', $id)
            ->update([
                'pac_status' => $status
            ]);
    }

    public function module_package($id){

        $modules = Module::whereHas('packages', function ($query) use ($id) {
            $query->where('package_id', $id);
            $query->where('pac_status', 'active');
        })                
        ->orWhereDoesntHave('packages', function($query){
            $query->where('pac_status', 'active');
        })
        // ->orWhereHas('packages', function ($query) use ($id) {
        //     $query->where('package_id', $id);
        // })
        ->with('packages')->get();

        return $modules;
    }


    public function save_module_package(Request $request, $id){

        //////find selected plan
        $package = Package::find($id);

        /////declare empty array variable
        $postData = [];
        
        //////decode post data
        $datas = json_decode($request->input('data'), true);
        
        /////loop through modules
        foreach ($datas as $key => $data) {

            //////push the ID of only selected modules to the empty array
            if($data['ckstatus'] == true){
                array_push($postData, $data['id']);
            } 

        }

        ///////delete all relationship in the pivot table
        $package->modules()->detach();

        /////add the new rationship data to the pivot table
        $package->modules()->attach($postData);

        ////return true
        return true;
    }


    //////////////function to show list of modules in a package
    public function module_package_show(Request $request, $id){

        $modules = Module::whereHas('packages', function ($query) use ($id) {
            $query->where('package_id', $id);
        })                
        ->with('packages')->paginate(10);

        return $modules;
    }
    
    

}
