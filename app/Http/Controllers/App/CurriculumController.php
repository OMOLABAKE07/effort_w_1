<?php

namespace App\Http\Controllers\App;

use App\Events\ProgramCreated;
use App\Tenant;
use App\Http\Controllers\Controller;
use App\SubjectMapping;
use App\Tenant\Classes;
use App\Tenant\CourseRegistration;
use App\Tenant\Curriculum;
use App\Tenant\Division;
use App\Tenant\Position;
use App\Tenant\Programme;
use App\Tenant\ProgrammeSubject;
use App\Tenant\StaffSubject;
use App\Tenant\Subject;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;

class CurriculumController extends Controller
{
    //function to get all subjects
    public function getSubSchoolSubject(Request $request)
    {
        $subject = Subject::orderBy('updated_at', 'desc')->paginate(10);
        if ($request->has('filters') and $request->filters != '') {
            $subject = Subject::where('curriculum_id', $request->filters)->orderBy('updated_at', 'desc')->paginate(10);
        }
        return $subject;
    }

    //get all subjects in a subschool
    public function getSubjects($id)
    {

        $subjects = Subject::whereHas('curriculum', function (Builder $query) use ($id) {
            $query->where('sub_school_id', $id);
        })->get();

        return $subjects;
    }

    //function to add new subject
    public function addSubject(Request $request)
    {

        // subject creation form field validation
        $validatedData = $request->validate([
            'subject_name' => 'required',
            'subject_code' => 'required',

        ]);
        $cur = getActiveCurriculum();
        $addSubject = Subject::create([
            'subject_name' => $request->input('subject_name'),
            'subject_code' => $request->input('subject_code'),
            'curriculum_id' => $cur->id,
            'status' => 'active',

        ]);

        if ($addSubject) {
            activity()->log($request->input('subject_name') . ' with Subject Code' . $request->input('subject_code') .  ' Was Added To Subject Bank');
        }

        return true;
    }


    public function searchsubject(Request $request)
    {
        $curid = getActiveCurriculum();

        $subjects = Subject::where('curriculum_id', $curid->id)->where('subject_name', 'like', "%$request->qry%")->limit(5)->get();
        foreach ($subjects as $key => $subj) {
            $subj->unit = 2;
        }
        return $subjects;
    }


    public function searchedsubject(Request $request)
    {
        $curid = getActiveCurriculum();
        $subjects = Subject::where('curriculum_id', $curid->id)->where('subject_name', 'like', "%$request->qry%")->limit(1)->get();
        foreach ($subjects as $key => $subj) {
            $subj->unit = 2;
        }
        return $subjects;
    }


    /**
     * 
     */
    public function savesubject(Request $request)
    {
        // dd($request->deletedData);
        $subschid = Cookie::get('current_sub_school');
        $programe = Programme::find($request->progid);
        $active_sess_term = getActiveTerm($subschid);

        $allocation = StaffSubject::join('programmes as prog', 'prog.id', 'staff_subject.programme_id')
            ->join('divisions as div', 'div.id', 'prog.division_id')
            ->where([
                'staff_subject.programme_id' => $request->progid,
                'div.sub_school_id' => $subschid,
                // 'staff_subject.session_term_id' => $active_sess_term->id
            ])
            ->whereIn('subject_id', $request->deletedData)
            ->first();

        $course_reg =  CourseRegistration::join('student_registrations as sr', 'sr.id', 'course_registration.student_reg_id')
            ->join('programmes as prog', 'prog.id', 'sr.programme_id')
            ->join('divisions as div', 'div.id', 'prog.division_id')
            ->where([
                'sr.programme_id' => $request->progid,
                'div.sub_school_id' => $subschid,
                // 'staff_subject.session_term_id' => $active_sess_term->id
            ])
            ->whereIn('subject_id', $request->deletedData)
            ->first();

        if (!is_null($allocation)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Subject Teacher allocation exists for selected subject',
            ], 408);
        }

        if (!is_null($course_reg)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Students already registered for selected subject',
            ], 408);
        }

        SubjectMapping::join('programme_subject as ps', 'ps.id', 'subject_mappings.moest_prog_subject_id')
            ->join('programmes as prog', 'prog.id', 'ps.programme_id')
            ->join('divisions as div', 'div.id', 'prog.division_id')
            ->where(['ps.programme_id' => $request->progid, 'div.sub_school_id' => $subschid])
            ->delete();
        $programe->subjects()->detach();
        foreach ($request->qry as $value) {
            $subjectid = Subject::find($value['id'])->id;
            $programe->subjects()->attach([$subjectid => ['status' => 'compulsory', 'unit' => $value['unit'], 'pass_mark' => $value['pass_mark']]]);
        }


        activity()->log(' Saved All Selected Class Subjects');


        return true;
    }


    /**
     * this function is used to get subjects
     */

    public function getRegSubj(Request $request)
    {
        $countProgramSubject = ProgrammeSubject::where('programme_id', $request->id)->count();

        if ($countProgramSubject < 1) {
            $programe = Programme::where('id', $request->id)->first();
            event(new ProgramCreated($programe));
        }
        $program = DB::table('programme_subject as ps')
            ->join('programmes as p', 'p.id', 'ps.programme_id')
            ->join('subjects as s', 's.id', 'ps.subject_id')
            ->select('ps.*', 's.*')
            ->where('ps.programme_id', $request->id)
            ->get();
        // $program = Programme::find($request->id)->subjects()->get();
        // foreach ($program as $key => $prog) {
        //     $prog->unit = 2;
        // }
        return $program;
    }



    /**
     * 
     */
    public function generateSchemeOfWork(Request $request)
    {
        $subject = Subject::where('curriculum_id', 1)->get();

        return $subject;
    }


    /**
     * 
     */
    public function editSubject(Request $request)
    {
        $cur = getActiveCurriculum();
        $editSubject = Subject::where('id', $request->input('id'));

        // subject edit form field validation
        $validatedData = $request->validate([
            'subject_name' => 'required',
            'subject_code' => 'required',

        ]);

        $editSubject->update([
            'subject_name' => $request->input('subject_name'),
            'subject_code' => $request->input('subject_code'),
            'curriculum_id' => $cur->id,
            'status' => 'active',

        ]);

        if ($editSubject) {
            activity()->log(' Edited Subject Details In The Subject Bank');
        }

        return true;
    }


    //function to get program
    public function getProgram(Request $request)
    {
        $subschid = Cookie::get('current_sub_school');

        return Programme::whereHas('division', function ($query) use ($subschid) {
            $query->where('sub_school_id', $subschid);
        })->get();

        //return Programme::join('divisions as d', 'd.id', '=', 'programmes.division_id')->where('d.sub_school_id', $subschid)->get();
    }


    //function to get program
    public function getClasses(Request $request)
    {
        return Classes::whereHas('division', function ($query) {
            $query->where('sub_school_id', session('current_sub_school', -1));
        })->get();
    }
}
