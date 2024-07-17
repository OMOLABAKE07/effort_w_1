<?php

namespace App\Http\Controllers;

use App\Tenant\StudentRegistration;
use App\Tenant\Week;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Inertia\Inertia;

class LessonNoteController extends Controller
{
    private $subschid;

    public function __construct()
    {
        $this->subschid = Cookie::get('current_sub_school');
    }

    public function Index()
    {
        $user_id = Auth::user()->id;
        $active_session_term = getActiveTerm($this->subschid);
        $active_session_term_id = $active_session_term->id;
        $term_id = $active_session_term->term->id;

        $registrations = DB::table('student_registrations as stg')
            ->join('class_descriptions as cd', 'cd.id', 'stg.class_description_id')
            ->join('program_class as pcl', 'pcl.id', 'cd.program_class_id')
            ->join('programmes as prog', 'prog.id', 'pcl.program_id')
            ->join('classes as cl', 'cl.id', 'pcl.class_id')
            ->where(['stg.user_id' => $user_id, 'stg.session_term_id' => $active_session_term_id])
            ->first();


        return Inertia::render(
            'App/StudentLessonNote/Index',
            [
                'termId' => $term_id,
                'userId' => $user_id,
                'progCode' => $registrations->prog_code,
                'className' => $registrations->class_name,
            ]
        );
    }

    public function teacher_index()
    {
        return Inertia::render('App/LessonNote/Teacher/Index');
    }

    public function subjectAssessment($subject_id, $class_prog_id)
    {
        $user_id = Auth::user()->id;
        $active_session_term = getActiveTerm($this->subschid);
        $active_session_term_id = $active_session_term->id;
        $term_id = $active_session_term->term->id;


        return Inertia::render(
            'App/StudentLessonNote/SubjectAssessment',
            [
                'userName' => Auth::user()->lname,
                'termId' => $term_id,
                'userId' => $user_id,
                'subId' => $subject_id,
                'classProgId' => $class_prog_id
            ]
        );
        // }
    }

    public function Lesson_note_content($scheme_of_work_id)
    {

        $user_id = Auth::user()->id;
        // dd($scheme_of_work_id);


        $response = Http::withHeaders([
            "access-control-allow-credentials" => "false",
            "access-control-allow-headers" => "status,content-type,server,x-powered-by,access-control-allow-origin,date",
            "access-control-allow-methods" => "GET, HEAD, POST, PUT, DELETE, CONNECT, OPTIONS, TRACE, PATCH",
            "access-control-allow-origin" => "*",
            "accept" => 'application/json'
        ])

            ->post('https://ogsera.ogunstate.gov.ng/api/lms/lesson_note/lesson_content/' . $scheme_of_work_id . "/" . $user_id);

        $api_response = $response->json();

        // dd($api_response['lessonNote']);
        // return $api_response;


        return Inertia::render(
            'App/StudentLessonNote/LessonNoteContent',
            [
                "content" => $api_response['content'],
                "lessonNote" => $api_response['lessonNote'],
                "user_id" => $api_response['user_id'],
                "lesson" => $api_response['lesson'],
                "scheme_of_work_id" => $api_response['schemeOfWorkId'],
            ]
        );
    }

    public function student_assessment($schemeOfWorkId)
    {
        $user_id = Auth::user()->id;

        return Inertia::render(
            'App/StudentLessonNote/StudentQuiz', [
                "user_id" => $user_id,
                "schemeOfWorkId" => $schemeOfWorkId
            ]
        );
        // }
    }
    // function to render assessment
    public function assessment(Request $request)
    {
        $week_id = $request->get('weekId');
        $sess_term_id = $request->get('sessTermId');
        $class_prog_id= $request->get('class_prog_id');
        $subject_id = $request->get('subjectId');
        $topic_ref_id = $request->get('topic_reference_id');
        // dd( $topic_ref_id);
        return Inertia::render('App/StudentLessonNote/Teacher/ShowQuizReport', [
            "weekId" =>  $week_id,
            "subjectId" => $subject_id,
            "class_prog_id" =>  $class_prog_id,
            "sessTermId" => $sess_term_id,
            "topic_reference_id" => $topic_ref_id
        ]);
    }

}
