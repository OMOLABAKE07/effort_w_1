<?php

namespace App\Http\Controllers;

use App\Tenant\Classes;
use App\Tenant\Programme;
use App\Tenant\Term;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;

class TeacherLessonNoteController extends Controller
{
    public function teacher_index()
    {
        return Inertia::render('App/StudentLessonNote/Teacher/Index');
    }


    public function getTerm()
    {
        //
        $term = Term::all();

        return response()->json(['terms' => $term]);
    }

    ///select program in a subschool
    public function getProgram(Request $request, $id)
    {

        $program = Programme::whereHas('division', function (Builder $query) use ($id) {
            $query->where('sub_school_id', $id);
        });

        if (!is_null($request->input('data.division'))) {
            $searchData = $request->input('data.division');
            $program->where('division_id', $searchData);
        }

        return $program->with(['division', 'classes'])->get();
    }

    public function getClassesWithProg($id)
    {
        $subschool_id = Cookie::get('current_sub_school');

        if (is_null($subschool_id)) {

            $subschool_id = session('current_sub_school');
        }

        $classes = Classes::whereHas('programmes', function (Builder $query) use ($id) {
            $query->where('program_id', $id);
        })->whereHas('division', function (Builder $query) use ($subschool_id) {
            $query->where('sub_school_id', $subschool_id);
        })->with('programmes')->get();

        return $classes;
    }

    public function getApiProgWithClasses(Request $request)
    {
        // Retrieve the parameters from the request body
        $prog_code = $request->input('prog_code');
        $class_name = $request->input('class_name');
        $userId = Auth::user()->id;

        try {
            $response = Http::withHeaders([
                "access-control-allow-credentials" => "false",
                "access-control-allow-headers" => "status,content-type,server,x-powered-by,access-control-allow-origin,date",
                "access-control-allow-methods" => "GET, HEAD, POST, PUT, DELETE, CONNECT, OPTIONS, TRACE, PATCH",
                "access-control-allow-origin" => "*",
                "accept" => 'application/json'
            ])->get('https://ogsera.ogunstate.gov.ng/api/lms/teacher_lesson_note/get_programme_subject_api/', [
                'className' => $class_name,
                'progCode' => $prog_code,
                'userId' => $userId,
            ]);

            if ($response->successful()) {
                return $response->json();
            } else {
                // Log the error and return an appropriate response
                Log::error('API request failed', ['response' => $response]);
                return response()->json(['error' => 'API request failed'], $response->status());
            }
        } catch (\Exception $e) {
            // Log the exception and return an appropriate response
            Log::error('Exception during API request', ['exception' => $e->getMessage()]);
            return response()->json(['error' => 'Exception during API request'], 500);
        }
    }

    // https://ogsera.ogunstate.gov.ng/api/lms/teacher_lesson_note/get_topic_api

    public function getTopic(Request $request)
    {
        // Retrieve the parameters from the request body
        $weekId = $request->input('weekId');
        $sessTermId = $request->input('sessTermId');
        $class_prog_id = $request->input('class_prog_id');
        $subjectId = $request->input('subjectId');
        $response = Http::withHeaders([
            "access-control-allow-credentials" => "false",
            "access-control-allow-headers" => "status,content-type,server,x-powered-by,access-control-allow-origin,date",
            "access-control-allow-methods" => "GET, HEAD, POST, PUT, DELETE, CONNECT, OPTIONS, TRACE, PATCH",
            "access-control-allow-origin" => "*",
            "accept" => 'application/json'
        ])

            ->get('https://ogsera.ogunstate.gov.ng/api/lms/teacher_lesson_note/get_topic_api/', [

                'weekId' => $weekId,
                'sessTermId' => $sessTermId,
                'class_prog_id' => $class_prog_id,
                'subjectId' => $subjectId,
            ]);

        $api_response = $response->json();
        return $api_response;
    }
    public function viewContent($scheme_of_work_id)
    {
        // dd($subtopic);
        $ogsera_url = env('OGSERA_URL');

        // dd( $ogsera_url);

        $response = Http::withHeaders([
            "access-control-allow-credentials" => "false",
            "access-control-allow-headers" => "status,content-type,server,x-powered-by,access-control-allow-origin,date",
            "access-control-allow-methods" => "GET, HEAD, POST, PUT, DELETE, CONNECT, OPTIONS, TRACE, PATCH",
            "access-control-allow-origin" => "*",
            "accept" => 'application/json'
        ])->get("{$ogsera_url}/lms/teacher_lesson_note/view_content/{$scheme_of_work_id}");

        $api_response = $response->json();

        dd( $api_response);




        $scheme_of_work_id = $api_response['$scheme_of_work_id'];
       

        return Inertia::render('App/StudentLessonNote/Teacher/viewContent', [
            // 'userName' => $user->lname,
            'scheme_of_work_id' => $scheme_of_work_id
        ]);

       
    }
    
}
