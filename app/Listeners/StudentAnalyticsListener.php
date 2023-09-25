<?php

namespace App\Listeners;

use App\Events\StudentAnalyticsEvent;
use App\Http\Controllers\App\StudentRegistrationController;
use App\SchoolAnalyticReport;
use App\Tenant\SessionTerm;
use App\Tenant\StudentRegistration;
use App\Tenant\SubSchool;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;

class StudentAnalyticsListener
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
     * @param  StudentAnalyticsEvent  $event
     * @return void
     */
    public function handle($event)
    {
        $active_sess_term = $event->sess_term;
        $subschool_details = SubSchool::where('id', $this->subschid)->first();
        $tenant_id = Tenant('id');


        $total_reg_students = DB::table('student_registrations as sr')
            ->join('session_terms as st', 'st.id', 'sr.session_term_id')
            ->where(['st.sub_school_id' => $this->subschid, 'sr.session_term_id' => $active_sess_term->id])
            ->count();

        $total_male_registered_students = DB::table('student_registrations as sr')
            ->join('session_terms as st', 'st.id', 'sr.session_term_id')
            ->join('users as u', 'sr.user_id', '=', 'u.id')
            ->where(['st.sub_school_id' => $this->subschid, 'sr.session_term_id' => $active_sess_term->id, 'u.sex' => 'male'])
            ->count();

        $total_female_registered_students = DB::table('student_registrations as sr')
            ->join('session_terms as st', 'st.id', 'sr.session_term_id')
            ->join('users as u', 'sr.user_id', '=', 'u.id')
            ->where(['st.sub_school_id' => $this->subschid, 'sr.session_term_id' => $active_sess_term->id, 'u.sex' => 'female'])
            ->count();
            
        

        $first_std_reg = StudentRegistration::orderBy('id', 'ASC')->first();
        $first_session = SessionTerm::where('id', $first_std_reg->session_term_id)->first();
        // dd($active_sess_term);
        // $student = $event->student;

        $school_analytic = SchoolAnalyticReport::firstOrNew([
            'tenant_id' => $tenant_id,
            'sub_school_name' => $subschool_details->sub_sch_name,
            'sub_sch_type' => $subschool_details->sub_sch_type,
            'session_id' => $active_sess_term->session_id,
            'term_id' => $active_sess_term->term_id
        ]);
        $school_analytic->created_session = $first_session->session_id;
        $school_analytic->student_total = $total_reg_students;
        $school_analytic->male_students_total = $total_male_registered_students;
        $school_analytic->female_students_total = $total_female_registered_students;

        $school_analytic->save();
    }
}
