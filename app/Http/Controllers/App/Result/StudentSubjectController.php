<?php

namespace App\Http\Controllers\App\Result;

use App\Http\Controllers\Controller;
use App\Tenant\CourseRegistration;
// use App\Tenant\Result\Result as ResultResult;
use App\Tenant\StudentRegistration;
use App\Tenant\StudentSubject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use App\Tenant\Result\Result;

// use LDAP\Result;

class StudentSubjectController extends Controller
{
    //
    public function getStudentSubjects(Request $request) {

        $user_id = $request->get('user_id');
        $subschool_id = Cookie::get('current_sub_school');
        $ses_term_id = getActiveTerm($subschool_id)->id;

        $all_scores=[];

        $RegisteredSubjectsPerIteration=[];
        

        $classAverage = StudentRegistration::where(['user_id'=> $user_id, 'session_term_id'=>$ses_term_id ])->first();

                // dd($classAverage);


        // $classAverage->average_scores  = DB::table('results')->join('course_registration as cr', 'cr.id', 'results.course_reg_id')
        //                                         ->join('student_registrations as sr', 'cr.student_reg_id', 'sr.id')
        //                                         ->where('sr.programme_id', $classAverage->programme_id)
        //                                         ->select(DB::raw("SUM(overall_total) as overal_total, COUNT(sr.id) as total"))->first();

        // $classAverage->average_scores = round($classAverage->average_scores->overal_total / $classAverage->average_scores->total);

        // $Subjects = StudentRegistration::join('course_registration as cr', 'cr.student_reg_id', '=', 'student_registrations.id')
        //                               ->join('results as r','r.course_reg_id','=','cr.id')
        //                               ->join('subjects', 'subjects.id', 'cr.subject_id')
        //                               ->selectRaw('max(r.overall_total) as highest, min('.$total.') as lowest')
        //                               ->select('cr.subject_id')
        //                               ->where([ 'cr.user_id'=>$user_id, 'cr.session_term_id'=>$ses_term_id,
        //                                        'student_registrations.class_description_id' => $classAverage->class_description_id,
        //                                       'student_registrations.programme_id' =>  $classAverage->programme_id])
        //                               ->get();



        $studentSubjects = CourseRegistration::join('subjects', 'course_registration.subject_id', 'subjects.id')
                        ->join('student_registrations as sr', 'course_registration.student_reg_id', 'sr.id')
                        ->leftJoin('student_subjects as ss','ss.student_reg_id','course_registration.id')
                        ->select('course_registration.*', 'subjects.subject_name','ss.teachers_remarks', 'sr.class_description_id', 'sr.programme_id')
                        ->where(['course_registration.user_id'=> $request->user_id, 'course_registration.session_term_id' => $request->session_term_id])
                        ->get();

                    // dd($studentSubjects);

            // foreach($studentSubjects->toArray() as $studentSubject){
                // dd($studentSubject);
                // $studentSubject['sts'] = CourseRegistration::join('subjects', 'course_registration.subject_id', 'subjects.id')
                //                     ->join('student_registrations as sr', 'course_registration.student_reg_id', 'sr.id')
                //                     ->join('results as r','r.course_reg_id','=','course_registration.id')
                //                     ->leftJoin('student_subjects as ss','ss.student_reg_id','course_registration.id')
                //                     ->select('sr.*');

                // $studentSubject['sts'] = Result::join('course_registration as cr', 'results.course_reg_id' , 'cr.id')
                //                                 ->join('student_registrations as sr', 'cr.student_reg_id', 'sr.id') 
                //                                 ->select('cr.student_reg_id') 
                // $registeredStudents= StudentRegistration::select('student_registrations.user_id')              
                //                                 ->where([ 
                //                                 'session_term_id' =>$studentSubject['session_term_id'],
                //                                 'class_description_id' => $studentSubject['class_description_id'],
                //                                 'programme_id' =>  $studentSubject['programme_id']])
                //                                 ->count();
                                // dd($registeredStudents);


                //                 $fetching =StudentRegistration::join('course_registration as cr', 'cr.student_reg_id', '=', 'student_registrations.id')
                //                 ->join('results as r','r.course_reg_id','=','cr.id')
                //                 ->select('')
                //                 ->where(['student_registrations.session_term_id'=>$ses_term_id,
                //                         'cr.subject_id'=>$id, 'student_registrations.class_description_id' => $studentSubject->class_description_id,
                //                         'student_registrations.programme_id' =>  $studentSubject->programme_id])
                //                 ->get();

                    

                // }
                                
                                // $RegisteredSubjectsPerIteration[$studentSubject->overall_total]=round($sameStudentSubjects->overall_total);
            // array_push($all_scores, $RegisteredSubjectsPerIteration);



        return response()->json([

            'studentSubjects' => $studentSubjects,
        ], 200);

    }

    public function saveRemarks(Request $request){
            $bmiParameters = $request->validate([
                'teachersRemarks'=> 'required',
            ]);

            $createOrUpdateTeachersRemarks = StudentSubject::firstOrNew([
                'user_id' => $request->user_id,
                'session_term_id' => $request->session_term_id,
                'student_reg_id' => $request->course_reg_id,
            ]);

            $createOrUpdateTeachersRemarks->teachers_remarks =  $request->teachersRemarks;
            $createOrUpdateTeachersRemarks->save();

            return response()->json([
                'status' => 'success',
                'message' => 'Teachers Remarks Added Successfully'
            ], 200);
    }

    public function deleteRemarks($id){
        $deleteRemarks = StudentSubject::where('student_reg_id', $id);
        if($deleteRemarks){
            $deleteRemarks->delete();
            return response([
                'mssg' => 'Teachers deleted successfully'
            ], 201);
        }else{
            return response([
                'deleteRemarks' => 'Remarks Not Found'
            ], 404);
        }
    }

    // public function getclassAverage(request $request){
        // dd($request);
        // $user_id = $request->get('user_id');
        // $subschool_id = Cookie::get('current_sub_school');
        // $ses_term_id = getActiveTerm($subschool_id)->id;
        

        // $classAverage = StudentRegistration::where(['user_id'=> $user_id, 'session_term_id'=>$ses_term_id ])->first();

        // $classAverage->average_scores = StudentRegistration::join('course_registration as cr', 'cr.id')

        // $classAverage->average_scores = CourseRegistration::join('student_registrations as sr', 'course_registration.student_reg_id', 'sr.id')
        //                                                     ->join('results', 'course_registration.id', 'result.course_reg_id')
        //                                                     ->where(['programme_id'=> $programme_id])->get();

    //     $classAverage->average_scores  = DB::table('results')->join('course_registration as cr', 'cr.id', 'results.course_reg_id')
    //                                             ->join('student_registrations as sr', 'cr.student_reg_id', 'sr.id')
    //                                             ->where('sr.programme_id', $classAverage->programme_id)
    //                                             ->select(DB::raw("SUM(overall_total) as overal_total, COUNT(sr.id) as total"))->first();

    //     $classAverage->average_scores = round($classAverage->average_scores->overal_total / $classAverage->average_scores->total);


    //             return response()->json([
    //                 'classAverage' => $classAverage,
    //             ], 200);
    // }


    
}
