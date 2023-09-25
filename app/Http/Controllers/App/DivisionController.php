<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Tenant\Division;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class DivisionController extends Controller
{
    ///select division in a subschool
    public function getDivision($id){
        $division = Division::where("sub_school_id", $id)->get();

        return $division;
        
    }

    ///select division in a subschool
    public function getAllDivision(){
        $subSchoolId = Cookie::get('current_sub_school');
        $division = Division::where("sub_school_id", $subSchoolId)->get();

        return $division;
        
    }

    /****
     * This function is to edit division
     * 
     */
    public function editDivision(Request $request, $id){

        // dd($request->all());

        $validatedData = $request->validate([
            'div_name' => 'required',
            'div_title' => 'required',
            
        ]);

        activity()->log('Edited School Division');

        return Division::where('id', $id)->update([
                'div_name' => $request->input('div_name'),
                'div_title' => $request->input('div_title'),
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
        return Division::where('id', $id)
            ->update([
                'status' => $status
            ]);
    }

    /**
     * 
     * Delete Division
     */
    public function deleteDivision($id){
        dd($id);
    }

}
