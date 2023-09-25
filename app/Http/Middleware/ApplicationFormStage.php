<?php

namespace App\Http\Middleware;

use Closure;
use App\Tenant\User;
use App\Tenant\Admission\Prospective;
use App\TenantGateway;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;


class ApplicationFormStage
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $authUser = Auth::user();
        

        $stage1 = false;
        $stage2 = false;
        $stage3 = false;
        $stage4 = false;
        $applicant_user_id = '';


        if($authUser){

            $id = $request->route('id');

            $stage1 = true;
         
            

            $check_stage2 = User::join('adm_prospectives as pr', 'pr.user_id' , '=' , 'users.id')
                                ->join('guardian_wards as gw' , 'gw.ward_user_id' , '=' , 'users.id')
                                ->where(['gw.guardian_user_id' => $authUser->id , 'pr.admission_batch_id' => $id])
                                ->whereNotNull(['users.image','users.fname', 'users.lname', 'users.mname','users.sex','users.dob'])
                                ->first();
                                
            if($check_stage2 != null) {
                $stage2 = true;
                $applicant_user_id = session('current_applicant');

                if(is_null($applicant_user_id )) {
                  if(isset($_COOKIE['current_applicant'])) {
                    $applicant_user_id = $_COOKIE['current_applicant'];
                  }
                   else {
                    $applicant_user_id = '';   
                   }
                }
                else {
                    $applicant_user_id = '';
                }
            }
            
           $check_stage3 =  Prospective::join('adm_pay_schedules as aps', 'adm_prospectives.admission_batch_id', '=' , 'aps.admission_batch_id')
                                        ->join('guardian_wards as gw' , 'gw.ward_user_id' , '=' , 'adm_prospectives.user_id')
                                        ->join('bursary_schedules as bs', 'bs.id' , '=' , 'aps.payment_schedule_id')
                                        ->join('bursary_payment_transactions as bpt1' , 'bpt1.bursary_schedule_id' , '=' , 'bs.id')
                                        ->where(['gw.guardian_user_id' => $authUser->id , 'bpt1.user_id' =>  $applicant_user_id, 'aps.admission_batch_id' => $id,'bpt1.status' => 'APPROVED' ,'adm_prospectives.form_submit' => 'no'])
                                        ->first();
          
        
            $check_stage4 = User::join('adm_prospectives as pr', 'pr.user_id' , '=' , 'users.id')
                                    ->join('guardian_wards as gw' , 'gw.ward_user_id' , '=' , 'users.id')
                                    ->where(['gw.guardian_user_id' => $authUser->id , 'pr.admission_batch_id' => $id])
                                    ->whereNotNull(['users.religion','users.lga_id', 'pr.intending_class_id', 'pr.intending_programme_id'])
                                    ->first();

            if($check_stage3 != null) {
                $stage3 = true;
            }

            if($check_stage4 != null) {
                $stage4 = true;
            }

        }
       
        Inertia::share('appform', function () use($stage1,$stage2,$stage3,$stage4) {
            // if (Auth::user()) {
                return [
                    'stage1' => $stage1,
                    'stage2' => $stage2,
                    'stage3' => $stage3,
                    'stage4' => $stage4
                ];
            // }
        });
        
        return $next($request);
    }
}
