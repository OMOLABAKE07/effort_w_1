<?php

namespace App\Http\Controllers\App;

use App\Events\SubjectTeacherCreated;
use App\Events\SubjectTeacherDeleted;
use App\Http\Controllers\Controller;
use App\Tenant\Classes;
use App\Tenant\Division;
use App\Tenant\LessonNote;
use App\Tenant\Programme;
use App\Tenant\Staff;
use App\Tenant\StaffSubject;
use App\Tenant\Subject;
use App\Tenant\SubSchool;
use App\Tenant\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class SubjectTeacherController extends Controller
{
    public function SubjectTeacher(Request $request)
    {
        return Inertia::render('App/Allocations/Subject-Teacher/Index');
    }




    public function subj_tch(Request $request)
    {
        // $subj_tch = Programme::where('id', $id)->with(['subjects'])->get();
        $prog_id = $request->input('progId');
        $class_desc = $request->input('classDesc');
        $sess_term = $request->input('ses_term');
        $subschid = Cookie::get('current_sub_school');

        $subj_tch = DB::table('programme_subject')
            ->join('subjects', function ($join) use ($prog_id) {
                $join->on('programme_subject.subject_id', '=', 'subjects.id');
                $join->on('programme_subject.programme_id', DB::raw($prog_id));
            })
            ->join('curriculums', function ($join) use ($subschid) {
                $join->on('curriculums.id', '=', 'subjects.curriculum_id');
                $join->on('curriculums.sub_school_id', DB::raw($subschid));
            })
            ->leftJoin('staff_subject', function ($join) use ($class_desc, $sess_term, $prog_id) {
                $join->on('programme_subject.subject_id', '=', 'staff_subject.subject_id');
                $join->on('staff_subject.class_description_id', DB::raw($class_desc));
                $join->on('staff_subject.session_term_id', DB::raw($sess_term));
                $join->on('staff_subject.programme_id', DB::raw($prog_id));
            })
            ->select(
                'programme_subject.subject_id',
                'subjects.subject_name',
                'subjects.subject_code',
                'staff_subject.user_id',
                'staff_subject.class_description_id',
                'staff_subject.session_term_id'
            )
            ->distinct()->get();

        return $subj_tch;
    }


    public function getClassDesc(Request $request, $id)
    {
        // dd($id);
        // $id = 3;
        $subschid = Cookie::get('current_sub_school');
        // $classes = Programme::join('divisions', function ($join) use ($subschid) {
        //     $join->on('programmes.division_id', '=', 'divisions.id');
        //     $join->on('divisions.sub_school_id', '=', DB::raw($subschid));
        // })
        //     ->join('classes', 'divisions.id', '=', 'classes.division_id')
        //     ->join('class_descriptions', 'class_descriptions.class_id', '=', 'classes.id')
        //     ->select('class_descriptions.id', 'class_name', 'arm_name', 'prog_name', 'classes.id as class_id')
        //     ->where('programmes.id', DB::raw($id))->get();

        $classes =    DB::table('class_descriptions as cd')
            ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
            ->join('classes as c', 'c.id', '=', 'pc.class_id')
            ->where('pc.program_id', DB::raw($id))
            ->select('cd.id', 'c.class_name', 'cd.arm_name', 'c.id as class_id')->distinct()->get();
        return $classes;
    }

    public function saveSubAllocation(Request $request)
    {
        // get current sub-school Id
        $subschid = Cookie::get('current_sub_school');
        $subschoolname = SubSchool::where('id', $subschid)->first()->sub_sch_name;
        $ses_term = getActiveTerm($subschid);                                               //  get active session-term details
        $ses_term_name = $ses_term->session->sesname . ' - ' . $ses_term->term->term_name;      //  get the session-term name from session and term
        $subject_name = $request->input('subjectName');
        $class_name = $request->input('classname');
        $prog_id = $request->input('progId');
        $division_id = Programme::where('id', $prog_id)->first()->division_id;

        foreach ($request->input('data') as $value) {

            if ($value['staff_id'] !== null) {
                $staff = User::where('id', $value['staff_id'])->first();
                $staff_name = $staff->lname . ' ' . $staff->fname . ' ' . $staff->mname;
                $subject_name = Subject::where('id', $value['subject_id'])->first()->subject_name;
                $subject_teacher = StaffSubject::firstOrNew(array(
                    'subject_id' => $value['subject_id'],
                    'class_description_id' => $request->input('classDesc'),
                    'session_term_id' => $ses_term->id,
                    'programme_id' => $prog_id
                ));
                $subject_teacher->user_id = $value['staff_id'];

                $staff_table = Staff::where('user_id', $value['staff_id'])->first();
                $staff_table->type_id = $division_id;

                $result = $subject_teacher->save();
                $staff_table->save();

                if ($result) {
                    activity()
                        ->performedOn($subject_teacher)
                        ->withProperties([
                            'Teacher' => $staff_name,
                            'subject' => $subject_name,
                            'class' => $class_name,
                            'session-term' => $ses_term_name
                        ])
                        ->log('Assigned a Teacher to ' . $subject_name . ' for ' . $ses_term_name . ' at ' . $subschoolname);

                    // only fires when a valid $subject_teacher is created(defined and saved).
                    event(new SubjectTeacherCreated($subject_teacher));
                }
            }
        }
        return $subject_teacher;
    }

    public function delete_Subject_allocation(Request $request)
    {
        $subschid = Cookie::get('current_sub_school');
        $ses_term = getActiveTerm($subschid);                                               //  get active session-term details
        $ses_term_name = $ses_term->session->sesname . ' - ' . $ses_term->term->term_name;      //  get the session-term name from session and term
        $subschoolname = SubSchool::where('id', $subschid)->first()->sub_sch_name;
        $class_name = $request->classname;
        $subject_name = $request->subject;
        $class_desc_id = $request->input('data.class_description_id');
        $prog_id = $request->input('data.progId');
        $sess_term_id = $request->input('data.session_term_id');
        $user_id = $request->input('data.user_id');
        $subject_id = $request->input('data.subject_id');

        $user = User::where('id', $user_id)->first();

        $allocation = StaffSubject::where([
            'user_id' => $user_id,
            'subject_id' => $subject_id,
            'programme_id' => $prog_id,
            'class_description_id' => $class_desc_id,
            'session_term_id' => $sess_term_id
        ])->first();

        DB::transaction(function () use ($user, $allocation, $subject_name, $class_name, $ses_term_name, $subschoolname) {
            LessonNote::where('staff_subject_id', $allocation->id)->delete();
            StaffSubject::where('id', $allocation->id)->delete();
            $user->removeRole('subject_teacher');
            activity()
                ->performedOn($allocation)
                ->withProperties([
                    'subject' => $subject_name,
                    'class' => $class_name,
                    'session-term' => $ses_term_name
                ])
                ->log('Removed a Teacher assigned to ' . $subject_name . ' for ' . $ses_term_name . ' at ' . $subschoolname);
        });
    }
}
