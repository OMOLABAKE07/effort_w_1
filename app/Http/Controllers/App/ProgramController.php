<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Tenant\Classes;
use App\Tenant\Programme;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class ProgramController extends Controller
{
     ///select program in a subschool
     public function getProgram(Request $request, $id){

        $program = Programme::whereHas('division', function (Builder $query) use ($id) {
            $query->where('sub_school_id', $id);
        });

        if (!is_null($request->input('data.division'))) {
            $searchData = $request->input('data.division');
            $program->where('division_id', $searchData);
        }

        return $program->with(['division', 'classes'])->get();
        
    }

    /****
     * This function is to edit program
     * 
     */
    public function editProgram(Request $request, $id){

        $validatedData = $request->validate([
            'prog_name' => 'required',
            'division_id' => 'required',
            
        ]);

        activity()->log('Edited School Programme');

        return Programme::where('id', $id)->update([
                'prog_name' => $request->input('prog_name'),
                'division_id' => $request->input('division_id'),
        ]);

    }

    /**
     * 
     * Function to add program
     */

     public function addProgram(Request $request){

        $validatedData = $request->validate([
            'program' => 'required',
            'division' => 'required',
            
        ]);

        return Programme::create([
                'prog_name' => $request->input('program'),
                'division_id' => $request->input('division'),
        ]);

    }


    /**
     * Manage subscholl status
     */
    public function manage_status(Request $request)
    {
        return $this->switch_module_status($request->get('id'), $request->get('status'));
    }


    /**
     * 
     */
    private function switch_module_status($id, $status)
    {
        return Programme::where('id', $id)
            ->update([
                'status' => $status
            ]);
    }

    /**
     * 
     * Delete program
     */
    public function deleteProgram($id){
        dd($id);
    }

    /**
     * 
     * get classes allocated to program
     */
    public function getClassesWithProg($id){

        $subschool_id = Cookie::get('current_sub_school');

        if(is_null($subschool_id)) {

            $subschool_id = session('current_sub_school');
        }

        $classes = Classes::whereHas('programmes', function (Builder $query) use ($id) {
            $query->where('program_id', $id);
        })->whereHas('division', function (Builder $query) use ($subschool_id) {
            $query->where('sub_school_id', $subschool_id);
        })->with('programmes')->get(); 

        return $classes;

    }

    /**
     * 
     * Classes without program
     */
     public function getClassesWithoutProg($id){

        $subschool_id = Cookie::get('current_sub_school');

        $classes = Classes::whereDoesntHave('programmes', function (Builder $query) use ($id) {
            $query->where('program_id', $id);
        })->whereHas('division', function (Builder $query) use ($subschool_id) {
            $query->where('sub_school_id', $subschool_id);
        })->with('programmes')->get(); 

        return $classes;

    }


    /**
     * 
     * Merge class to program
     */
    public function updateClasses(Request $request, $id){

        if(empty($request->all())){
            return response()->json(['status' => 'false', 'error' => 'Select at least one class'], 422);
        } else {

            $program = Programme::find($id);

            foreach ($request->all() as $key => $value) {
                $program->classes()->attach(explode(',', $value)[1]);
            }  
            
            return true;
        }
        
    }

    /**
     * 
     * Detach class from program
     */

    public function removeClasses(Request $request, $id){



        $program = Programme::find($id);

        $program->classes()->detach($request->input('id'));
        
        return true;
        
    }

}
