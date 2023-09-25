<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Tenant\ClassDescription;
use App\Tenant\Classes;
use App\Tenant\Programme;
use App\Tenant\ProgrammeClass;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClassesController extends Controller
{



    ///function to get all classes in subschool
    public function getClasses($id)
    {
        ///////////Class with their descriptions, then i used whereHas function to join classes to division so i can get the classes for the selected school
        // $classes = Classes::with('classDescription')->whereHas('division', function (Builder $query) use ($id) {
        //     $query->where('sub_school_id', $id);
        // })->with('division')->orderBy('order', 'asc')->get(); ///order by the "order" colunm. ///I used with 'division' to get the division along with the class (not nesecessay though)

       $classes = ProgrammeClass::whereHas('myClass.division', function (Builder $query) use ($id) {
        $query->where('sub_school_id', $id);
    })->with(['myClass', 'myProgramme', 'myClassDescription'])->get();
        return $classes;
    }

    public function getClass($id ,$program_id)
    {
// dd($program_id);
        ///////////function to get a particular Class with its descriptions
        // $class = Classes::with('classDescription')->where('id', $id)->first();
        // $class = Classes::with('programClass.myClassDescription')->where('id', $id)->first();
        $class = ProgrammeClass::whereHas('myClass.division', function (Builder $query) use ($id) {
            // $query->where('sub_school_id', $id);
        })
        ->where(['class_id'=>$id, 'program_id'=>$program_id])
        ->with(['myClass.programClass','myClassDescription'])->first();

        return $class;
    }


    ////////function to update class order in Subschool
    public function updateClass(Request $request, $id)
    {
        // dd($request->all());

        //////loop through the classes
        foreach ($request->all() as $key => $class) {
            /////update the order of the class based on the array key
            Classes::where('id', $class['id'])->update(['order' => ($key + 1)]);
        }

        activity()->log('Updated Class Arms');

        return true;
    }

    /////function to delete class
    public function deleteClass(Request $request, $id)
    {

        return Classes::with('programmes', 'classDescription')->where('id', $id)->delete();
        // check if the clases has been assigned to a program or class description
        // find programme

        // $program_class  = Programme::find($id)->with('classes'); 
        // $class_desc  = ClassDescription::find($id)->count(); 

        // return $program_class->classes()->wherePivot('classes_id','=',$id)->toSql();

    }

    //////function to update class name
    public function updateClassName(Request $request)
    {

        Classes::where('id', $request->all()['class_id'])->update(['class_name' => $request->all()['my_class']['class_name']]);
    }


    /////function to add class arm
    public function addClassArm(Request $request, $id)
    {
        // /////perform validation first
        if (count($request->all()) < 1) {
            return response()->json(['status' => 'false', 'error' => 'Add at least one arm'], 422);
        } else {
            foreach ($request->all() as $key => $data) {
                ////////create subSchol
                ClassDescription::create([
                    'arm_name' => $data,
                    "program_class_id" => $id,
                ]);
            }
        }
    }

    public function editClassOrder(Request $request, $id)
    {

        $user = Auth::user();
        $validatedData = $request->validate([
            'order_id' => 'required ',
        ]);

        
        Classes::where('id', $request->order_id)->update([
            "order" => $id,
        ]);

        activity()
                // ->performedOn($reset_adm_status)
                ->withProperties([
                    'class name' => $request->class_name, 
                    
                    'prog name' => $request->prog_name,
                ])
                ->log('edited Class Order For ' . $request->class_name .' '. $request->prog_name);
        
        return response()->json(['success' => 'Class order edited successfully'], 280);

    }


    ////function update class arm
    public function updateClassArm(Request $request)
    {
        /////vaidate input data
        $validatedData = $request->validate([
            'arm_name' => 'required ',
        ]);

        ///// create class arm data to database
        ClassDescription::where('id', $request->input('id'))->update([
            "arm_name" => $request->input('arm_name'),
        ]);
    }

    /////function to delete class arm
    public function deleteClassArm($id)
    {
        // check if a student exist in this class

        ClassDescription::where('id', $id)->delete();
    }



    //////function to create class
    public function addClass(Request $request, $id)
    {
        /////vaidate input data
        $validatedData = $request->validate([
            'division' => 'required ',
            'name' => 'required ',
        ]);

        /////get the highest order number in the division
        $maxOrder =  Classes::whereHas('division', function (Builder $query) use ($id) {
            $query->where('sub_school_id', $id);
        })->max('order');

        ///// create class data to database
        Classes::create([
            "class_name" => $request->input('name'),
            "division_id" => $request->input('division'),
            "order" => $maxOrder + 1,
        ]);
    }
}
