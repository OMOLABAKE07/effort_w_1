<?php

namespace App\Listeners;

use App\Events\SessionTermActivated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use App\Tenant\Result\ResultMarksConfiguration;
use App\Tenant\Result\ResultGrade;
use App\Tenant\Result\ResultTemplate;
use App\Tenant\Division;
use App\Tenant\Result\ResultAffective;
use App\Tenant\Result\ResultPsychomotor;

class ResultSetupListener
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  SessionTermActivated  $event
     * @return void
     */
    public function handle(SessionTermActivated $event)
    {
        
        $sestermId = $event->sessionterm->id;
        $subschid = $event->sessionterm->sub_school_id;

        $templates = [
            'result_sample' => 'Sample 1',
            'enable_ca_report' => 'no',
            'session_term_id' => $sestermId,
            'sub_school_id' => $subschid
        ];

        $grades = [
                    [
                    'min_score' => 80,
                    'max_score' => 100,
                    'grade' => 'A',
                    'remark' => 'Excellent',
                    'session_term_id' => $sestermId,
                    'status' => 'active',
                    'division_id' => ''
                    ],
                    [
                        'min_score' => 60,
                        'max_score' => 79,
                        'grade' => 'B',
                        'remark' => 'Very Good',
                        'session_term_id' => $sestermId,
                        'status' => 'active',
                        'division_id' =>''
                    ],
                    [
                        'min_score' => 50,
                        'max_score' => 59,
                        'grade' => 'C',
                        'remark' => 'Good',
                        'session_term_id' => $sestermId,
                        'status' => 'active',
                        'division_id' => ''
                    ],
                    [
                        'min_score' => 45,
                        'max_score' => 49,
                        'grade' => 'D',
                        'remark' => 'Fair',
                        'session_term_id' => $sestermId,
                        'status' => 'active',
                        'division_id' => ''
                    ],
                    [
                        'min_score' => 40,
                        'max_score' => 44,
                        'grade' => 'E',
                        'remark' => 'Poor',
                        'session_term_id' => $sestermId,
                        'status' => 'active',
                        'division_id' => ''
                    ],
                    [
                        'min_score' => 0,
                        'max_score' => 39,
                        'grade' => 'F',
                        'remark' => 'Very Poor',
                        'session_term_id' => $sestermId,
                        'status' => 'active',
                        'division_id' => ''
                ]
            ];
        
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
                      'session_term_id' => $sestermId
                ];
    

        $psychomotor = [
            [
                'name' => 'Handwriting',
                'status' => 'active',
                'session_term_id' => $sestermId
            ],
            [
                'name' => 'Games & Sports',
                'status' => 'active',
                'session_term_id' => $sestermId
            ],
            [
                'name' => 'Fluency',
                'status' => 'active',
                'session_term_id' => $sestermId
            ],
            [
                'name' => 'Handling of Tools',
                'status' => 'active',
                'session_term_id' => $sestermId
            ],
            [
                'name' => 'Drawing & Painting',
                'status' => 'active',
                'session_term_id' => $sestermId
            ],
            [
                'name' => 'Crafts',
                'status' => 'active',
                'session_term_id' => $sestermId
            ]
        ];

        $affective = [
            [
                'name' => 'Punctuality',
                'status' => 'active',
                'session_term_id' => $sestermId
            ],
            [
                'name' => 'Neatness',
                'status' => 'active',
                'session_term_id' => $sestermId
            ],
            [
                'name' => 'Honesty',
                'status' => 'active',
                'session_term_id' => $sestermId
            ],
            [
                'name' => 'Self Control',
                'status' => 'active',
                'session_term_id' => $sestermId
            ],
            [
                'name' => 'Attentiveness in Class',
                'status' => 'active',
                'session_term_id' => $sestermId
            ],
            [
                'name' => 'Leadership',
                'status' => 'active',
                'session_term_id' => $sestermId
            ],
        ];



        // this populates records in the result affectives table 
        foreach ($affective as $key => $value) {
            ResultAffective::firstOrCreate($value);
        }

        // this populates records in the result grades table 
        foreach ($psychomotor as $key => $value) {
            ResultPsychomotor::firstOrCreate($value);
        }

        //   this creates result templates
        ResultTemplate::firstOrCreate($templates);

        $divisions = Division::where('sub_school_id', $subschid)->get();

        // this populates record in the result configuration settings table

        foreach ($divisions as $division) {

            $result_marks = ResultMarksConfiguration::firstOrNew(array('division_id' => $division->id, 'session_term_id' => $marks_configuration['session_term_id']));

            $result_marks->exam_max_score = $marks_configuration['exam_max_score'];
            $result_marks->ca_max_score = $marks_configuration['ca_max_score'];
            $result_marks->no_of_ca = $marks_configuration['no_of_ca'];
            $result_marks->ca_content = json_encode($marks_configuration['ca_content']);
            $result_marks->session_term_id = $marks_configuration['session_term_id'];
            $result_marks->division_id = $division->id;

            $result_marks->save();
        }


      // this populates records in the result grades table 
    foreach ($grades as $grade) {
      
        foreach ($divisions as $division) {
            $grade['division_id'] = $division->id;
          
       }
       $result_grade = ResultGrade::firstOrCreate($grade);
    }


  }
}
