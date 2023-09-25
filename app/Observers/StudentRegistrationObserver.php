<?php

namespace App\Observers;

use App\Subscription;
use App\Tenant\SessionTerm;
use App\Tenant\StudentRegistration;
use App\Tenant\SubSchool;
use Illuminate\Support\Facades\Cookie;

class StudentRegistrationObserver
{
    public function creating(StudentRegistration $studentRegistration)
    {
        // determin the session, term and subschool  for 
        $sessionTerm  = SessionTerm::with('session', 'term')->where('id', $studentRegistration->session_term_id)->first();
        $subschid = Cookie::get('current_sub_school');
        $subschool = SubSchool::where('id', $subschid)->first();
        if($subschool->subscription_method == 'plan'){
            $active_subscription = Subscription::where([
                'sub_school_id' => $sessionTerm->sub_school_id,
                'tenant_id' => tenant('id'),
                'session_id' => $sessionTerm->session_id,
                'term_id' => $sessionTerm->term_id,
                // 'status' => 'active'
            ])
            ->with(['my_plans.plan', 'sessions', 'terms'])
            ->first();

            $limit = json_decode($active_subscription->my_plans->plan->data,true);
            $student_reg = StudentRegistration::where('session_term_id', $sessionTerm->id)->count();

            if($limit['students_limit'] == '1 - 50') {

                if($student_reg == 50) {
                    abort(422, 'You have reached the maximum limit of students that can be registered for this session/term.');
                }

            }

            elseif($limit['students_limit'] == '51 - 99' || $limit['students_limit'] == '0 - 99') {

                if($student_reg == 99) {
                    abort(422, 'You have reached the maximum limit of students that can be registered for this session/term.');
                }

            }

            elseif($limit['students_limit'] == '100 - 199')  {

                if($student_reg == 199) {
                abort(422, 'You have reached the maximum limit of students that can be registered for this session/term.');
                }
            }
        }
    }

    public function updating(StudentRegistration $studentRegistration)
    {
        // determin the session, term and subschool  for 
        $sessionTerm  = SessionTerm::with('session', 'term')->where('id', $studentRegistration->session_term_id)->first();
        $subschid = Cookie::get('current_sub_school');
        $subschool = SubSchool::where('id', $subschid)->first();
        $activeweek = getActiveWeek($subschid);
        $activeweek_id = $activeweek == null ? 1 : $activeweek['week_id'];

        if($subschool->subscription_method == 'plan' && $activeweek_id >= 13){
            $active_subscription = Subscription::where([
                'sub_school_id' => $sessionTerm->sub_school_id,
                'tenant_id' => tenant('id'),
                'session_id' => $sessionTerm->session_id,
                'term_id' => $sessionTerm->term_id,
                // 'status' => 'active'
            ])
            ->with(['my_plans.plan', 'sessions', 'terms'])
            ->first();

            $limit = json_decode($active_subscription->my_plans->plan->data,true);
            $student_reg = StudentRegistration::where('session_term_id', $sessionTerm->id)->count();

            if($limit['students_limit'] == '1 - 50') {

                if($student_reg > 50) {
                    abort(422, 'You have reached the maximum limit of students that can be registered for this session/term.');
                }

            }

            elseif($limit['students_limit'] == '51 - 99' || $limit['students_limit'] == '0 - 99') {

                if($student_reg > 99) {
                    abort(422, 'You have reached the maximum limit of students that can be registered for this session/term.');
                }

            }

            elseif($limit['students_limit'] == '100 - 199')  {

                if($student_reg > 199) {
            
                abort(422, 'You have reached the maximum limit of students that can be registered for this session/term.');

                }
                
            }
        }
    }
}
