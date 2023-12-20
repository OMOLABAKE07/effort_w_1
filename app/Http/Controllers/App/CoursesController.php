<?php

namespace App\Http\Controllers\App;

use Inertia\Inertia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Tenant\CourseRegistration;
use App\Tenant\ProgrammeSubject;
use App\Tenant\StudentRegistration;

class CoursesController extends Controller
{
    public function index()
    {
        return Inertia::render('App/StudentsRegistration/Courses/Index');
    }

    //get registered courses
    public function getCourses(Request $request)
    {
        $ses_id = $request->sessTermId;
        $prog_id = $request->progId;
        $class_desc_id = $request->classDescId;

        $prog_subj = DB::table('programme_subject as ps')
            ->join('subjects as s', 's.id', 'ps.subject_id')
            ->where(['ps.programme_id' => $prog_id])
            ->select('s.id as subj_id', 's.subject_name', 's.subject_code', 'ps.id as prog_subj_id', 'ps.programme_id')
            ->get();

        $stud_reg = DB::table('student_registrations as sr')
            ->join('users as u', 'u.id', 'sr.user_id')
            ->where(['session_term_id' => $ses_id, 'programme_id' => $prog_id, 'class_description_id' => $class_desc_id])
            ->select('u.lname', 'u.mname', 'u.user_id as reg_id', 'u.fname', 'sr.user_id', 'sr.session_term_id', 'sr.id as reg_id')
            ->get();

        foreach ($stud_reg as $key => $reg) {
            $subjects = [];
            $course_reg = DB::table('course_registration as cr')
                ->where(['cr.user_id' => $reg->user_id, 'session_term_id' => $reg->session_term_id])
                ->pluck('subject_id')->toArray();
            // dd($course_reg);
            foreach ($prog_subj as $subkey => $subj) {
                if (in_array($subj->subj_id, $course_reg)) {
                    $subjects[] = (object) ['subj_id' => $subj->subj_id, 'status' => true];
                } else {
                    $subjects[] = (object) ['subj_id' => $subj->subj_id, 'status' => false];
                }
            }
            $stud_reg[$key]->subjects = $subjects;
        }

        return response()->json(['prog_subj' => $prog_subj, 'stud_reg' => $stud_reg]);
    }

    //save course
    public function saveCourse(Request $request)
    {
        $sessTermId = $request->sessTermId;
        $user_id = $request->user_id;
        $subj_id = $request->subj_id;
        $reg_id = $request->reg_id;

        $course = CourseRegistration::where(['user_id' => $user_id, 'subject_id' => $subj_id, 'session_term_id' => $sessTermId])->get();

        if (count($course)) {
            CourseRegistration::where(['user_id' => $user_id, 'subject_id' => $subj_id, 'session_term_id' => $sessTermId])->delete();

            return true;
        } else {
            CourseRegistration::create([
                'user_id' => $user_id,
                'subject_id' => $subj_id,
                'session_term_id' => $sessTermId,
                'student_reg_id' => $reg_id,
            ]);

            return true;
        }
        return false;
    }

    public function registerSubjectForStudent(Request $request)
    {
        //    get all the student in that class
        $allStudentInTheClass = StudentRegistration::where([
            'class_description_id' => $request->classDescId,
            'session_term_id' => $request->sessTermId, 'programme_id' => $request->progId
        ])->get();
        foreach ($allStudentInTheClass as $key => $value) {
            $courses =  CourseRegistration::where([
                'student_reg_id' => $value['id'],
                'session_term_id' => $request->sessTermId
            ])
                ->where('subject_id', $request->subject_id)->get();
            // prepare data for an insert

            if (count($courses) < 1) {
                CourseRegistration::create([
                    'user_id' => $value['user_id'],
                    'subject_id' => $request->subject_id,
                    'session_term_id' => $request->sessTermId,
                    'student_reg_id' => $value['id'],
                ]);
            }
        }

        return true;
    }

    public function deRegisterSubjectForStudent(Request $request)
    {

        //    get all the student in that class
        $allStudentInTheClass = StudentRegistration::where([
            'class_description_id' => $request->classDescId,
            'session_term_id' => $request->sessTermId, 'programme_id' => $request->progId
        ])->pluck('id')->toArray();


        $courses =  CourseRegistration::whereIn('student_reg_id', $allStudentInTheClass)
            ->where(['session_term_id' => $request->sessTermId])
            ->where('subject_id', $request->subject_id)->delete();

        return true;
    }

    public function registerAllSubject(Request $request)
    {

        //    get all the student in that class
        $allStudentInTheClass = StudentRegistration::where([
            'class_description_id' => $request->classDescId,
            'session_term_id' => $request->sessTermId, 'programme_id' => $request->progId
        ])->get();
        // get all the subject for that class
        $subjects = ProgrammeSubject::where('programme_id', $request->progId)->pluck('subject_id');

        foreach ($allStudentInTheClass as $key => $value) {
            $courses =  CourseRegistration::where([
                'student_reg_id' => $value['id'],
                'session_term_id' => $request->sessTermId
            ])
                ->whereIn('subject_id', $subjects)->get();

            // prepare data for an insert
            foreach ($subjects as $key => $val) {
                if (count($courses) < 1) {
                    CourseRegistration::create([
                        'user_id' => $value['user_id'],
                        'subject_id' => $val,
                        'session_term_id' => $request->sessTermId,
                        'student_reg_id' => $value['id'],
                    ]);
                }
            }
        }

        return true;
    }
    public function clearUnregisteredSubjects(Request $request)
    {
        $classDescId = $request->classDescId;
        $sessTermId = $request->sessTermId;
        $progId = $request->progId;


        DB::table('course_registration as cr')
            ->join('student_registrations as sr', 'cr.id', '=', 'cr.student_reg_id')
            ->leftJoin('results as res', 'res.course_reg_id', '=', 'cr.id')
            ->where(['cr.session_term_id' => $sessTermId, 'sr.class_description_id' => $classDescId, 'sr.programme_id' => $progId])
            ->whereNull('res.ca')
            ->delete();

        activity()
            ->log('cleared unregistered subjects');

        return true;
    }
}
