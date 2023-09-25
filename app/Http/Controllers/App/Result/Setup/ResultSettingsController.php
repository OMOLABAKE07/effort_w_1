<?php

namespace App\Http\Controllers\App\Result\Setup;

use App\Events\SessionTermActivated;
use App\Http\Controllers\Controller;
use App\Tenant\Result\ResultGrade;
use App\Tenant\Result\ResultMarksConfiguration;
use App\Tenant\Result\ResultTemplate;
use App\Tenant\Division;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Inertia\Inertia;
use PHPUnit\Util\TestDox\ResultPrinter;

class ResultSettingsController extends Controller
{

    private $subschool_id;

    public function __construct()
    {
        $this->subschool_id = Cookie::get('current_sub_school');
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return Inertia::render('App/Result/Settings/Index');
    }

    public function affective_index()
    {
        return Inertia::render('App/Result/Settings/APDomain/MarkDomain.vue');
    }
    ///Function to check set
    public function check_setup(){
        
        $sestermId = getActiveTerm($this->subschool_id)->id;

        $check_grades = ResultGrade::where('session_term_id', $sestermId)->first();
        $check_templates = ResultTemplate::where('session_term_id', $sestermId)->first();
        $check_marks = ResultMarksConfiguration::where('session_term_id', $sestermId)->first();

       if(($check_grades == null)){
        return 'not set';

       }
       else {
           return 'set';
       }
    }

    //function to synchronize result setup
    public function sync_setup() {
        $sesterm = getActiveTerm($this->subschool_id);
        // dd($sesterm);
        event(new SessionTermActivated($sesterm));
    }

    /**
     * 
     * --------------------
     * FUnction to create grade
     * ----------------------
     */
    public function createGrade(Request $request){

        $subschool_id = Cookie::get('current_sub_school');
        $request->validate([
            'max' => 'required|numeric|max:100',
            'min' => 'required|numeric|max:100',
            'grade' => 'required',
            'remark' => 'required',   
            'division_id' => 'required',         
            'sesterm' => 'required',
            'point' => 'required',
        ]);
        
        // $checkMax = ResultGrade::where('max_score', $request->input('max'))->where('min_score', $request->input('max'))->where('sub_school_id', $subschool_id)->where('session_term_id', $request->input('sesterm'))->count();
        // $checkMin = ResultGrade::where('min_score', $request->input('min'))->where('max_score', $request->input('min'))->where('sub_school_id', $subschool_id)->where('session_term_id', $request->input('sesterm'))->count();

        // if($checkMax > 0 || $checkMin > 0){
        //     return response()->json(['message' => 'Grade Score already exist.'], 422);
        // }
       $division = Division::where('id' , $request->input('division_id'))->first();
// dd( $request->input('point'));
        ResultGrade::create([
            'point' => $request->input('point'),
            'max_score' => $request->input('max'),
            'min_score' => $request->input('min'),
            'grade' => $request->input('grade'),
            'remark' => $request->input('remark'),
            'division_id' => $request->input('division_id'),
            'session_term_id' => $request->input('sesterm'),
        ]);

        activity()
        ->withProperties([
            'Max' => $request->input('max'),
            'Min' => $request->input('min'),
            'Grade' => $request->input('grade'),
            'Remark' => $request->input('remark'), 
            'point' => $request->input('point'), 
            'Division' => $division->div_name                   
        ])
        ->log('Created a new result grade.');
    
        return true;
    }

    /**
     * 
     * --------------------
     * FUnction to get grades
     * ----------------------
     */
    public function getGrade(Request $request){

        $ses_term = getActiveTerm($this->subschool_id);
        
        if($request->has('filters')) {
  
            if(!is_null($request->input('filters.sesterm_id'))){
                $sestermId = $request->input('filters.sesterm_id');
           } else {
             $ses_term = getActiveTerm($this->subschool_id);
             $sestermId = $ses_term->id;
           }

            if(!is_null($request->input('filters.div_id'))){
                $divId = $request->input('filters.div_id');
           } else {
             $division = Division::where('sub_school_id',$this->subschool_id)->first();
             $divId = $division->id;
           }
        }

        $grades = ResultGrade::with ('division')->where(['division_id' => $divId,'session_term_id'=> $sestermId])->get();

        return $grades;
    }

    /**
     * 
     * --------------------
     * FUnction to update grade
     * ----------------------
     */
    public function updateGrade(Request $request){

        $request->validate([
            'max_score' => 'required|numeric|max:100',
            'min_score' => 'required|numeric|max:100',
            'grade' => 'required',
            'remark' => 'required',            
            'session_term_id' => 'required',
        ]);    

        $grade = ResultGrade::find($request->input('id'));
        $grade->max_score =$request->input('max_score');
        $grade->min_score = $request->input('min_score');
        $grade->grade = $request->input('grade');
        $grade->point = $request->input('point');
        $grade->remark = $request->input('remark');
        $grade->session_term_id = $request->input('session_term_id');

        $grade->save();

        activity()
        ->withProperties([
            'Old Max' => $grade->getOriginal('max_score'),
            'Old Min' => $grade->getOriginal('min_score'),
            'Old Grade' => $grade->getOriginal('grade'), 
            'Old Grade Point' => $grade->getOriginal('point'), 
            'Old Remark' => $grade->getOriginal('remark'),
            'New Max' => $request->input('max_score'),
            'New Min' => $request->input('min_score'),
            'New Grade' => json_encode($request->input('grade')),
            'New Grade Point' => $request->input('point'),
            'New Remark' => $request->input('remark'),
            
        ])
        ->log('Changed result grade');      
    
        return true;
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
        $old_status = ResultGrade::where('id', $id)->select('status')->first();

        ResultGrade::where('id', $id)
            ->update([
                'status' => $status
            ]);
            

        activity()
        ->withProperties([
            'Old Status' => $old_status,
            'New Status' => $status,           
        ])
        ->log('Changed grade status');
        
        return true;
    }

    
    /**
     * FUnction to delete mark
     */
    public function deleteMark($id){

        ResultGrade::where('id',$id)->delete();
 
         activity()
         ->withProperties([
     
         ])
         ->log('Deleted mark configuration');
     }
}
