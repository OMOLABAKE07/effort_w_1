<?php

namespace App\Http\Controllers;

use App\PaymentTransaction;
use App\Subscription;
use App\Tenant\School;
use App\Tenant\Session;
use App\Tenant\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Http;
use PDF;

class BeceDossierController extends Controller
{
    public function bece_dossier_data($sessId,$applicant_no)
    {
        // dd(3456789);
        $session = Session::where('id', $sessId)->first()->sesname;
        $session_name= $session;

        $response = Http::withHeaders([
            "access-control-allow-credentials" => "false",
            "access-control-allow-headers" => "status,content-type,server,x-powered-by,access-control-allow-origin,date",
            "access-control-allow-methods" => "GET, HEAD, POST, PUT, DELETE, CONNECT, OPTIONS, TRACE, PATCH",
            "access-control-allow-origin" => "*",
        ])

        ->post(config("ogsera.url").'/api/ogsera/bece/edutams_bece_dossier', [
            'session_name' => $session_name,
            'applicant_no' => $applicant_no,
        ]);

        $api_response = $response->json();
        // dd($api_response);
        if ($api_response) {
            $student_check = Student::where('learner_id',$api_response["registrations"][0]["learner_id"])->first();
            if (is_null($student_check)) {
                dd('This learner does not belong to this school');
            }
            $subschid = Cookie::get('current_sub_school');
            
            $school = School::first();
            // dd($subschid, $school);
            $check_subscription = Subscription::whereHas('my_plans', function ($q) {
                $q->whereNotIn('plan_id', [22, 29, 30]);
            })
            ->where(['tenant_id' => $school->sch_title, 'sub_school_id' => $subschid,
            'session_id' => $sessId, 'term_id' => 3, 'status' => 'active'])->get();

            if (count($check_subscription) > 0) {
                $pdf = PDF::chunkLoadView('<html-separator/>','bece.dossier', ['data' =>$api_response]);
                return $pdf->stream('document.pdf');
                dd(1);
            }else{
                $bece_id = $api_response["registrations"][0]["id"];
                
                $verify_payment = PaymentTransaction::where(['user_id' => $bece_id, 'trans_status' => 'approved'])->first();
                // dd($verify_payment);
        
                if($verify_payment != null) {
                    $pdf = PDF::chunkLoadView('<html-separator/>','bece.dossier', ['data' =>$api_response]);
                    return $pdf->stream('document.pdf');
                } else {
                    dd("You are yet to pay for this service. Please pay in other to view your bece result!!!");
                }
            }



            
            
        }
    }
}
