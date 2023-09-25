<?php

namespace App\Listeners;

use App\Events\ParentAnalyticsEvent;
use App\SchoolAnalyticReport;
use App\Tenant\Guardian;
use App\Tenant\SessionTerm;
use App\Tenant\StudentRegistration;
use App\Tenant\SubSchool;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Cookie;

class ParentAnalyticsListener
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
     * @param  ParentAnalyticsEvent  $event
     * @return void
     */
    public function handle($event)
    {
        $active_sess_term = $event->sess_term;
        $subschool_details = SubSchool::where('id', $this->subschid)->first();
        $tenant_id = Tenant('id');


        $parent_student = Guardian::join('guardian_wards as gw',  'gw.guardian_user_id', 'guardians.user_id')
            ->join('student_registrations as st',  'st.user_id', 'gw.ward_user_id')
            ->join('programmes as p', 'p.id', 'st.programme_id')
            ->join('divisions as d', 'd.id', 'p.division_id')
            ->where(['session_term_id'=> $active_sess_term->id, 'd.sub_school_id' => $this->subschid])->get();

        $parent_prospective = Guardian::join('guardian_wards as gw',  'gw.guardian_user_id', 'guardians.user_id')
            ->join('adm_prospectives as ap',  'ap.user_id', 'gw.ward_user_id')
            ->join('adm_admission_batches as ab',  'ab.id', 'ap.admission_batch_id')
            ->join('adm_admissions as adm',  'adm.id', 'ab.admission_id')
            ->join('programmes as p', 'p.id', 'ap.intending_programme_id')
            ->join('divisions as d', 'd.id', 'p.division_id')
            ->where(['adm.session_id' => $active_sess_term->id, 'd.sub_school_id' => $this->subschid])->get();

            $totalCount = $parent_student->count() + $parent_prospective->count();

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
            $school_analytic->parent_total = $totalCount;

            // dd($school_analytic);
            $school_analytic->save();
    }
}
