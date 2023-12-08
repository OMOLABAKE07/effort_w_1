<?php

namespace App\Http\Controllers\App\Result;

use App\Http\Controllers\App\Result\Upload\ResultUploadController;
use App\Http\Controllers\Controller;
use App\Tenant\ClassDescription;
use App\Tenant\CourseRegistration;
use App\Tenant\Programme;
use App\Tenant\Result\ResultGrade;
use App\Tenant\Result\ResultMarksConfiguration;
use App\Tenant\School;
use App\Tenant\StudentRegistration;
use App\Tenant\SubSchool;
use App\Tenant\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use NumberFormatter;

class CaBreakdownController extends Controller
{
    public function CaBreakdown($id = null, $sessterm = null)
    {
        if (is_null($id)) {
            $id = Auth::user()->id;
        }

        $subschid = Cookie::get('current_sub_school');
        $ses_term = getActiveTerm($subschid);
        $ses_term_id = $ses_term->id;

        if (!is_null($sessterm)) {
            $ses_term_id = $sessterm;
        }

        $schoolDetails = SubSchool::where('id', $subschid)->first();

        $student_class = StudentRegistration::where(['user_id' => $id, 'session_term_id' =>  $ses_term_id])->first();
        $class_desc = ClassDescription::with('myClass')->where('id', $student_class->class_description_id)->first();
        $grades = ResultGrade::where(['division_id' => $class_desc->myClass->division_id, 'session_term_id' => $ses_term_id])->get();

        $user = DB::table('users as u')
            ->join('student_registrations as sr', 'sr.user_id', '=', 'u.id')
            ->join('class_descriptions as cd', 'cd.id', '=', 'sr.class_description_id')
            // ->join('classes as c', 'c.id', '=', 'cd.class_id')
            ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
            ->join('classes as c', 'c.id', '=', 'pc.class_id')
            ->select('u.user_id', 'u.fname', 'u.lname', 'u.mname', 'u.phone', 'u.image', 'u.id as u_id', 'c.class_name', 'cd.arm_name', 'sr.programme_id')
            ->where(['u.id' => $id, 'sr.session_term_id' => $ses_term_id])
            ->first();
        $prog = Programme::where('id', $user->programme_id)->first();
        $result_marks_config = ResultMarksConfiguration::where('session_term_id', $ses_term_id)
            ->where('division_id', $prog->division_id)->first();
        return Inertia::render('App/Result/Template/Index', [
            'user' => $user, 'grades' => $grades, 'schoolDetails' => $schoolDetails,
            'resultConfig' => $result_marks_config, 'sessTermId' => $ses_term_id
        ]);
    }


    // this funcrtion gets all the courses registered for a student
    public function regCourses(Request $request, $id = null, $caTyp = null)
    {

        if (is_null($id)) {
            $id = Auth::user()->id;
        }
        $subschid = Cookie::get('current_sub_school');
        $ses_term = getActiveTerm($subschid);
        $resultUpload = new ResultUploadController;

        $studentReg = StudentRegistration::where(['user_id' => $id, 'session_term_id' => $ses_term->id])->first();
        $marksConfigStructure = DB::table('result_marks_configurations as rm')
            ->join('divisions as d', 'rm.division_id', '=', 'd.id')
            ->join('programmes as prog', 'prog.division_id', '=', 'd.id')
            ->where(['session_term_id' => $ses_term->id, 'prog.id' => $studentReg->programme_id])->first();
        $default_ca_content = json_decode($marksConfigStructure->ca_content, true);

        $courses = CourseRegistration::join('subjects as s', 's.id', '=', 'course_registration.subject_id')
            ->leftjoin('results as r', 'r.course_reg_id', '=', 'course_registration.id')
            ->select('r.*', 'course_registration.id as id', 's.*')
            ->where(['course_registration.user_id' => $id, 'course_registration.session_term_id' => $ses_term->id])
            ->get();

        //loop each record to serialize ca
        // this is just to make the ca come out in an array format for easy manipulation
        foreach ($courses as $rep) {
            $rep->ca = json_decode(json_decode($rep->ca, true), true);
        }

        $count = 0; //this variable will be used to count the number of courses a student offers out of all registered courses
        $allTotal = 0; //sum of all total score of the student
        $avg = 0; //this variable will be used to calculate the average score of the student. all total score divided by $count

        // loop through the number of registered courses of the student
        foreach ($courses as $key => $value) {
            $total = 0;
            if (!$value['ca']) {
                $value['ca'] = $default_ca_content[$caTyp];
            } else {
                $ca = $value['ca'][$caTyp];
                $status = false;
                foreach ($ca['entities'] as  $ent) {
                    if (isset($ent['score'])) {
                        $total += $ent['score'];
                        $status = true;
                    }
                }

                if ($status) {
                    $count++;
                }

                $ca['total'] = $total;
                $ca['percent'] = ($total / $ca['max_score']) * 100;
                $ca['grade'] = $resultUpload->getGrade($ca['percent']);
                $allTotal += $ca['total'];
                $value['ca'] = $ca;
            }
        };

        $avg = ($count > 0) ? round($allTotal / $count, 2) : 0;

        return ['courses' => $courses, 'average' => $avg, 'total' => round($allTotal, 2), 'ca_content' => $default_ca_content[$caTyp]];
    }




    // this is another function
    public function getHighestScore($type, $id, $user_id = null)
    {
        $subschid = Cookie::get('current_sub_school');
        $ses_term = getActiveTerm($subschid);


        // Get the totalscore of all the student that takes that course for that active session term
        $registeredStudentForACourse = CourseRegistration::join('results as r', 'r.course_reg_id', '=', 'course_registration.id')
            ->select('r.*', 'course_registration.id as id')
            ->where(['course_registration.session_term_id' => $ses_term->id, 'course_registration.subject_id' => $id])
            ->get();
        foreach ($registeredStudentForACourse as $rep) {
            $rep->ca = json_decode($rep->ca, true);
        }
        $allca = 0;
        $array = [];
        // dd($registeredStudentForACourse);
        foreach ($registeredStudentForACourse as $key => $value) {

            $ca = json_decode($value->ca, true);
            // return $ca;
            foreach ($ca as $key => $val) {
                $allca += $this->calculateAllCa($val);
            }
            $allca += $value->exam_score;
            $array[$value->user_id] =  $allca;
            $allca = 0;
        }

        if ($type == 'highest') {
            return max($array);
        }
        if ($type == 'lowest') {
            return min($array);
        }
        if ($type == 'position') {
            $numberFormatter = new NumberFormatter('en_US', NumberFormatter::ORDINAL);
            arsort($array);

            return $numberFormatter->format(array_search($user_id, array_keys($array)) + 1);
        }
    }

    public function calculateAllCa($entities)
    {

        $calculated = 0;
        if (isset($entities['entities'])) {
            foreach ($entities['entities'] as $key => $value) {
                if (isset($value['score']) && is_numeric($value['score'])) {
                    $calculated += $value['score'];
                }
            }
            return $calculated;
        }
        return 0;
    }
}
