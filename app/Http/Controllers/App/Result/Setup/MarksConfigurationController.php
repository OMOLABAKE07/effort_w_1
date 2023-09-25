<?php

namespace App\Http\Controllers\App\Result\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Tenant\Result\ResultMarksConfiguration;
use App\Tenant\Result\Result;
use Illuminate\Support\Facades\Cookie;
use Inertia\Inertia;
use Illuminate\Support\Facades\Redirect;
use App\Tenant\Division;
use App\Events\SessionTermActivated;

class MarksConfigurationController extends Controller
{
    //
    private $subschool_id;

    public function __construct()
    {
        $this->subschool_id = Cookie::get('current_sub_school');
    }
    public function index($id)
    {
        $mark = ResultMarksConfiguration::with('division')->where('id',$id)->first();
        return Inertia::render('App/Result/Settings/Marks/ConfigureMark' , ['configurations' => $mark]);
    }

    // Function to get marks configuratin for a specific session-term
    public function get_configuration(Request $request){
       $sestermId = '';

        if($request->has('filters')) {
            if(!is_null($request->input('filters.sesTermId'))) {
               $sestermId = $request->input('filters.sesTermId');
            }
            else{
                $sestermId = getActiveTerm($this->subschool_id)->id;
            }
        }
       $mark = ResultMarksConfiguration::with('division')->where('session_term_id',$sestermId)->get();

       return $mark;
    }

    // Function to set marks ocnfiguration
    public function set_configuration(Request $request){
        $term_percentage = $request->input('term_percentage');
        if ($term_percentage['first_term'] ==0 && $term_percentage['second_term'] ==0 && $term_percentage['third_term'] ==0) {
            $term_percentage = null;
        }
        $configuration = ResultMarksConfiguration::where('id',$request->input('id'))->first();
        $rec = [];
        foreach($request->input('tests') as $key => $value){

            $rec[$value[0]] = $value[1];
            $rec[$value[0]]['entities'] = [];
            
            
            foreach ($request->input('entities')[$key] as $entKey => $ent) {
                
                $rec[$value[0]]['entities'][$ent[0]] = [];
                
                $rec[$value[0]]['entities'][$ent[0]] = $ent[1];
            } 
             
        }
        $configuration->update([
            'exam_max_score' => $request->input('exam'),
            'ca_max_score' => $request->input('ca'),
            'no_of_ca' => $request->input('numofCA'),
            'max_point' => $request->input('max_point'),
            'use_decimal' => $request->input('use_decimal'),
            'ca_content' => json_encode($rec),
            'term_percentage' => $term_percentage ? json_encode($term_percentage):null,
            'student_position_method' => $request->input('studentPosition'),
            'result_upload_choice' => $request->input('result_upload_choice')
         ]);

         activity()
         ->performedOn($configuration)
         ->withProperties([
             'Maximum Obtainable Score (Exam)' => $request->input('exam'),
             'Maximum Obtainable Score (C.A)' => $request->input('ca'),   
             'Number of C.As' => $request->input('numofCA')      
         ])
         ->log('Confgured Marks and C.A settings');

         return true;
    }

    //function to synchronize result setup

    public function sync_config() {
        $sesterm = getActiveTerm($this->subschool_id);
        event(new SessionTermActivated($sesterm));
    }

    public function reset_config() {

        $sesterm = getActiveTerm($this->subschool_id); 
        $delete_result = Result::where('session_term_id', $sesterm->id)->delete();
        $delete_config = ResultMarksConfiguration::where('session_term_id', $sesterm->id)->delete();

        $marks_configuration = [
            'exam_max_score' => 70,
            'ca_max_score' => 30,
            'no_of_ca' => 1,
            'ca_content' => [
                              'ca1'=> [
                                  'display_name'=> 'C.A',
                                  'max_score' => 30,
                                  'entities' => [
                                      'entity1'=> [
                                          'display_name'=> 'C.A',
                                          'max_score' => 30,
                                      ]
                                    ]
                              ]
                            ],
            'session_term_id' => $sesterm->id
      ];

      $divisions = Division::where('sub_school_id',$this->subschool_id)->get();
    
     foreach($divisions as $division){

        ResultMarksConfiguration::firstOrCreate([
            'exam_max_score' => $marks_configuration['exam_max_score'],
            'ca_max_score' => $marks_configuration['ca_max_score'],
            'no_of_ca' => $marks_configuration['no_of_ca'],
            'ca_content' => json_encode($marks_configuration['ca_content']),
            'session_term_id' => $marks_configuration['session_term_id'],
            'division_id' => $division->id
            ]
        );

     }

    }

}
