<?php

namespace App\Http\Controllers\App\Result;

use App\Http\Controllers\Controller;
use App\Tenant\CourseRegistration;
use App\Tenant\Result\Result;
use App\Tenant\Result\ResultEdit;
use App\Tenant\StudentRegistration;
use App\Tenant\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class EditResultController extends Controller
{
    //view result edit tiles
    public function Tiles()
    {
        return Inertia::render('App/Result/EditResult/Index');
    }

    //view edit result page
    public function ViewEditResult()
    {
        return Inertia::render('App/Result/EditResult/EditResult');
    }

    //view vet result page
    public function viewVetResult()
    {
        return Inertia::render('App/Result/EditResult/EditedResultConsideration');
    }

    //view already treated result page
    public function viewTreated()
    {
        return Inertia::render('App/Result/EditResult/ViewTreated');
    }

    public function editResult(Request $request)
    {
        $result = Result::where('id',$request->result['id'])->first();

        $student_id = $result['user_id'];
        $session_term_id = $result['session_term_id'];
        $course_reg_id = $result['course_reg_id'];
        // dd($result);
        $old_ca = json_decode($result->ca, true);
        // dd($request->result);
        if ($request->category == 'ca') {
            $replace = array_replace($old_ca[$request->caType]['entities'] , $request->caBreakDown);
            $old_ca[$request->caType]['entities'] = $replace;

            $edit_result = ResultEdit::firstOrNew([
                'result_id' => $request->result['id'],
                'student_id' => $student_id,
                'course_reg_id' => $course_reg_id,
                'session_term_id' => $session_term_id,
                'user_id' => Auth::user()->id,
                'old_ca' => $result->ca,
                'old_exam_score' => $result->exam_score,
            ]);

            $edit_result->new_exam_score = $request->result['exam_score'];
            $edit_result->status = 'pending';
            $edit_result->new_ca = json_encode($old_ca);
            $edit_result->save();
        }else{
            $edit_result = ResultEdit::firstOrNew([
                'result_id' => $request->result['id'],
                'student_id' => $student_id,
                'course_reg_id' => $course_reg_id,
                'session_term_id' => $session_term_id,
                'user_id' => Auth::user()->id,
                'old_ca' => $result->ca,
                'old_exam_score' => $result->exam_score,
            ]);

            $edit_result->new_exam_score = $request->result['exam_score'];
            $edit_result->status = 'pending';
            if ($edit_result->new_ca == null) {
                $edit_result->new_ca = $result->ca;
            }
            $edit_result->save();

        }
        activity()
                ->log('Edited '.$request->result['fname'].' '.$request->result['fname'].' '. 'result');


    }

    public function edit_uploaded_scores(Request $request)
    {
        $ca_breakdown = new CaBreakdownController();
        $result = Result::where('id',$request->result['id'])->first();

        $old_ca = json_decode($result->ca, true);
        if ($request->category == 'ca') {
            $replace = array_replace($old_ca[$request->caType]['entities'] , $request->caBreakDown);
            $old_ca[$request->caType]['entities'] = $replace;
            $allCa = 0;
            foreach ($old_ca as $key => $val) {
                $allCa += $ca_breakdown->calculateAllCa($val);
            }
            $result->ca = json_encode($old_ca);
            $result->ca_total = $allCa;
            $result->overall_total = $allCa + $result->exam_score;
            $result->save();
        }else{
            $result->exam_score = $request->result['exam_score'];
            $result->overall_total = $result->ca_total + $request->result['exam_score'];
            $result->save();
        }
        activity()
                ->log('Edited '.$request->category.' scores for' .$request->result['lname'].' '.$request->result['fname'].' '. 'result');
    }


    public function getResults(Request $request)
    {
        $results = DB::table('result_edits as rs')
                    ->join('users as us','us.id','=','rs.user_id')
                    ->join('users as st','st.id','=','rs.student_id')
                    ->join('course_registration as cr','cr.id','=','rs.course_reg_id')
                    ->join('student_registrations as sr','sr.id','=','cr.student_reg_id')
                    ->join('staff_subject as stf_subj', function ($join){
                        $join->on('stf_subj.subject_id', 'cr.subject_id');
                        $join->on('stf_subj.class_description_id', 'sr.class_description_id');
                    })
                    ->select('rs.*','st.user_id as st_user_id','st.fname as st_fname','st.lname as st_lname','st.mname as st_mname','st.image as st_image',
                    'st.id as st_id', 'stf_subj.id as allocation_id','us.user_id as us_user_id','us.fname','us.lname','us.mname','us.image','us.id as us_id')
                    ->where(['rs.session_term_id' => $request->input('filters.sessionTermID'),
                                'cr.subject_id' => $request->input('filters.selectedSubj'),
                                'sr.class_description_id' => $request->input('filters.classDescId'),
                                'rs.status'=>'pending'
                                ])
                    ->whereNotNull('rs.new_ca')
                    ->get();
            // foreach($results as $rep){
            //     $rep->ca = json_decode($rep->ca,true);

            //     }
        return $results;

        // $result = DB::table('result_edits as re')
        //             ->join('results as rs','rs.id','=','re.result_id')
        //             ->join('users as u','u.id','=','rs.user_id')
        //             ->join('course_registration as cr','cr.id','=','rs.course_reg_id')
        //             ->join('student_registrations as sr','sr.id','=','cr.student_reg_id')
        //             ->select('rs.*','u.user_id','u.fname','u.lname','u.mname','u.phone','u.image','u.id as u_id')
        //             ->where(['rs.session_term_id' => $request->input('filters.sessionTermID'),
        //                         'cr.subject_id' => $request->input('filters.selectedSubj'),
        //                         'sr.class_description_id' => $request->input('filters.classDescId'),
        //                         're.status'=>'pending'
        //                         ])
        //             ->select('rs.*','re.*','u.user_id','u.fname','u.lname','u.mname','u.phone','u.image','u.id as u_id','re.user_id as edited_by')
        //             ->get();

        //     foreach($result as $rep){
        //         $rep->ca = json_decode($rep->ca,true);

        //         }

        // return $result;
    }

    //func to consider edited results
    public function considerResults(Request $request)
    {
        $result = Result::where('id', $request->input('results.result_id'))->first();
        $editedResult = ResultEdit::where('id', $request->input('results.id'))->first();

        // dd($request->all());
        // dd($editedResult);
        if ($request->input('results.type') == 'edit') {
            if ($request->input('status') == 'approved') {
                if ($request->input('results.new_ca') != null && $request->input('results.new_exam_score') != null) {
                    $result->update([
                        'ca' => $request->input('results.new_ca'),
                        'exam_score' => $request->input('results.new_exam_score'),
                    ]);

                }elseif ($request->input('results.new_ca') == null) {
                    $result->update([
                        'exam_score' => $request->input('results.new_exam_score'),
                    ]);
                }elseif ($request->input('results.new_exam_score') == null) {
                    $result->update([
                        'ca' => $request->input('results.new_ca'),
                    ]);
                }
                $editedResult->update([
                    'status' => $request->input('status'),
                ]);

                activity()
                ->log('Approved an edited result for '. ' '.$request->input('results.fname'). ' '.$request->input('results.lname') );


            }else{
                $editedResult->update([
                    'status' => $request->input('status'),
                ]);
            }

        }else {
            if ($request->input('status') == 'approved') {
                $addResult = Result::create([
                    'user_id' => $request->input('results.student_id'),
                    'session_term_id' => $request->input('results.session_term_id'),
                    'course_reg_id' => $request->input('results.course_reg_id'),
                    'ca' => $request->input('results.new_ca'),
                    'exam_score' => $request->input('results.new_exam_score'),
                    'status' => 'approved',
                ]);

                $editedResult->update([
                    'status' => $request->input('status'),
                ]);

                activity()
                ->log('Approved an edited result for '. ' '.$request->input('results.fname'). ' '.$request->input('results.lname') );

            }else {
                $editedResult->update([
                    'status' => $request->input('status'),
                ]);
            }

        }

        return true;
    }

    // function to get subject the teacher is taking
    public function GetSubjects(Request $request)
    {
        // dd($request->sesterm_id);
        $subschid = Cookie::get('current_sub_school');
        $user = Auth::user();

        // $user->hasRole('admin') || in_array($user->is_admin, ['1', '2'])
        if ($user->hasPermissionTo('result.view.admin.features')){
            $subjects = DB::table('staff_subject as ss')
                        ->join('class_descriptions as cd', 'cd.id', '=', 'ss.class_description_id')
                        ->join('subjects as s', 's.id', '=', 'ss.subject_id')
                        // ->join('classes as c', 'c.id', '=', 'cd.class_id')
                        ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                        ->join('classes as c', 'c.id', '=', 'pc.class_id')
                        ->join('divisions as d', 'c.division_id', '=', 'd.id')
                        ->select('s.id as subject_id','s.subject_name', 's.subject_code')
                        ->where(['d.sub_school_id'=> $subschid, 'ss.session_term_id'=> $request->sesterm_id])
                        ->groupBy('s.id','s.subject_name', 's.subject_code')->get();
        }else if (($user->is_admin == null) && $user->hasRole('subject_teacher')){
            $teacher_id = Auth::user()->id;
            $subjects = DB::table('staff_subject as ss')
                        ->join('class_descriptions as cd', 'cd.id', '=', 'ss.class_description_id')
                        ->join('subjects as s', 's.id', '=', 'ss.subject_id')
                        // ->join('classes as c', 'c.id', '=', 'cd.class_id')
                        ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                        ->join('classes as c', 'c.id', '=', 'pc.class_id')
                        ->join('divisions as d', 'c.division_id', '=', 'd.id')
                        ->select('s.id as subject_id','s.subject_name', 's.subject_code')
                        ->where(['ss.user_id' => $teacher_id, 'd.sub_school_id' => $subschid,
                                'ss.session_term_id'=> $request->sesterm_id])
                        ->groupBy('s.id','s.subject_name', 's.subject_code')->get();
        }
        return $subjects;
    }

    // function to search user.......Returns 5 users at a time
    public function search_user(Request $request)
    {
        // dd($request->input('filters.subject_id'));
        // $user =[];

        if (!is_null($request->input('filters.query'))) {
            $searchData = $request->input('filters.query');


        // $crs = CourseRegistration::where(['subject_id'=> $request->input('filters.subject_id'),
        //                         'session_term_id'=> $request->input('filters.sessionTermID'),
        //                         ])
        //                         ->get();


        $crs = DB::table('course_registration as cr')
                    ->join('users as u', 'u.id','cr.user_id')
                    ->where(['cr.subject_id'=> $request->input('filters.subject_id'),
                    'cr.session_term_id'=> $request->input('filters.sessionTermID'),
                    ]);
        // return ($crs);


        if ($searchData) {
            $crs->where(function ($query) use ($searchData) {
                $query->where('mname', 'like', "%$searchData%")
                ->orWhere('lname', 'like', "%$searchData%")
                ->orWhere('fname', 'like', "%$searchData%")
                    ;
            });






            // ->where('mname', 'like', "%$searchData%")
            // ->Where('lname', 'like', "%$searchData%")
            // // ->Where('fname', 'like', "%$searchData%")
            // ->where(['cr.subject_id'=> $request->input('filters.subject_id'),
            //         'cr.session_term_id'=> $request->input('filters.sessionTermID'),
            //         ])
            // ->orderBy('lname', 'asc')
            // ->limit(5);
            // // ;
        }
        return ($crs->orderBy('lname', 'asc')
        ->limit(5)->get());

        //             foreach ($crs as $key => $cr) {
        //                 // dd($cr->user_id)
        //                 $user = DB::table('students')
        //                         ->join('users', 'students.user_id', 'users.id')
        //                         ->where('users.id',$cr->user_id)
        //                         ->where('users.mname', 'like', "%$searchData%")
        //                         ->orWhere('users.lname', 'like', "%$searchData%")
        //                         ->orWhere('users.fname', 'like', "%$searchData%")
        //                         ->orderBy('lname', 'asc')
        //                         ->limit(5)
        //                         ->get();

        //                 // $us->cr_id = $cr->id;
        //             }
        // return $user;

        }

    }

    //func to get result
    public function getStudentResult(Request $request)
    {

        $courseRegID = CourseRegistration::where(['user_id'=> $request->input('filter.studentID'),
                                                'subject_id'=> $request->input('filter.subject_id'),
                                                'session_term_id'=> $request->input('filter.sessionTermID')])
                                                ->first();
        // dd($courseRegID);
        if ($courseRegID) {
            $result = DB::table('results as rs')
                                ->join('users as u','u.id','=','rs.user_id')
                                ->select('rs.*','u.user_id','u.fname','u.lname','u.mname','u.phone','u.image','u.id as u_id')

                                ->where(['rs.user_id'=> $request->input('filter.studentID'),
                                'rs.course_reg_id'=> $courseRegID->id,
                                'rs.session_term_id'=> $request->input('filter.sessionTermID')])
                                ->get();
                foreach($result as $rep){
                    $rep->ca = json_decode($rep->ca,true);

                    }
        }else{
            $result = [];
        }

        return $result;

    }

    public function getCAType(Request $request)
    {
        $class_description = StudentRegistration::where(['session_term_id'=> $request->input('filter.sessionTermID'),
                                                         'user_id'=> $request->input('filter.studentID') ])
                                                    ->first()->class_description_id;

        $result_marks_config = DB::table('class_descriptions as cd')
                                    ->join('classes as c', 'c.id','=','cd.class_id')
                                    ->join('divisions as d', 'c.division_id','=','d.id')
                                    ->join('result_marks_configurations as rmc', 'rmc.division_id','=','d.id')
                                    ->where(['cd.id'=>$class_description, 'rmc.session_term_id'=>$request->input('filter.sessionTermID')])
                                    ->get();

        return $result_marks_config;
    }
//fun to create a new result edit
    public function createResult(Request $request)
    {
        $teacher_id = Auth::user()->id;
        $student_id = $request->input('filter.studentID');
        $ses_term_id = $request->input('filter.sessionTermID');
        $courseRegID = CourseRegistration::where(['user_id'=> $request->input('filter.studentID'),
                                                'subject_id'=> $request->input('filter.subject_id'),
                                                'session_term_id'=> $request->input('filter.sessionTermID')])
                                                ->first()->id;
        // $result = Result::where('id',$request->result['id'])->first();

        $old_ca = $request->input('result');

        if ($request->input('filtered.category') == 'ca') {
            $replace = array_replace($old_ca[$request->caType]['entities'] , $request->caBreakDown);

            $old_ca[$request->caType]['entities'] = $replace;
            // dd($old_ca);

                $edit_result = ResultEdit::firstOrNew([
                    // 'result_id' => $request->result['id'],
                    'user_id' => Auth::user()->id,
                    'student_id'=> $student_id,
                    'session_term_id' => $ses_term_id,
                    'course_reg_id' => $courseRegID,
                    // 'new_ca' => json_encode($old_ca),
                    // 'new_exam_score' => $result->exam_score,
                ]);
                if ($edit_result->new_ca == null) {
                    $edit_result->new_ca = json_encode($old_ca);
                }else{
                    $old_ca = json_decode($edit_result->new_ca, true);

                    // dd($old_ca);
                    $replace = array_replace($old_ca[$request->caType]['entities'] , $request->caBreakDown);
                    $old_ca[$request->caType]['entities'] = $replace;
                    $edit_result->new_ca = json_encode($old_ca);

                }

                // $edit_result->new_exam_score = $request->input('filtered.exam_score');
                $edit_result->status = 'pending';
                $edit_result->type = 'new';
                // $edit_result->new_ca = json_encode($old_ca);
                $edit_result->save();
            }else{
            $edit_result = ResultEdit::firstOrNew([
                // 'result_id' => $request->result['id'],
                'user_id' => Auth::user()->id,
                'student_id'=> $student_id,
                'session_term_id' => $ses_term_id,
                'course_reg_id' => $courseRegID,
            ]);

            $edit_result->new_exam_score = $request->input('filtered.exam_score');
            $edit_result->status = 'pending';
            $edit_result->type = 'new';
            // if ($edit_result->new_ca == null) {
            //     $edit_result->new_ca = $result->ca;
            // }
            $edit_result->save();

        }

    }

//get treated results
    public function getTreatedResults(Request $request)
    {
        $results = DB::table('result_edits as rs')
                    ->join('users as us','us.id','=','rs.user_id')
                    ->join('users as st','st.id','=','rs.student_id')
                    ->join('course_registration as cr','cr.id','=','rs.course_reg_id')
                    ->join('student_registrations as sr','sr.id','=','cr.student_reg_id')
                    ->join('staff_subject as stf_subj', function ($join){
                        $join->on('stf_subj.subject_id', 'cr.subject_id');
                        $join->on('stf_subj.class_description_id', 'sr.class_description_id');
                    })
                    ->select('rs.*','st.user_id as st_user_id','st.fname as st_fname','st.lname as st_lname','st.mname as st_mname','st.image as st_image',
                    'st.id as st_id', 'stf_subj.id as allocation_id','us.user_id as us_user_id','us.fname','us.lname','us.mname','us.image','us.id as us_id')
                    ->where(['rs.session_term_id' => $request->input('filters.sessionTermID'),
                                'cr.subject_id' => $request->input('filters.selectedSubj'),
                                'sr.class_description_id' => $request->input('filters.classDescId'),
                                ['rs.status','!=' ,'pending']
                                ])
                    ->whereNotNull('rs.new_ca')
                    ->get();
            // foreach($results as $rep){
            //     $rep->ca = json_decode($rep->ca,true);

            //     }
        return $results;
    }

    //get edit stats
    Public function Stats(Request $request){
        // dd($request->input('result.sessionTermID'));

        $stats = ResultEdit::where(['session_term_id' => $request->input('result.session_term_id'), 'course_reg_id'=> $request->input('result.course_reg_id'),
                                    'student_id'=> $request->input('result.student_id') ])->count();

        return $stats;
    }
}
