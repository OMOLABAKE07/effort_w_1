<?php

namespace App\Http\Controllers;

use App\Http\Controllers\App\Result\ReportSheet\ReportSheetController;
use App\Tenant\Result\ResultPublish;
use App\Tenant;
use App\Tenant\ClassDescription;
use App\Tenant\Classes;
use App\Tenant\Division;
use App\Tenant\Programme;
use App\Tenant\Result\ResultMarksConfiguration;
use App\Tenant\SessionTerm;
use App\Tenant\Stage;
use App\Tenant\StudentRegistration;
use App\Tenant\SubjectGroup;
use App\Tenant\Curriculum;
use App\Tenant\SubSchool;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;

class ResultPublishController extends Controller
{
    public function fixDeletedRecords()
    {
        $subschid = Cookie::get('current_sub_school');
        $subschool =  SubSchool::where('id', $subschid)->first();
        $subschidType = $subschool->sub_sch_type;
        $divisions = Division::where('sub_school_id', $subschid)->first();
        $curriculum = Curriculum::where(['sub_school_id' => $subschid, 'status' => 'active'])->first();

        if(is_null($divisions)) {
            // insert record into the division table
            $divisions = [
                ['div_name'=>"Creche", 'div_title'=>'CRECHE', 'div_code'=> 'CRE', "type" =>1, 'status'=>'active'],
                ['div_name'=>"Kindergarten", 'div_title'=>'KG', 'div_code'=> 'KG', "type" =>1, 'status'=>'active'],
                ['div_name'=>"Nursery", 'div_title'=>'NUR', 'div_code'=> 'NUR', "type" =>1, 'status'=>'active'],
                ['div_name'=>"Primary", 'div_title'=>'PRY', 'div_code'=> 'PRY', "type" =>1, 'status'=>'active'],
                ['div_name'=>"Junior Secondary", 'div_title'=>'JSS', 'div_code'=> 'JSS', "type" =>2, 'status'=>'active'],
                ['div_name'=>"Senior Secondary", 'div_title'=>'SSS', 'div_code'=> 'SSS', "type" =>3, 'status'=>'active'],
                ['div_name'=>"Junior Secondary", 'div_title'=>'JSS', 'div_code'=> 'JSS', "type" =>4, 'status'=>'active'],
                ['div_name'=>"Senior Secondary", 'div_title'=>'SSS', 'div_code'=> 'SSS', "type" =>4, 'status'=>'active'],
            ];

            if($subschidType == 1){
                $schDiv = array_filter($divisions,function($div){
                    return $div['type'] == 1;
                });
            }elseif($subschidType == 2){
                $schDiv =  array_filter($divisions,function($div){
                    return $div['type'] == 2;
                });
            }elseif($subschidType == 3){
                $schDiv =  array_filter($divisions,function($div){
                    return $div['type'] == 3;
                });
            }else {
                $schDiv =  array_filter($divisions,function($div){
                    return $div['type'] == 4;
                });
            }


            foreach ($schDiv as $value) {
                Division::create([
                    'div_name' => $value['div_name'],
                    'sub_school_id' => $subschid,
                    'div_title' => $value['div_title'],
                    'div_code' => $value['div_code'],
                    'status' => $value['status'],
                ]);

                // as soon as this loop creates a record in the division table, the division model emits an event to create program
            }
        } else {
            $divisions = Division::where('sub_school_id', $subschid)->get();
            $classes = Classes::join('divisions as div', 'classes.division_id', 'div.id')
                                ->where('div.sub_school_id', $subschid)
                                ->first();

            if(is_null($classes)) {
                $datas = [
                    ['prog_name' => 'Creche', 'prog_code' => 'CRE', 'status' => 'active', 'type' => "CRE"],
                    ['prog_name' => 'Kindergarten', 'prog_code' => 'KG', 'status' => 'active', 'type' => "KG"],
                    ['prog_name' => 'Nursery', 'prog_code' => 'NUR', 'status' => 'active', 'type' => "NUR"],
                    ['prog_name' => 'Primary', 'prog_code' => 'PRY', 'status' => 'active', 'type' => "PRY"],
                    ['prog_name' => 'Junior Secondary', 'prog_code' => 'JSS', 'status' => 'active', 'type' => "JSS"],
                    ['prog_name' => 'Senior Secondary Science', 'prog_code' => 'SSS_SCIENCE', 'status' => 'active', 'type' => "SSS"],
                    ['prog_name' => 'Senior Secondary Humanities', 'prog_code' => 'SSS_HUMANITIES', 'status' => 'active', 'type' => "SSS"],
                    ['prog_name' => 'Senior Secondary Business', 'prog_code' => 'SSS_BUSINESS', 'status' => 'active', 'type' => "SSS"],
                    ['prog_name' => 'Senior Secondary Technology', 'prog_code' => 'SSS_TECHNOLOGY', 'status' => 'active', 'type' => "SSS"]
                ];

                $classes = [
                    ['class_name' => 'CRECHE1', 'order' => 1, 'prog_code' => 'CRE', 'status' => 'active'],
                    ['class_name' => 'CRECHE2', 'order' => 2, 'prog_code' => 'CRE', 'status' => 'active'],
                    ['class_name' => 'KG1', 'order' => 3, 'prog_code' => 'KG', 'status' => 'active'],
                    ['class_name' => 'KG2', 'order' => 4, 'prog_code' => 'KG', 'status' => 'active'],
                    ['class_name' => 'NUR1', 'order' => 5, 'prog_code' => 'NUR', 'status' => 'active'],
                    ['class_name' => 'NUR2', 'order' => 6, 'prog_code' => 'NUR', 'status' => 'active'],
                    ['class_name' => 'PRY1', 'order' => 7, 'prog_code' => 'PRY', 'status' => 'active'],
                    ['class_name' => 'PRY2', 'order' => 8, 'prog_code' => 'PRY', 'status' => 'active'],
                    ['class_name' => 'PRY3', 'order' => 9, 'prog_code' => 'PRY', 'status' => 'active'],
                    ['class_name' => 'PRY4', 'order' => 10, 'prog_code' => 'PRY', 'status' => 'active'],
                    ['class_name' => 'PRY5', 'order' => 11, 'prog_code' => 'PRY', 'status' => 'active'],
                    ['class_name' => 'PRY6', 'order' => 12, 'prog_code' => 'PRY', 'status' => 'active'],
                    ['class_name' => 'JSS1', 'order' => 1, 'prog_code' => 'JSS', 'status' => 'active'],
                    ['class_name' => 'JSS2', 'order' => 2, 'prog_code' => 'JSS', 'status' => 'active'],
                    ['class_name' => 'JSS3', 'order' => 3, 'prog_code' => 'JSS', 'status' => 'active'],
                    ['class_name' => 'SSS1', 'order' => 4, 'prog_code' => 'SSS', 'status' => 'active'],
                    ['class_name' => 'SSS2', 'order' => 5, 'prog_code' => 'SSS', 'status' => 'active'],
                    ['class_name' => 'SSS3', 'order' => 6, 'prog_code' => 'SSS', 'status' => 'active'],
                ];

                foreach ($divisions as $key => $division) {
                    $divClass = [];
                    $divProg = [];

                    if ($division->div_code == 'CRE') {
                        $divProg = array_filter($datas, function ($data) {
                            return $data['type'] == 'CRE';
                        });
                        $divClass = array_filter($classes, function ($class) {
                            return $class['prog_code'] == 'CRE';
                        });
                    }

                    if ($division->div_code == 'KG') {
                        $divProg = array_filter($datas, function ($data) {
                            return $data['type'] == 'KG';
                        });
                        $divClass = array_filter($classes, function ($class) {
                            return $class['prog_code'] == 'KG';
                        });
                    }

                    if ($division->div_code == 'NUR') {
                        $divProg = array_filter($datas, function ($data) {
                            return $data['type'] == 'NUR';
                        });
                        $divClass = array_filter($classes, function ($class) {
                            return $class['prog_code'] == 'NUR';
                        });
                    }

                    if ($division->div_code == 'PRY') {
                        $divProg = array_filter($datas, function ($data) {
                            return $data['type'] == 'PRY';
                        });
                        $divClass = array_filter($classes, function ($class) {
                            return $class['prog_code'] == 'PRY';
                        });
                    }

                    if ($division->div_code == 'JSS') {
                        $divProg = array_filter($datas, function ($data) {
                            return $data['type'] == 'JSS';
                        });
                        $divClass = array_filter($classes, function ($class) {
                            return $class['prog_code'] == 'JSS';
                        });
                    }

                    if ($division->div_code == 'SSS') {
                        $divProg = array_filter($datas, function ($data) {
                            return $data['type'] == 'SSS';
                        });
                        $divClass = array_filter($classes, function ($class) {
                            return $class['prog_code'] == 'SSS';
                        });
                    }

                    // create class
                    foreach ($divClass as $value) {
                        Classes::firstOrCreate([
                            'class_name' => $value['class_name']
                        ],
                        [
                            'division_id' => $division->id,
                            'order' => $value['order'],
                            'status' => $value['status']
                        ]);
                    }

                    // create program
                    foreach ($divProg as $value) {
                        $progCreate = Programme::firstOrCreate([
                            'prog_name' => $value['prog_name'],
                            'prog_code' => $value['prog_code'],
                        ],
                        [
                            'division_id' => $division->id,
                            'status' => $value['status'],
                        ]);

                        $program_class = array_filter($divClass, function ($divisionClass) use ($progCreate) {
                            return substr($progCreate->prog_code, 0, 3) == $divisionClass['prog_code'];
                        });

                        $insert_prog_class = Classes::where('division_id', $progCreate->division_id)
                            ->whereIn('class_name', array_column($program_class, 'class_name'))->get();

                        $progCreate->classes()->attach($insert_prog_class);
                    }
                }
            }
        }
        
        if(is_null($curriculum)) {
            // Insert record into the curriculum table
            $curriculum =  Curriculum::create([
                'curname' => 'Curriculum 1',
                'sub_school_id' => $subschid,
                'status' => 'active',
            ]);
        }
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {

        $ses_term = $request->sessTermId;
        $check_term = SessionTerm::where('id',$ses_term)->first();
        $class = ClassDescription::where('id', $request->classDescId)->with('myClass')->first();
        $prog_id = $request->progId;
        $class_id = $class->myClass->class_id;

        $class_description_id = $request->classDescId;


        $marks = ResultMarksConfiguration::join('divisions as d', 'result_marks_configurations.division_id', '=', 'd.id')
        ->join('programmes as prog', 'prog.division_id', '=', 'd.id')
        ->where(['result_marks_configurations.session_term_id' => $ses_term, 'prog.id' => $prog_id])->first();
        $subject_group = SubjectGroup::select('*')->where('programme_id', $prog_id)->get();

        $notIn = DB::table('result_publishes')
                ->where(['programme_id' =>$prog_id, 'session_term_id'=>$ses_term,
                'class_id' => $class_id,
                'class_description_id' =>$class_description_id])
                ->select('user_id')
                ->get()->toArray();

        // dd(array_values($notIn));
        $students = StudentRegistration::join('class_descriptions as cd', 'student_registrations.class_description_id', 'cd.id')
                            ->where(['student_registrations.session_term_id' => $ses_term,
                                    'student_registrations.programme_id' => $prog_id, 'student_registrations.class_description_id' => $class_description_id])
                            ->select('student_registrations.*')
                            ->whereNotIn('user_id', array_values(array_column($notIn, "user_id")))
                            ->limit(20)->get();

        $student_scores = new ReportSheetController();

        $subject_id_group_array = [];

        if(count($subject_group) > 0){
            foreach($subject_group as $sub)
            {
                $subject_ids = json_decode($sub->subject_id, true);
                //$subject_group_array[$sub->name] = $subject_ids;
                foreach ($subject_ids as $key) {
                    array_push($subject_id_group_array, $key);
                }
            }
        }

        $result_array = [];


        foreach($students as $student => $value){

            $result_array = $student_scores->getAllTermResult($value->user_id, $check_term, $subject_id_group_array, $subject_group, $marks);

            $total_term_score = $student_scores->getAllTermSubjectTotal($result_array);

            $total_score = array_sum($total_term_score);
            $saveResult = ResultPublish::firstOrNew([
                'user_id' => $value->user_id,
                'session_term_id' => $check_term->id,
                'class_description_id' => $class_description_id,
                'class_id' => $class_id,
                'programme_id' => $prog_id,
            ]);
            $saveResult->cummulative = $total_score;
            $saveResult->subjects = json_encode($total_term_score);
            $saveResult->save();

        }
        return 'done';
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function countStudent(Request $request)
    {
        $ses_term = $request->sessTermId;
        $check_term = SessionTerm::where('id',$ses_term)->first();
        $class = ClassDescription::where('id', $request->classDescId)->first();
        $prog_id = $request->progId;
        $class_id = $class->class_id;
        $students = StudentRegistration::join('class_descriptions as cd', 'student_registrations.class_description_id', 'cd.id')
                                    ->where(['student_registrations.session_term_id' => $ses_term,
                                            'student_registrations.programme_id' => $prog_id, 'cd.id' => $request->classDescId])
                                    ->select('student_registrations.*')
                                    ->count();

        $publishedStudent = DB::table('result_publishes')
                            ->where(['programme_id' =>$prog_id, 'session_term_id'=>$ses_term,
                            'class_id' => $class_id,
                            'class_description_id' =>$request->classDescId])
                            ->count();

            $data =  [
                'class_population' => $students,
                'published' => $publishedStudent,
            ];
        return $data;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function republish(Request $request)
    {
        $ses_term = $request->sessTermId;
        $check_term = SessionTerm::where('id',$ses_term)->first();
        $class = ClassDescription::where('id', $request->classDescId)->first();
        $prog_id = $request->progId;
        $class_id = $class->class_id;

        $publishedStudent = DB::table('result_publishes')
                            ->where(['programme_id' =>$prog_id, 'session_term_id'=>$ses_term,
                            'class_id' => $class_id,
                            'class_description_id' =>$request->classDescId])
                            ->delete();


        return true;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\ResultPublish  $resultPublish
     * @return \Illuminate\Http\Response
     */
    public function show(ResultPublish $resultPublish)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\ResultPublish  $resultPublish
     * @return \Illuminate\Http\Response
     */
    public function edit(ResultPublish $resultPublish)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\ResultPublish  $resultPublish
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, ResultPublish $resultPublish)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\ResultPublish  $resultPublish
     * @return \Illuminate\Http\Response
     */
    public function destroy(ResultPublish $resultPublish)
    {
        //
    }
}
