<?php

namespace App\Http\Controllers\App\Result\ReportSheet;

use App\Http\Controllers\Controller;
use App\Tenant\StudentRegistration;
use App\Tenant\SubSchool;
use Illuminate\Http\Request;
use Inertia\Inertia;

class VerifyResultController extends Controller
{
    public function verify_result( $tenant_id, $reg_id)
    {
      tenancy()->initialize($tenant_id);

      $reg = StudentRegistration::join('class_descriptions as cd', 'student_registrations.class_description_id', 'cd.id')
                                ->join('program_class as pc', 'cd.program_class_id', 'pc.id')
                                ->join('programmes as p', 'pc.program_id', 'p.id')
                                ->join('session_terms as st', 'st.id', 'student_registrations.session_term_id')
                                ->leftJoin('result_templates as rt', function($ljoin){
                                    $ljoin->on('p.division_id', 'rt.division_id');
                                    $ljoin->on('student_registrations.session_term_id', 'rt.session_term_id');
                                })
                                ->where('student_registrations.id', $reg_id)
                                ->select('student_registrations.id', 'student_registrations.session_term_id', 'rt.result_sample', 
                                        'rt.enable_ca_report', 'st.sub_school_id')
                                ->orderBy('student_registrations.id', 'asc')->get();
        // return response()->json(['status' => true, 'data' => $reg]);
        // dd($reg);
        return Inertia::render('App/Result/Template/VerifyResult',
        ['registration' => $reg]);
    }
    public function getVerifyStudentResult(Request $request, $school_id, $sub_school_id)
    {
        tenancy()->initialize($school_id);
        $result_controller = new ReportSheetController($sub_school_id);
        $student_result =  $result_controller->getStudentResultData($request);

        return $student_result;
    }

    public function getVerifySubSchoolbyId($school_id, $sub_school_id)
    {
        tenancy()->initialize($school_id);
        $subschool= SubSchool::where('id', $sub_school_id )->first();
        return $subschool;
       
    }

    public function verify_next_class(Request $request, $school_id, $sub_school_id)
    {
        tenancy()->initialize($school_id);
        $result_controller = new ReportSheetController($sub_school_id);

        $next_class =  $result_controller->next_class($request);

        return $next_class;
    }
}
