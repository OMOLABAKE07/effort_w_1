<?php

namespace App\Http\Controllers\App;

use App\Events\ClassTeacherCreated;
use App\Http\Controllers\Controller;
use App\Tenant\ClassTeacher;
use App\Tenant\Programme;
use App\Tenant\Staff;
use App\Tenant\SubSchool;
use App\Tenant\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class ClassTeacherController extends Controller
{
    public function ClassTeacher(Request $request)
    {
        return Inertia::render('App/Allocations/Class-Teacher/Index');
    }
    public function get_class_teacher(Request $request, $id)
    {
        $subschid = Cookie::get('current_sub_school');
        $ses_term = $request->input('sess_term');

        $class_teachers = DB::table('program_class')
            ->join('classes', 'classes.id', '=', 'program_class.class_id')
            ->join('class_descriptions', 'class_descriptions.program_class_id', '=', 'program_class.id')
            ->join('programmes', 'programmes.id', '=', 'program_class.program_id')
            ->leftJoin('class_teachers', function ($query) use ($ses_term) {
                $query->on('class_teachers.class_description_id', '=', 'class_descriptions.id');
                $query->on('class_teachers.session_term_id', '=', DB::raw($ses_term));
            })
            ->leftJoin('users', 'users.id', '=', 'class_teachers.user_id')
            ->select(
                'class_descriptions.id',
                'class_name',
                'arm_name',
                'prog_name',
                'class_teachers.user_id',
                'order',
                'users.mname',
                'users.lname',
                'users.fname',
                'users.id as user_id',
                'class_teachers.id as allocation_id'
            )
            ->where('programmes.division_id', $id)
            ->orderBy('order', 'asc')->distinct()->get();

        return $class_teachers;
    }

    public function saveClassTchAllocation(Request $request)
    {
        // get current sub-school Id
        $subschid = Cookie::get('current_sub_school');
        $subschoolname = SubSchool::where('id', $subschid)->first()->sub_sch_name;
        $ses_term = getActiveTerm($subschid);                                               //  get active session-term details
        $ses_term_name = $ses_term->session->sesname . ' - ' . $ses_term->term->term_name;      //  get the session-term name from session and term
        $division_id = $request->divId;

        foreach ($request->input('data') as $value) {
            if ($value['staff_id'] !== null) {
                $staff = User::where('id', $value['staff_id'])->first();
                $staff_name = $staff->lname . ' ' . $staff->fname . ' ' . $staff->mname;
                $class_name = $value['className'];
                $class_teacher = ClassTeacher::firstOrNew(array(
                    'class_description_id' => $value['id'],
                    'session_term_id' => $ses_term->id
                ));
                $class_teacher->user_id = $value['staff_id'];

                $staff_table = Staff::where('user_id', $value['staff_id'])->first();
                $staff_table->type_id = $division_id;

                $staff_table->save();

                $result = $class_teacher->save();
             
            // call the event
                event(new ClassTeacherCreated($class_teacher));
                if ($result) {
                    activity()
                        ->performedOn($class_teacher)
                        ->withProperties([
                            'Teacher' => $staff_name,
                            'class' => $class_name,
                            'session-term' => $ses_term_name
                        ])
                        ->log('Assigned a Teacher to ' . $class_name . ' for ' . $ses_term_name . ' at ' . $subschoolname);
                }
            }
        }
        return $class_teacher;
        //event(new ClassTeacherCreated($class_teacher));
    }

    public function deleteClassTchAllocation(Request $request)
    {
        $subschid = Cookie::get('current_sub_school');
        $ses_term = getActiveTerm($subschid);                                               //  get active session-term details
        $ses_term_name = $ses_term->session->sesname . ' - ' . $ses_term->term->term_name;      //  get the session-term name from session and term
        $subschoolname = SubSchool::where('id', $subschid)->first()->sub_sch_name;
        $class_name = $request->input('data.class_name'). ' ' . $request->input('data.arm_name');
        $prog_name = $request->input('data.prog_name');
        $user_id = $request->input('data.user_id');
        $allocation_id = $request->input('data.allocation_id');

        $user = User::where('id', $user_id)->first();

        $allocation = ClassTeacher::where('id', $allocation_id)->first();

        DB::beginTransaction();
            ClassTeacher::where('id', $allocation_id)->delete();
            $user->removeRole('classteacher');
            activity()
                ->performedOn($allocation)
                ->withProperties([
                    'class' => $class_name,
                    'session-term' => $ses_term_name
                ])
                ->log('Removed a Teacher assigned to ' . $class_name . ' for ' . $ses_term_name . ' at ' . $subschoolname);
        DB::commit();
    }
}
