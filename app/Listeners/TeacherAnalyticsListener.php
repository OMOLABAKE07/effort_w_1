<?php

namespace App\Listeners;

use App\Events\TeacherAnalyticsEvent;
use App\SchoolAnalyticReport;
use App\Tenant\SessionTerm;
use App\Tenant\Staff;
use App\Tenant\StudentRegistration;
use App\Tenant\SubSchool;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Cookie;

class TeacherAnalyticsListener
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public $subschid;

    public function __construct()
    {
        $this->subschid = Cookie::get('current_sub_school');
    }

    /**
     * Handle the event.
     *
     * @param  TeacherAnalyticsEvent  $event
     * @return void
     */
    public function handle(TeacherAnalyticsEvent $event)
    {
        $active_sess_term = $event->sess_term;
        $subschool_details = SubSchool::where('id', $this->subschid)->first();
        $tenant_id = Tenant('id');

        $administrators = Staff::join('divisions as d', 'd.id', 'staff.type_id')->where(['staff_type' => 'non-teaching', 'd.sub_school_id' => $this->subschid])->get();

        $teacherReg = Staff::join('divisions as d', 'd.id', 'staff.type_id')->where('d.sub_school_id', $this->subschid)->get();
        
        $maleTeachersTotal = Staff::join('divisions as d', 'd.id', 'staff.type_id')
            ->join('users', 'users.id', 'staff.user_id')
            ->where([
                ['d.sub_school_id', '=', $this->subschid],
                ['users.sex', '=', 'male']
            ])
            ->get();

        $femaleTeachersTotal = Staff::join('divisions as d', 'd.id', 'staff.type_id')
            ->join('users', 'users.id', 'staff.user_id')
            ->where([
                ['d.sub_school_id', '=', $this->subschid],
                ['users.sex', '=', 'female']
            ])
            ->get();


        $teacher_total = $teacherReg->count() ;
        $admin_total = $administrators->count();
        $male_teachers_total = $maleTeachersTotal->count();
        $female_teachers_total = $femaleTeachersTotal->count();

        
        $first_std_reg = StudentRegistration::orderBy('id', 'ASC')->first();
        $first_session = SessionTerm::where('id', $first_std_reg->session_term_id)->first();

        $school_analytic = SchoolAnalyticReport::firstOrNew([
            'tenant_id' => $tenant_id,
            'sub_school_name' => $subschool_details->sub_sch_name,
            'sub_sch_type' => $subschool_details->sub_sch_type,
            'session_id' => $active_sess_term->session_id,
            'term_id' => $active_sess_term->term_id
        ]);
        $school_analytic->created_session = $first_session->session_id;
        $school_analytic->teacher_total = $teacher_total;
        $school_analytic->admin_total = $admin_total;
        $school_analytic->male_teachers_total = $male_teachers_total;
        $school_analytic->female_teachers_total = $female_teachers_total;

        // dd($school_analytic);
        $school_analytic->save();


    }
}
