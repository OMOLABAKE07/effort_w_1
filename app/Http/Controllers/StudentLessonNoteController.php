<?php

namespace App\Http\Controllers;

use App\AppLessonNoteSchemeOfWork;
use App\Tenant\Quiz\Quiz;
use App\Tenant\Week;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class StudentLessonNoteController extends Controller
{

    private $subschid;

    public function __construct()
    {
        $this->subschid = Cookie::get('current_sub_school');
    }


    public function fetchWeek()
    {
        // dd(123);
        $data = Week::all();
        // dd($weeks);
        return $data;
    }

<<<<<<< HEAD
    public function LessonNote(Request $request)
    {
        // $weekId = $request->input('weekId');
        // dd($weekId);
        try {


            $user_id = Auth::user()->id;
            $sess_term = getActiveTerm($this->subschid);
            $active_session_term = $sess_term->id;
            // dd($active_session_term);
            // $active_session_term = getActiveSessionTerm();
            $term_id = $active_session_term;

            $registrations = DB::table('student_registrations as stg')
                ->join('class_descriptions as cd', 'cd.id', 'stg.class_description_id')
                ->where(['stg.user_id' => $user_id, 'stg.session_term_id' => $active_session_term])
                ->first();

            if ($registrations) {
                $scheme_of_work = AppLessonNoteSchemeOfWork::leftJoin('app_lesson_notes as ln', 'ln.scheme_of_work_id', 'app_lesson_note_scheme_of_works.id')
                    ->join('app_class_programmes as cp', 'cp.id', 'app_lesson_note_scheme_of_works.class_programme_id')
                    ->join('app_class_descriptions as cd', 'cp.id', 'cd.class_programme_id')
                    ->join('app_classes as cs', 'cs.id', 'cp.classes_id')
                    ->leftJoin('reading_lesson_note_modes as rn', function ($q) use ($user_id) {
                        $q->on('rn.scheme_of_work_id', 'app_lesson_note_scheme_of_works.id')
                            ->where('rn.user_id', $user_id);
                    })
                    ->leftJoin('app_quizzes as qz', function ($q) use ($user_id) {
                        $q->on('qz.scheme_of_work_id', 'app_lesson_note_scheme_of_works.id')
                            ->join('app_quiz_total_scores as qt', 'qt.quiz_id', 'qz.id')
                            ->where('qt.user_id', $user_id)
                            ->where('qz.status', 'active');
                    })
                    ->leftJoin('app_quizzes as qzs', function ($q) {
                        $q->on('qzs.scheme_of_work_id', 'app_lesson_note_scheme_of_works.id')
                            ->where('qzs.status', 'active');
                    })
                    ->leftJoin('subjects as subj', 'subj.id', 'app_lesson_note_scheme_of_works.subject_id')
                    ->select(
                        'app_lesson_note_scheme_of_works.topic',
                        'app_lesson_note_scheme_of_works.subtopic',
                        'app_lesson_note_scheme_of_works.id as scheme_of_work_id',
                        'subj.subject_name',
                        'subj.id',
                        'ln.content',

                        DB::raw('count(rn.scheme_of_work_id) as note_read_count'),
                        DB::raw('count(DISTINCT app_lesson_note_scheme_of_works.topic_reference_id) as total_topics'),
                        DB::raw('count(app_lesson_note_scheme_of_works.subtopic) as total_subtopic'),
                        DB::raw('count(DISTINCT qzs.id) as total_assessment'),
                        DB::raw('count(DISTINCT qz.id) as taken_assessment'),
                        DB::raw('count(DISTINCT CASE WHEN ln.content IS NOT NULL THEN ln.id ELSE NULL END) as content_count'),
                        DB::raw('count(CASE WHEN ln.content IS NOT NULL THEN 1 END) as content_count'),
                    )
                    ->where([
                        'cs.id' => $registrations->class_id,
                        'app_lesson_note_scheme_of_works.term_id' => $term_id
                    ])
                    ->groupBy('subj.id')
                    ->orderByRaw('ISNULL(ln.content), subj.subject_name ASC')
                    ->get();

                // dd($scheme_of_work);
                return $scheme_of_work;
            }
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    public function fetchSubjectTopic(Request $request)
    {


        $response = Http::withHeaders([
            "access-control-allow-credentials" => "false",
            "access-control-allow-headers" => "status,content-type,server,x-powered-by,access-control-allow-origin,date",
            "access-control-allow-methods" => "GET, HEAD, POST, PUT, DELETE, CONNECT, OPTIONS, TRACE, PATCH",
            "access-control-allow-origin" => "*",
            "accept" => 'application/json'
        ])

            ->post('https://ogsera.ogunstate.gov.ng/api/lms/lesson_note/subject_assessment_lesson/' . $request->subId . "/" . $request->classProgId, [

                'termId' => $request->termId,
                'userId' => $request->userId,
                'classProgId' => $request->classProgId,
                'userName' => $request->userName,
                'subId' => $request->subId,
            ]);

        $api_response = $response->json();

        return $api_response;
    }

    public function fetch_SubjectTopic(Request $request)
    {
        $url = 'https://ogsera.ogunstate.gov.ng/api/lms/lesson_note/subject_assessment_lesson';

        $response = Http::withHeaders([
            "access-control-allow-credentials" => "false",
            "access-control-allow-headers" => "status,content-type,server,x-powered-by,access-control-allow-origin,date",
            "access-control-allow-methods" => "GET, HEAD, POST, PUT, DELETE, CONNECT, OPTIONS, TRACE, PATCH",
            "access-control-allow-origin" => "*",
            "accept" => 'application/json'
        ])
            ->get($url, [
                'termId' => $request->termId,
                'userId' => $request->userId,
                'classProgId' => $request->classProgId,
                'userName' => $request->userName,
                'subId' => $request->subId,
            ]);

        $api_response = $response->json();

        return $api_response;
    }
=======
>>>>>>> develop
}
