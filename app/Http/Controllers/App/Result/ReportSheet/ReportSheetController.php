<?php

namespace App\Http\Controllers\App\Result\ReportSheet;

use Inertia\Inertia;
use NumberFormatter;
use App\Tenant\SessionTerm;
use Illuminate\Http\Request;
use App\Tenant\Result\Result;
use App\Tenant\ClassDescription;
use App\Tenant\ProgrammeSubject;
use App\Tenant\CourseRegistration;
use App\Tenant\Result\ResultGrade;
use Illuminate\Support\Facades\DB;
use App\Tenant\StudentRegistration;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Tenant\ResumptionClosingDate;
use App\Tenant\Result\ResultAffective;
use Illuminate\Support\Facades\Cookie;
use App\Tenant\Result\ResultPsychomotor;
use App\Tenant\Result\ResultMarksConfiguration;
use App\Tenant\Bursary\BursaryResulPaymentSetting;
use App\Tenant\Attendance\AttendanceAffectivePsychomotor;
use App\Http\Controllers\App\Result\CaBreakdownController;
use App\Tenant;
use App\Tenant\Attendance\Attendance;
use App\Tenant\BmiParameters;
use App\Tenant\Classes;
use App\Tenant\Programme;
use App\Tenant\Result\ResultCommentNomenclature;
use App\Tenant\Result\ResultPublish;
use App\Tenant\Result\SubjectGroupResult;
use App\Tenant\StudentSubject;
use App\Tenant\Subject;
use App\Tenant\User;

class ReportSheetController extends Controller
{
    //
    private $subschool_id;

    public function __construct($sub_school_id=null)
    {
      if (!is_null($sub_school_id)) {
          $this->subschool_id = $sub_school_id;
      } else {
          $this->subschool_id = Cookie::get('current_sub_school');
      }
    }

    public function reportsheet_landing_page()
    {
      $user = Auth::user();

    //   $user->hasRole('admin') || in_array($user->is_admin, ['1', '2']) || $user->hasRole('classteacher')
      if($user->hasPermissionTo('report-sheet.view.admin.features')){
        return Inertia::render('App/Result/Sheet/Admin/Index');
      }
    }

    public function all_class_student_dossier($class_description_id, $session_term_id)
    {
      return Inertia::render('App/Result/Sheet/Admin/AllClassStudentResult/Index',
        ['class_description_id' => $class_description_id, 'session_term_id' => $session_term_id]);
    }

    public function student_index($id = null, $ses_term=null)
    {
        if(is_null($id)){
            $id = Auth::user()->id;
        }

        $sesterm = getActiveTerm($this->subschool_id);
        $ses_term_id = $sesterm->id;

        if(!is_null($ses_term)){
            $ses_term_id = $ses_term;
        }

        //get total population of students in the class
        $student_reg = StudentRegistration::where(['user_id'=>$id, 'session_term_id' =>  $ses_term_id])->first();
        if($student_reg == null)
        {
            if(Auth::user()->hasRole('admin') || in_array(Auth::user()->is_admin, ['1', '2']) || Auth::user()->hasRole('classteacher')){
                return Inertia::render('App/Result/Sheet/Admin/Index');
            }
        }
        return Inertia::render('App/Result/Sheet/Student/Index', ['user_id' => $id]);
    }

    public function getStudentEntireRegistration(Request $request)
    {
        $reg = StudentRegistration::join('class_descriptions as cd', 'student_registrations.class_description_id', 'cd.id')
                                ->join('program_class as pc', 'cd.program_class_id', 'pc.id')
                                ->join('programmes as p', 'pc.program_id', 'p.id')
                                ->leftJoin('result_templates as rt', function($ljoin){
                                    $ljoin->on('p.division_id', 'rt.division_id');
                                    $ljoin->on('student_registrations.session_term_id', 'rt.session_term_id');
                                })
                                ->where('student_registrations.user_id', $request->user_id)
                                ->select('student_registrations.id', 'student_registrations.session_term_id', 'rt.result_sample', 'rt.enable_ca_report')
                                ->orderBy('student_registrations.id', 'asc')->get();
        return response()->json(['status' => true, 'data' => $reg]);
    }

    public function getStudentResultData(Request $request)
    {
        $reg_id = $request->registration_id;
        $ca_breakdown = new CaBreakdownController();
        $registration = StudentRegistration::where('id', $reg_id)->first();
        $user = User::where('id', $registration->user_id)->first();
        $numberFormatter = new NumberFormatter('en_US', NumberFormatter::ORDINAL);

        $grp_subj = $this->grouped_subject_data($registration);
        $subject_id_group_array = $grp_subj['sub_id_grp_array'];

        // ============Get All registration for the selected class in the school ========/
        $registrations = StudentRegistration::with(['subjects' => function($query) use ($subject_id_group_array) {
                                $query->whereNotIn('subject_id', $subject_id_group_array);
                            }])
                            ->withCount('subjects')
                            ->join('class_descriptions as cd', 'cd.id', 'student_registrations.class_description_id')
                            ->join('program_class as pc', 'pc.id', 'cd.program_class_id')
                            ->join('classes as cls', 'cls.id', 'pc.class_id')
                            ->join('session_terms as sess_term', 'sess_term.id', 'student_registrations.session_term_id')
                            ->leftJoin('results_publishes as rp', function($leftJoin){
                                return $leftJoin->on('rp.sub_school_id', 'sess_term.sub_school_id')
                                               ->on('rp.session_term_id', 'student_registrations.session_term_id')
                                               ->on('rp.programme_class_id', 'pc.id');
                            })
                            ->where('student_registrations.id', $reg_id)
                            ->select("student_registrations.*", "cls.class_name", 'cd.arm_name', "pc.id as prog_class_id",
                            "pc.program_id", "rp.spa_publish", 'cls.division_id', "rp.head_of_school_publish")->first();

        foreach($registrations->subjects as $subjects)
        {
            // dd($subjects);
            if($subjects->result) {
                $remark = StudentSubject::where(['student_reg_id' => $subjects->id, 'session_term_id' => $subjects->session_term_id])->first();

                $check_term = SessionTerm::where(['id' => $registrations->session_term_id])->first();

                $subjects->result->class_pos = $subjects->result->class_pos ? $numberFormatter->format($subjects->result->class_pos) : '-';
                $subjects->result->arm_pos = $subjects->result->arm_pos ? $numberFormatter->format($subjects->result->arm_pos) : '-';
                $subjects->result->third_term_class_pos = $subjects->result->third_term_class_pos ? $numberFormatter->format($subjects->result->third_term_class_pos) : '-';
                $subjects->result->third_term_arm_pos = $subjects->result->third_term_arm_pos ? $numberFormatter->format($subjects->result->third_term_arm_pos) : '-';
                $subjects->result->ca = json_decode($subjects->result->ca_breakdown_total , true);
                $subjects->result->ca_total = round($subjects->result->ca_total);
                $subjects->result->teacherRemark = $remark ? $remark->teachers_remarks : NULL;

                if($check_term->term_id == 3) {
                    $subjects->result->grade = $subjects->result->overall_third_term_total ? getGrade(round($subjects->result->overall_third_term_total, 2), $registrations->division_id, $registrations->session_term_id, 'grade') : '-';
                    $subjects->result->remark = $subjects->result->overall_third_term_total ? getGrade(round($subjects->result->overall_third_term_total, 2), $registrations->division_id, $registrations->session_term_id, 'remark') : '-';
                    $subjects->result->highest = $this->getScore('highest', 'arm', $subjects->subject_id, $registrations, $check_term);
                    $subjects->result->lowest = $this->getScore('lowest', 'arm', $subjects->subject_id, $registrations, $check_term);
                    $subjects->result->highestInDiv = $this->getScore('highest', 'class', $subjects->subject_id, $registrations, $check_term);
                    $subjects->result->lowestInDiv = $this->getScore('lowest', 'class', $subjects->subject_id, $registrations, $check_term);
                    $subjects->result->classAverage = round($this->getScore('class_average', 'arm', $subjects->subject_id, $registrations, $check_term));
                    $subjects->result->classAverageInDiv = round($this->getScore('class_average', 'class', $subjects->subject_id, $registrations, $check_term));
                    $subjects->result->color = $subjects->result->overall_third_term_total && $subjects->result->overall_third_term_total < $subjects->subject->programme_subject[0]->pass_mark ? true : false;
                } else {
                    $subjects->result->grade = $subjects->result->overall_total ? getGrade(round($subjects->result->overall_total, 2), $registrations->division_id, $registrations->session_term_id, 'grade') : '-';
                    $subjects->result->remark = $subjects->result->overall_total ? getGrade(round($subjects->result->overall_total, 2), $registrations->division_id, $registrations->session_term_id, 'remark') : '-';
                    $subjects->result->highest = $this->getScore('highest', 'arm', $subjects->subject_id, $registrations, $check_term);
                    $subjects->result->lowest = $this->getScore('lowest', 'arm', $subjects->subject_id, $registrations, $check_term);
                    $subjects->result->highestInDiv = $this->getScore('highest', 'class', $subjects->subject_id, $registrations, $check_term);
                    $subjects->result->lowestInDiv = $this->getScore('lowest', 'class', $subjects->subject_id, $registrations, $check_term);
                    $subjects->result->classAverage = round($this->getScore('class_average', 'arm', $subjects->subject_id, $registrations, $check_term));
                    $subjects->result->classAverageInDiv = round($this->getScore('class_average', 'class', $subjects->subject_id, $registrations, $check_term));
                    $subjects->result->color = $subjects->result->overall_total && $subjects->result->overall_total < $subjects->subject->programme_subject[0]->pass_mark ? true : false;
                }
            }

        }
        $registrations->overall_class_position = $registrations->overall_class_position ? $numberFormatter->format($registrations->overall_class_position) : '-';
        $registrations->overall_arm_position = $registrations->overall_arm_position ? $numberFormatter->format($registrations->overall_arm_position) : '-';
        $registrations->all_term_overall_class_position = $registrations->all_term_overall_class_position ? $numberFormatter->format($registrations->all_term_overall_class_position) : '-';
        $registrations->all_term_overall_arm_position = $registrations->all_term_overall_arm_position ? $numberFormatter->format($registrations->all_term_overall_arm_position) : '-';
        $registrations->group_subject = $grp_subj['sample_array'];
        //========== End of registration slelection ==========/

        //====== get the value of the current marks configuration ====/
            $marks = ResultMarksConfiguration::where(['division_id' => $registrations->division_id, 'session_term_id' => $registrations->session_term_id])->first();
        //====== End of  current marks configuration selection ====/

        /***************************************** TOTAL NUMBER OF DAYS EACH STUDENT IS PRESENT*********************************************/
        $days_present = StudentRegistration::where('id',$reg_id)->first()->total_attendance ?? 0;
      /***************************************** TOTAL NUMBER OF DAYS EACH STUDENT IS PRESENT*********************************************/

      /***************************************** TOTAL NUMBER OF DAYS SCHOOL OPENED*********************************************/
        $total_days_school=ResumptionClosingDate::where(['session_term_id' => $registrations->session_term_id])->first();
        $days_opened =  $total_days_school? $total_days_school->days_school_open : 0;

        if($days_present > 0) {
          $days_present = intval($days_present) > intval($days_opened) ? $days_opened : $days_present;
        }
        $days_absent = $days_opened - $days_present;
      /**************************************************************************************/

      //====== get the value of the current grade ====/
          $get_grade = ResultGrade::where(['division_id' => $registrations->division_id, 'session_term_id' => $registrations->session_term_id])->get();
      //====== End of the current grade ====/

      //====== get student class population  ====/
          $class_population  = StudentRegistration::where(['class_description_id' => $registrations->class_description_id,
              'session_term_id' =>  $registrations->session_term_id, 'programme_id'=> $registrations->programme_id])->count();

          $class_div_population = DB::table('student_registrations as sr')
              ->join('class_descriptions as cd', 'sr.class_description_id', 'cd.id')
              ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
              ->where(['sr.session_term_id' =>  $registrations->session_term_id, 'cd.program_class_id'=> $registrations->prog_class_id])->count();
      //====== End of class population fetch ====/

      //====== get affectives and psychomotor domains  ====/
          $affectives = $this->get_affective_domain($registrations);

          $affective_result = $affectives['affective'];
          $psychomotor_result = $affectives['psychomotor'];
      //====== End of affectives and psychomotor domains selection  ====/

      //====== get school resumption dates  ====/
          $set = $this->set_school_date($registrations->session_term_id);
      //====== end of school resumption dates selection ====/

      //====== get BMI coments  ====/
          $bmi = $this->showBmiComments($registration);
      //====== end of BMI coments selection ====/

      //====== get bursary result payment settings  ====/
      $registrations->payment_message = $this->result_payment_settings($registration->session_term_id, $user);
      //====== end of bursary result payment settings selection ====/

      //======== get Nomenclature ============
      $nomenclature = ResultCommentNomenclature::where('sub_school_id', $this->subschool_id)->get();

      //======== end of get Nomenclature ========

      // return $registrations;
      return response()->json([
          'reportsheet' => $registrations , 'configuration' => $marks, 'grouped_subject_result' => $grp_subj['sample_array'],
          'grade' => $get_grade , 'class_population' => $class_population, 'affectives' => $affective_result , 'status' => true,
          'psychomotors' => $psychomotor_result , 'set_resumption' => $set, 'class_populationInDivision' => $class_div_population,
          'weighted_average' => '', 'bmi_params' => $bmi, 'days_present'=>$days_present, 'days_opened' => $days_opened,
          'nomenclature' => $nomenclature, 'days_absent' => $days_absent
      ]);
    }

    public function grouped_subject_data($registration)
    {
        $numberFormatter = new NumberFormatter('en_US', NumberFormatter::ORDINAL);
        //  check if allocation subject belongs to a subject group
        $sample_array= [];
        $subject_group = DB::table('subject_groups')->select('*')->where('programme_id', $registration->programme_id)->get();
        $division_id = Programme::where('id', $registration->programme_id)->first()->division_id;
        $check_term = SessionTerm::where(['id' => $registration->session_term_id])->first();

        $subject_id_group_array= [];
        if(count($subject_group) > 0){
            foreach($subject_group as $sub) {
                $subject_ids = json_decode($sub->subject_id, true);
                $n = count($subject_ids);
                foreach ($subject_ids as $key) {
                    array_push($subject_id_group_array, $key);
                }

                $subject_group_result = SubjectGroupResult::where(['student_reg_id' => $registration->id,
                                        'subject_group_id' => $sub->id])->first();

                $grouped_subj = CourseRegistration::without('subject')->leftjoin('results as r', 'r.course_reg_id','=','course_registration.id')
                                    ->join('student_registrations as sr','sr.id','course_registration.student_reg_id')
                                    ->join('programme_subject as ps', function($join){
                                        $join->on('ps.programme_id','sr.programme_id');
                                        $join->on('ps.subject_id','course_registration.subject_id');
                                    })
                                    ->join('subjects as s','s.id','ps.subject_id')
                                    ->select('r.*','s.subject_name','s.id as subject_id','sr.programme_id','ps.unit','ps.pass_mark')
                                    ->where('course_registration.student_reg_id', $registration->id)
                                    ->whereIn('s.id', $subject_ids)
                                    ->get();

                if($check_term->term_id == 3) {
                    $subject_group_result->highest = $this->getGroupScore('highest', 'arm', $sub->id, $registration, $check_term);
                    $subject_group_result->lowest = $this->getGroupScore('lowest', 'arm', $sub->id, $registration, $check_term);
                    $subject_group_result->highestInDiv = $this->getGroupScore('highest', 'class', $sub->id, $registration, $check_term);
                    $subject_group_result->lowestInDiv = $this->getGroupScore('lowest', 'class', $sub->id, $registration, $check_term);
                    $subject_group_result->classAverage = round($this->getGroupScore('class_average', 'arm', $sub->id, $registration, $check_term));
                    $subject_group_result->classAverageInDiv = round($this->getGroupScore('class_average', 'class', $sub->id, $registration, $check_term));
                    $subject_group_result->grade = $subject_group_result->overall_third_term_total ? getGrade(round($subject_group_result->overall_third_term_total, 2), $division_id, $registration->session_term_id, 'grade'): '-';
                    $subject_group_result->remark = $subject_group_result->overall_third_term_total ? getGrade(round($subject_group_result->overall_third_term_total, 2), $division_id, $registration->session_term_id, 'remark'): '-';
                    $subject_group_result->color = $subject_group_result->overall_third_term_total < $sub->pass_mark ? true : false    ;
                } else {
                    $subject_group_result->highest = $this->getGroupScore('highest', 'arm', $sub->id, $registration, $check_term);
                    $subject_group_result->lowest = $this->getGroupScore('lowest', 'arm', $sub->id, $registration, $check_term);
                    $subject_group_result->highestInDiv = $this->getGroupScore('highest', 'class', $sub->id, $registration, $check_term);
                    $subject_group_result->lowestInDiv = $this->getGroupScore('lowest', 'class', $sub->id, $registration, $check_term);
                    $subject_group_result->classAverage = round($this->getGroupScore('class_average', 'arm', $sub->id, $registration, $check_term));
                    $subject_group_result->classAverageInDiv = round($this->getGroupScore('class_average', 'class', $sub->id, $registration, $check_term));
                    $subject_group_result->grade = $subject_group_result->overall_total ? getGrade(round($subject_group_result->overall_total, 2), $division_id, $registration->session_term_id, 'grade'): '-';
                    $subject_group_result->remark = $subject_group_result->overall_total ? getGrade(round($subject_group_result->overall_total, 2), $division_id, $registration->session_term_id, 'remark'): '-';
                    $subject_group_result->color = $subject_group_result->overall_total < $sub->pass_mark ? true : false    ;
                }
                $subject_group_result->class_pos = $subject_group_result->class_pos ? $numberFormatter->format($subject_group_result->class_pos):'-';
                $subject_group_result->arm_pos = $subject_group_result->arm_pos ? $numberFormatter->format($subject_group_result->arm_pos) : '-';
                $subject_group_result->third_term_class_pos = $subject_group_result->third_term_class_pos ? $numberFormatter->format($subject_group_result->third_term_class_pos) : '-';
                $subject_group_result->third_term_arm_pos = $subject_group_result->third_term_arm_pos ? $numberFormatter->format($subject_group_result->third_term_arm_pos) : '-';
                $subject_group_result->ca = json_decode($subject_group_result->ca_breakdown_total, true);
                $subject_group_result->ca_total = round($subject_group_result->ca_total);
                $subject_group_result->subject_name = $sub->name;
                array_push ($sample_array, $subject_group_result);
            }
        }
        $data = ['sample_array' => $sample_array, 'sub_id_grp_array' => $subject_id_group_array];
        return $data;
    }

    public function student_index2($id = null, $ses_term=null)
    {
        if(is_null($id)){
          $id = Auth::user()->id;
        }

        $sesterm = getActiveTerm($this->subschool_id);
        $ses_term_id = $sesterm->id;
        if(!is_null($ses_term)){
            $ses_term_id = $ses_term;
        }

        //get total population of students in the class
        $student_class = StudentRegistration::where(['user_id'=>$id, 'session_term_id' =>  $ses_term_id])->first();
        if($student_class == null)
        {
          if(Auth::user()->hasRole('admin') || in_array(Auth::user()->is_admin, ['1', '2']) || Auth::user()->hasRole('classteacher')){
            return Inertia::render('App/Result/Sheet/Admin/Index');
          }
        }

        //  check if viewing result is dependent on payment
        $result_payment_settings = BursaryResulPaymentSetting::where(['sub_school_id'=> $this->subschool_id,
                                    'session_term_id' => $ses_term_id])->first();

        $payment_message = '';
        if(!is_null($result_payment_settings))
        {
            if(Auth::user()->hasRole('student')){
              $payment_statistics = getPayStats(Auth::user()->id, $ses_term_id);
              if(!is_null($result_payment_settings->pay_condition) && $result_payment_settings->pay_condition == 'yes'){
                if($result_payment_settings->pay_type == 'compulsory' && $result_payment_settings->pay_method == 'full'){
                  if($payment_statistics['Compbalance'] > 0){
                    $payment_message = 'You need to pay all Compulsory fees before you can view your Result';
                  }
                }
                if($result_payment_settings->pay_type == 'compulsory' && $result_payment_settings->pay_method == 'part'){
                  if($payment_statistics['Compbalance'] == $payment_statistics['Compschedule']){
                    $payment_message = 'You need to pay part of Compulsory fees before you can view your Result';
                  }
                }
                if($result_payment_settings->pay_type == 'optional' && $result_payment_settings->pay_method == 'full'){
                  if($payment_statistics['Optbalance'] > 0){
                    $payment_message = 'You need to pay all Optional fees before you can view your Result';
                  }
                }
                if($result_payment_settings->pay_type == 'optional' && $result_payment_settings->pay_method == 'part'){
                  if($payment_statistics['Optbalance'] == $payment_statistics['Optionschedule']){
                    $payment_message = 'You need to pay part of Compulsory fees before you can view your Result';
                  }
                }
                if($result_payment_settings->pay_type == 'both' && $result_payment_settings->compulsory_pay_method == 'part'
                  && $result_payment_settings->optional_pay_method == 'part'){
                  if($payment_statistics['Optbalance'] == $payment_statistics['Optionschedule'] &&
                    $payment_statistics['Compbalance'] == $payment_statistics['Compschedule']){
                    $payment_message = 'You need to pay part Compulsory fees and part Optional fees before you can view your Result';
                  }
                }
                if($result_payment_settings->pay_type == 'both' && $result_payment_settings->compulsory_pay_method == 'full'
                  && $result_payment_settings->optional_pay_method == 'full'){
                  if($payment_statistics['Optbalance'] > 0 && $payment_statistics['Compbalance'] > 0){
                    $payment_message = 'You need to pay all Compulsory fees and all Optional fees before you can view your Result';
                  }
                }
                if($result_payment_settings->pay_type == 'both' && $result_payment_settings->compulsory_pay_method == 'full'
                  && $result_payment_settings->optional_pay_method == 'part'){
                  if($payment_statistics['Optbalance'] == $payment_statistics['Optionschedule'] && $payment_statistics['Compbalance'] > 0){
                    $payment_message = 'You need to pay all Compulsory fees and part Optional fees before you can view your Result';
                  }
                }
                if($result_payment_settings->pay_type == 'both' && $result_payment_settings->compulsory_pay_method == 'part'
                  && $result_payment_settings->optional_pay_method == 'full'){
                  if($payment_statistics['Compbalance'] == $payment_statistics['Compschedule'] && $payment_statistics['Optbalance'] > 0){
                    $payment_message = 'You need to pay part Compulsory fees and all Optional fees before you can view your Result';
                  }
                }
              }
            }
        }
        $result_array = [];
        $temporary_array = [];
        $set = $this->set_school_date($ses_term_id);
        $affectives = $this->get_affective_domain($id, $ses_term_id);

        $affective_result = $affectives['affective'];
        $psychomotor_result = $affectives['psychomotor'];

        $allStudent = StudentRegistration::where(['class_description_id' => $student_class->class_description_id,
                      'session_term_id' =>  $ses_term_id, 'programme_id'=> $student_class->programme_id])->get();

        $class_desc = ClassDescription::with('myClass.myClass')->where('id', $student_class->class_description_id)->first();
        $class_population = count($allStudent);
        $class_populations = null;

        $student_classes = DB::table('student_registrations as sr')
                              ->join('class_descriptions as cd', 'sr.class_description_id', 'cd.id')
                              ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                              ->join('classes as c', 'c.id', '=', 'pc.class_id')
                              ->where(['sr.user_id'=>$id, 'sr.session_term_id' =>  $ses_term_id])
                              ->select('sr.*', 'cd.id as cd_id', 'cd.arm_name', 'cd.program_class_id',
                                        'c.id as class_id')
                              ->first();

        $get_grade = ResultGrade::where(['division_id' => $class_desc->myClass->myClass->division_id, 'session_term_id'=> $ses_term_id])->get();

        $subject_group = DB::table('subject_groups')->select('*')->where('programme_id', $student_class->programme_id)->get();

        $temp_data = $this->grouped_subjects($id, $ses_term_id, $subject_group);

        $subject_id_group_array = $temp_data['sub_id_grp_array'];


        $sample_array = $temp_data['sample_array'];
        /**** ****/

        $check_term = SessionTerm::where(['id' => $ses_term_id])->first();


        //get the value of the current marks configuration
        $marks = ResultMarksConfiguration::where(['division_id' => $class_desc->myClass->myClass->division_id , 'session_term_id' => $ses_term_id])->first();

        $student_classes = DB::table('student_registrations as sr')
                              ->join('class_descriptions as cd', 'sr.class_description_id', 'cd.id')
                              ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                              ->join('classes as c', 'c.id', '=', 'pc.class_id')
                              ->where(['sr.user_id'=>$id, 'sr.session_term_id' =>  $ses_term_id])->first();
        // dd($student_classes);
        $allStudentInDivision = DB::table('student_registrations as sr')
                                    ->join('class_descriptions as cd', 'sr.class_description_id', 'cd.id')
                                    ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                                    ->join('classes as c', 'c.id', '=', 'pc.class_id')
                                    ->where(['c.id' => $student_classes->class_id,
                                            'sr.session_term_id' =>  $ses_term_id, 'sr.programme_id'=> $student_classes->programme_id])->get();

        $class_descs = ClassDescription::with('myClass.myClass')->where('id', $student_class->class_description_id)->first();

        $class_populations = count($allStudentInDivision);

        $studentScore = null;
        $position = null;
        $studentScores = null;
        $positions = null;
         $student_result = null;

        //get student user details
        $user = DB::table('users as u')
                        ->join('student_registrations as sr', 'sr.user_id', '=', 'u.id')
                        ->leftjoin('result_comments as rc', 'sr.id', '=', 'rc.student_reg_id')
                        ->join('class_descriptions as cd', 'cd.id', '=', 'sr.class_description_id')
                        ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                        ->join('classes as cl', 'cl.id', '=', 'pc.class_id')
                        // ->join('classes as cl', 'cl.id', '=', 'cd.class_id')
                        ->select('u.fname', 'u.mname' , 'u.lname' , 'u.user_id', 'u.image', 'u.sex','cd.arm_name', 'u.id',
                        'cl.class_name','cl.division_id','sr.id as st_reg_id','rc.teacher_comment','rc.admin_comment','sr.promotion_recommendation')
                        ->where(['u.id'=> $id , 'sr.session_term_id' => $ses_term_id])
                        ->get();

      if($check_term->term_id != 3) {
        $report = $this->report_one($id, $ses_term_id, $subject_id_group_array, $class_desc, $student_class);


        $studentScoreandPosition = $this->get_student_score_and_position($id,$allStudent, $ses_term_id, $subject_group, $subject_id_group_array);

        $position = $studentScoreandPosition['position'];
        $studentScore = $studentScoreandPosition['score'];

        $sesterm = SessionTerm::with('session','term')->where(['id' => $ses_term_id, 'sub_school_id' => $this->subschool_id])->get();

          /*****
           *
           *
           *
           * report sheet based on division and not arms
           *
           *
           *
           * */

           //get total population of students in the class

        $get_grade = ResultGrade::where(['division_id' => $class_descs->myClass->myClass->division_id, 'session_term_id'=> $ses_term_id])->get();
        // loop through each student, get all the subject offered and calculate the overall mark
        $array_to_get_overall_scores = [];

        foreach ($allStudentInDivision as $key => $allStuds) {
          $sumScores = 0;
          $sumScores_two = 0;
          $avgScores = 0;
          $subjects_count = 0;
          $grouped_subjects_count = 0;
          // $result = false;
          // $progSubj = ProgrammeSubject::where('programme_id', $allStuds->programme_id)->get();
          $progSubjs = CourseRegistration::join('student_registrations as st', 'st.id', 'course_registration.student_reg_id')
                    ->where(['st.programme_id'=>$allStuds->programme_id, 'st.user_id' => $allStuds->user_id,
                            'st.session_term_id' => $ses_term_id])->get();
          foreach ($progSubjs as $key => $value) {
            if(count($subject_group) > 0){
              $avg_scores = 0;
              $grouped_subjects_count = 100;
              foreach($subject_group as $sub){
                $subjects_id = json_decode($sub->subject_id, true);
                $n = count($subjects_id);

                $regs = CourseRegistration::where(['user_id'=> $allStuds->user_id, 'session_term_id' =>  $ses_term_id])
                                ->whereIn('subject_id', $subjects_id)->get();

                $sum_scores = 0;

                if(!is_null($regs)){
                  foreach($regs as $rs){
                    $result = Result::where(['course_reg_id'=> $rs->id])->first();
                    if($result){
                      $sum_scores += array_sum(array_values($this->getNumberOfCa($result->ca, 1)))+$result->exam_score;
                    }
                  }
                  $avg_scores += round(($sum_scores / $n), 2);
                  $avgScores = $avg_scores;
                }
              }
            }

            $regs = CourseRegistration::where(['user_id'=> $allStuds->user_id, 'session_term_id' =>  $ses_term_id,
                                'subject_id' =>  $value->subject_id])->first();

            if($regs){
                if(!in_array($regs->subject_id, $subject_id_group_array)){
                    $subjects_count++;
                    if(!is_null($regs)){
                        $result = Result::where(['course_reg_id'=> $regs->id])->first();
                        if($result){
                            $sumScores_two += array_sum(array_values($this->getNumberOfCa($result->ca, $ses_term_id)))+$result->exam_score;
                        }
                    }
                }
            }
            $sumScores = $avgScores + $sumScores_two;
          }
          $total_subjects_count = $subjects_count * 100;
          $final_counts = $grouped_subjects_count + $total_subjects_count;

          if($final_counts > 0){
            $array_to_get_overall_scores[$allStuds->user_id] = round(($sumScores/$final_counts), 3);
          }else{
            $array_to_get_overall_scores[$allStuds->user_id] = 0.0;
          }

        }
        $numberFormatter = new NumberFormatter('en_US', NumberFormatter::ORDINAL);
        arsort($array_to_get_overall_scores);
        $studentScores = $array_to_get_overall_scores[$id];
        // $positions = $numberFormatter->format(array_search($id, array_keys($array_to_get_overall_scores))+1);

        //re-sort position
        $position_count = 0;
        $pos = 0;
        $previous_score = 0;
        $new_position=[];

        foreach ($array_to_get_overall_scores as $key => $score) {
            $position_count ++;
            if ($previous_score == $score ) {
                $new_position[$key]= $pos == 0 ? 1 : $pos;
                $previous_score = $score;
            } else {
                $new_position[$key]= $position_count;
                $previous_score = $score;
                $pos = $position_count;
            }
        }

        $positions = $numberFormatter->format($new_position[$id]);

          foreach ($report as  $rep) {

              $rep->highestInDiv = $this->getScoreInDivision('highest', $rep->subject_id, $rep->user_id, $student_classes->class_id, $student_class->programme_id, $ses_term_id);
              $rep->lowestInDiv = $this->getScoreInDivision('lowest', $rep->subject_id, $rep->user_id, $student_classes->class_id, $student_class->programme_id, $ses_term_id);
              $rep->positionInDiv = $this->getScoreInDivision('position', $rep->subject_id, $rep->user_id, $student_classes->class_id, $student_class->programme_id, $ses_term_id);

          }

          $temporary_array = $this->merge_array($report, $sample_array);
      }

      $cumm_position =null;
      $cumm_div_position =  null;

      if($check_term->term_id == 3)
      {
        $student_result = ResultPublish::where(['user_id' => $id, 'programme_id' => $student_class->programme_id, 'class_description_id' => $class_desc->id, 'session_term_id' => $ses_term_id])->first();

        if(is_null($student_result)){
          return Inertia::render('App/Result/Sheet/Student/Index2', ['result' => 'none']);
        }

        $sesterm = SessionTerm::with('session','term')->where('id', $ses_term_id)->get();
        // $temporary_array = $this->report_one_third_term($id, $check_term->id, $subject_id_group_array, $check_term->session_id);
        $result_array = $this->getAllTermResult($id, $check_term, $subject_id_group_array, $subject_group, $marks);
        $temporary_array = $result_array['third_term'];
        $total_term_score = $this->getAllTermSubjectTotal($result_array);

        if($marks->student_position_method == 'arm'){
          $cumm_position = $this->getAnnualScore($id, $class_desc->id, null, $student_class->programme_id, $check_term, $subject_id_group_array, $subject_group, $marks);
        }
        if($marks->student_position_method == 'class'){
          $cumm_div_position = $this->getAnnualScore($id, null, $student_classes->class_id, $student_class->programme_id, $check_term, $subject_id_group_array, $subject_group, $marks);
        }
      }




        return Inertia::render('App/Result/Sheet/Student/Index2', ['reportsheet' => $temporary_array , 'configuration' => $marks , 'user'=> $user ,
                                'sesterm' => $sesterm , 'grade' => $get_grade , 'class_population' => $class_population,
                                'studentScore'=>$studentScore, 'studentPosition'=>$position , 'affectives' => $affective_result ,
                                 'psychomotors' => $psychomotor_result , 'set_resumption' => $set, 'div_id'=> $class_desc->myClass->myClass->division_id,
                                 'class_populationInDivision' => $class_populations, 'studentScoreInDivision'=>$studentScores,
                                 'studentPositionInDivision'=>$positions, 'paymentMessage' => $payment_message, 'weighted_average' => $result_array,
                                 'cummulativePosition' => $cumm_position, 'cummulativeDivPosition' => $cumm_div_position,
                                 'student_result'=> $student_result,
                                 ]);
    }

    //function to get highest score , lowest score and position
    public function getScore($type, $class_type, $id, $registration, $check_term){
      $ses_term_id = $registration->session_term_id;
      if($check_term->term_id == 3){
        $total = "r.overall_third_term_total";
      } else {
        $total =  "r.overall_total";
      }

      // Get the totalscore of all the student that takes that course for that active session term in a class arm
      $registeredStudentForACourse = StudentRegistration::join('course_registration as cr', 'cr.student_reg_id', '=', 'student_registrations.id')
                                      ->join('results as r','r.course_reg_id','=','cr.id')
                                      ->selectRaw('max('.$total.') as highest, min('.$total.') as lowest, avg('.$total.') as class_average')
                                      ->where(['student_registrations.session_term_id'=>$ses_term_id,
                                              'cr.subject_id'=>$id, 'student_registrations.class_description_id' => $registration->class_description_id,
                                              'student_registrations.programme_id' =>  $registration->programme_id])
                                      ->get();

        // Get the totalscore of all the student that takes that course for that active session term in a class
      $registeredInDivStudentForACourse = StudentRegistration::join('course_registration as cr', 'cr.student_reg_id', '=', 'student_registrations.id')
                                            ->join('class_descriptions as cd', 'student_registrations.class_description_id', 'cd.id')
                                            ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                                            // ->join('classes as c', 'c.id', '=', 'pc.class_id')
                                            ->join('results as r','r.course_reg_id','=','cr.id')
                                            ->selectRaw('max('.$total.') as highest, min('.$total.') as lowest, avg('.$total.') as class_average')
                                            ->where(['student_registrations.session_term_id'=>$ses_term_id,
                                                    'cr.subject_id'=>$id, 'cd.program_class_id' => $registration->prog_class_id,])
                                            ->get();

        if($type == 'highest' && $class_type=='arm'){
            return $registeredStudentForACourse[0]['highest'];
        }
        if($type == 'lowest' && $class_type=='arm'){
            return $registeredStudentForACourse[0]['lowest'];
        }
        if($type == 'highest' && $class_type=='class'){
            return $registeredInDivStudentForACourse[0]['highest'];
        }
        if($type == 'lowest' && $class_type=='class'){
            return $registeredInDivStudentForACourse[0]['lowest'];
        }
        if($type == 'class_average' && $class_type=='arm'){
          return $registeredStudentForACourse[0]['class_average'];
        }
        if($type == 'class_average' && $class_type=='class'){
          return $registeredInDivStudentForACourse[0]['class_average'];
        }
    }


    //function to get highest score , lowest score and position for grouped subject
    public function getGroupScore($type, $class_type, $id, $registration, $check_term){
        $ses_term_id = $registration->session_term_id;
        if($check_term->term_id == 3){
            $total = "r.overall_third_term_total";
        } else {
            $total =  "r.overall_total";
        }
        $program_class = StudentRegistration::join('class_descriptions as cd', 'cd.id', 'student_registrations.class_description_id')
                            ->join('program_class as pc', 'pc.id', 'cd.program_class_id')
                            ->where('student_registrations.id', $registration->id)
                            ->select("pc.id as prog_class_id")->first();

        // Get the totalscore of all the student that takes that course for that active session term in a class arm
        $registeredStudentForACourse = StudentRegistration::join('subject_group_results as r','r.student_reg_id','=','student_registrations.id')
                                        ->selectRaw('max('.$total.') as highest, min('.$total.') as lowest, avg('.$total.') as class_average')
                                        ->where(['student_registrations.session_term_id'=>$ses_term_id,
                                                'r.subject_group_id'=>$id, 'student_registrations.class_description_id' => $registration->class_description_id,
                                                'student_registrations.programme_id' =>  $registration->programme_id])
                                        ->get();

          // Get the totalscore of all the student that takes that course for that active session term in a class
        $registeredInDivStudentForACourse = StudentRegistration::join('class_descriptions as cd', 'student_registrations.class_description_id', 'cd.id')
                                              ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                                              ->join('subject_group_results as r','r.student_reg_id','=','student_registrations.id')
                                              ->selectRaw('max('.$total.') as highest, min('.$total.') as lowest, avg('.$total.') as class_average')
                                              ->where(['student_registrations.session_term_id'=>$ses_term_id,
                                                      'r.subject_group_id'=>$id, 'cd.program_class_id' => $program_class->prog_class_id])
                                              ->get();

          if($type == 'highest' && $class_type=='arm'){
              return $registeredStudentForACourse[0]['highest'];
          }
          if($type == 'lowest' && $class_type=='arm'){
              return $registeredStudentForACourse[0]['lowest'];
          }
          if($type == 'highest' && $class_type=='class'){
              return $registeredInDivStudentForACourse[0]['highest'];
          }
          if($type == 'lowest' && $class_type=='class'){
              return $registeredInDivStudentForACourse[0]['lowest'];
          }
          if($type == 'class_average' && $class_type=='arm'){
            return $registeredStudentForACourse[0]['class_average'];
          }
          if($type == 'class_average' && $class_type=='class'){
            return $registeredInDivStudentForACourse[0]['class_average'];
          }
    }

    //  function to get attendance affective psychomotor domain
    public function get_affective_domain($registration)
    {
      //queries to get affective & psychomtor domain avaerage for the student (old query-----DO NOT DELETE)
    //   $domain = AttendanceAffectivePsychomotor::join('student_registrations as sr', 'sr.id', '=', 'attendance_affective_psychomotor.student_id')
    //       ->join('week_terms as wt', 'wt.id', '=', 'attendance_affective_psychomotor.week_term_id')
    //     //   ->where(['wt.session_term_id' => $ses_term_id, 'sr.user_id' => $user_id])
    //       ->where('sr.id', $registration->id)
    //       ->select('attendance_affective_psychomotor.*')
    //       ->get();

    //queries to get affective & psychomtor domain avaerage for the student (NEW QUERY)
    $domain = AttendanceAffectivePsychomotor::where('student_id', $registration->id)
                    ->orderBy('week_term_id', 'DESC')
                    ->first();

          $affective = [];
          $psychomotor = [];

          //loop through the student's record to geth the affective_and_psychomtor doamin scores (OLD SCRIPT ---- DO NOT DELETE)
        //   foreach($domain as $dom){

        //   $affective[] = json_decode($dom->affective, true);
        //   $psychomotor[] = json_decode($dom->psychomotor, true);

        //   }

        $affective[] = $domain ? json_decode($domain->affective, true) : [];
        $psychomotor[] = $domain ? json_decode($domain->psychomotor, true) : [];

          //queries to get the list of the affective and psychomtor domain set under result
          $affectives = ResultAffective::where('session_term_id', $registration->session_term_id)->get();
          $psychomotors = ResultPsychomotor::where('session_term_id', $registration->session_term_id)->get();

          $affective_result = [];
          $psychomotor_result = [];

          //loop through the list and assign the average score for each key to it
          foreach($affectives as $aff) {

          $affective_result[$aff->name] = (array_sum(array_column($affective, $aff->name)) > 0) ? round(array_sum(array_column($affective, $aff->name)) / count($affective)) : 0;

          }

          foreach($psychomotors as $psy) {

          $psychomotor_result[$psy->name] = (array_sum(array_column($psychomotor, $psy->name)) > 0) ?  round(array_sum(array_column($psychomotor, $psy->name)) / count($psychomotor)) : 0;

          }
          $data = [
            'affective' => $affective_result,
            'psychomotor' => $psychomotor_result
          ];

          return $data;
    }

    //  function to set closing and resumption dates
    public function set_school_date($ses_term_id)
    {
      //Set resumption and closing date
      $set = ResumptionClosingDate::where('session_term_id',$ses_term_id)->first();

      if($set == null){
          $set = [
              'resumption_date' => '',
              'closing_date' => ''
          ];
      }
      return $set;
    }

    //  function to get BMI comments
    public function showBmiComments($registration)
    {
        $Bmi = BmiParameters::where('user_id', $registration->user_id)->where('session_term_id' , $registration->session_term_id)->first();
        return $Bmi;
    }

    //  function to get bursary result payment settings
    public function result_payment_settings($ses_term_id, $user)
    {
        //  check if viewing result is dependent on payment
        $result_payment_settings = BursaryResulPaymentSetting::where(['sub_school_id'=> $this->subschool_id,
                                    'session_term_id' => $ses_term_id])->first();
        $payment_message = '';
        if(!is_null($result_payment_settings))
        {
            if($user->hasRole('student')){
              $payment_statistics = getPayStats($user->id, $ses_term_id);
              if(!is_null($result_payment_settings->pay_condition) && $result_payment_settings->pay_condition == 'yes'){
                if($result_payment_settings->pay_type == 'compulsory' && $result_payment_settings->pay_method == 'full'){
                  if($payment_statistics['Compbalance'] > 0){
                    $payment_message = 'You need to pay all Compulsory fees before you can view your Result';
                  }
                }
                if($result_payment_settings->pay_type == 'compulsory' && $result_payment_settings->pay_method == 'part'){
                  if($payment_statistics['Compbalance'] == $payment_statistics['Compschedule']){
                    $payment_message = 'You need to pay part of Compulsory fees before you can view your Result';
                  }
                }
                if($result_payment_settings->pay_type == 'optional' && $result_payment_settings->pay_method == 'full'){
                  if($payment_statistics['Optbalance'] > 0){
                    $payment_message = 'You need to pay all Optional fees before you can view your Result';
                  }
                }
                if($result_payment_settings->pay_type == 'optional' && $result_payment_settings->pay_method == 'part'){
                  if($payment_statistics['Optbalance'] == $payment_statistics['Optionschedule']){
                    $payment_message = 'You need to pay part of Compulsory fees before you can view your Result';
                  }
                }
                if($result_payment_settings->pay_type == 'both' && $result_payment_settings->compulsory_pay_method == 'part'
                  && $result_payment_settings->optional_pay_method == 'part'){
                  if($payment_statistics['Optbalance'] == $payment_statistics['Optionschedule'] &&
                    $payment_statistics['Compbalance'] == $payment_statistics['Compschedule']){
                    $payment_message = 'You need to pay part Compulsory fees and part Optional fees before you can view your Result';
                  }
                }
                if($result_payment_settings->pay_type == 'both' && $result_payment_settings->compulsory_pay_method == 'full'
                  && $result_payment_settings->optional_pay_method == 'full'){
                  if($payment_statistics['Optbalance'] > 0 && $payment_statistics['Compbalance'] > 0){
                    $payment_message = 'You need to pay all Compulsory fees and all Optional fees before you can view your Result';
                  }
                }
                if($result_payment_settings->pay_type == 'both' && $result_payment_settings->compulsory_pay_method == 'full'
                  && $result_payment_settings->optional_pay_method == 'part'){
                  if($payment_statistics['Optbalance'] == $payment_statistics['Optionschedule'] && $payment_statistics['Compbalance'] > 0){
                    $payment_message = 'You need to pay all Compulsory fees and part Optional fees before you can view your Result';
                  }
                }
                if($result_payment_settings->pay_type == 'both' && $result_payment_settings->compulsory_pay_method == 'part'
                  && $result_payment_settings->optional_pay_method == 'full'){
                  if($payment_statistics['Compbalance'] == $payment_statistics['Compschedule'] && $payment_statistics['Optbalance'] > 0){
                    $payment_message = 'You need to pay part Compulsory fees and all Optional fees before you can view your Result';
                  }
                }
              }
            }
        }
        return $payment_message;
    }

    //  get all student report card for selected class
    public function getAllClassStudentRegistration(Request $request)
    {
        $reg_query = StudentRegistration::join('class_descriptions as cd', 'student_registrations.class_description_id', 'cd.id')
                                ->join('program_class as pc', 'cd.program_class_id', 'pc.id')
                                ->join('programmes as p', 'pc.program_id', 'p.id')
                                ->join('divisions as d', 'd.id', 'p.division_id')
                                ->join('classes as cls', 'cls.id', 'pc.class_id')
                                ->join('session_terms as sess_term', 'sess_term.id', 'student_registrations.session_term_id')
                                ->leftJoin('result_templates as rt', function($ljoin){
                                    $ljoin->on('p.division_id', 'rt.division_id');
                                    $ljoin->on('student_registrations.session_term_id', 'rt.session_term_id');
                                })
                                ->leftJoin('results_publishes as rp', function($leftJoin){
                                    return $leftJoin->on('rp.sub_school_id', 'sess_term.sub_school_id')
                                                   ->on('rp.session_term_id', 'student_registrations.session_term_id')
                                                   ->on('rp.programme_class_id', 'pc.id');
                                })
                                ->select('student_registrations.*', 'rt.result_sample', 'cd.arm_name', 'cls.class_name',
                                    "rp.spa_publish", "head_of_school_publish", 'd.div_code')
                                ->where(['cd.id' => $request->class_description_id,
                                        'student_registrations.session_term_id' => $request->session_term_id])
                                ->orderBy('student_registrations.id', 'asc')->get();
        return $reg_query;
    }



    /////////// function to get report for ungrouped subjects
    private function report_one($user_id, $sess_term_id, $subject_group_id_array, $class_desc, $student_class)
    {
      $ca_breakdown = new CaBreakdownController();
      $report = CourseRegistration::
      //  join('subjects as s','s.id','=','course_registration.subject_id' )
      //                   ->
                        leftJoin('results as r', function($join){
                            $join->on('r.course_reg_id','=','course_registration.id');
                            $join->where('r.status','=', 'approved');
                         })
                         ->join('student_registrations as sr','sr.id','course_registration.student_reg_id')
                         ->join('programme_subject as ps', function($join){
                          $join->on('ps.programme_id','sr.programme_id');
                          $join->on('ps.subject_id','course_registration.subject_id');
                        })
                        ->join('subjects as s','s.id','ps.subject_id')
                        ->select('r.*','s.subject_name','s.id as subject_id','sr.programme_id','ps.unit','ps.pass_mark','course_registration.user_id')
                        ->where(['course_registration.user_id'=>$user_id, 'course_registration.session_term_id'=>$sess_term_id])
                        ->get();

             //loop each record to serialize ca
        foreach($report as $key => $rep){
          /***Modifications ***/
            if(!in_array($rep->subject_id, $subject_group_id_array)){
          /**** */
              $rep->ca = json_decode($rep->ca,true);
              $rep->color = false;

              if ($rep->ca != null) {
                //get total score
                $allca = 0;
                $total_score = 0;

              foreach (json_decode($rep->ca,true) as $key => $val) {
                $allca += $ca_breakdown->calculateAllCa($val);
                $total_score = $allca + $rep->exam_score;
              }
                $rep->totalcore = $total_score;
                //color code based on pass mark
                ($rep->totalcore < $rep->pass_mark) ?  $rep->color = true : $rep->color = false;

              }

              $rep->ca = $this->getNumberOfCa($rep->ca, $sess_term_id);
              $rep->highest = $this->getScore('highest', $rep->subject_id, $rep->user_id, $class_desc->id, $student_class->programme_id, $sess_term_id);
              $rep->lowest = $this->getScore('lowest', $rep->subject_id, $rep->user_id, $class_desc->id, $student_class->programme_id, $sess_term_id);
              $rep->position = $this->getScore('position', $rep->subject_id, $rep->user_id, $class_desc->id, $student_class->programme_id, $sess_term_id);
            } /** modifications **/else{
              unset($report[$key]);
            }
        }
        return $report;
    }
    //////  end of new report function

    /////////// function to get report for 3rd term ungrouped subjects
    private function report_one_third_term($user_id, $sess_term_id, $subject_group_id_array, $session)
    {
      $ca_breakdown = new CaBreakdownController();

      $ResConf = ResultMarksConfiguration::where('session_term_id', $sess_term_id)->first();
      $noOfCa = json_decode($ResConf->ca_content, true);

      $subjects = CourseRegistration::join('session_terms as ss', 'ss.id', 'course_registration.session_term_id')
                                  ->select(DB::raw('count(subject_id), subject_id'))
                                  ->groupBy('subject_id')
                                  ->where(['user_id' => $user_id, 'session_id' => $session])
                                  ->get();
        $myArr = [];

        foreach($subjects as $subject){

          if(!in_array($subject->subject_id, $subject_group_id_array)){

            $structure = CourseRegistration::
                  //  join('subjects as s','s.id','=','course_registration.subject_id' )
                  //                   ->
                    leftJoin('results as r', function($join){
                      $join->on('r.course_reg_id','=','course_registration.id');
                      $join->where('r.status','=', 'approved');
                  })
                  ->join('student_registrations as sr','sr.id','course_registration.student_reg_id')
                  ->join('programme_subject as ps', function($join){
                    $join->on('ps.programme_id','sr.programme_id');
                    $join->on('ps.subject_id','course_registration.subject_id');
                  })
                  ->join('subjects as s','s.id','ps.subject_id')
                  ->select('r.*','s.subject_name','s.id as subject_id','sr.programme_id','ps.unit','ps.pass_mark')
                  ->where(['course_registration.user_id'=>$user_id])
                  ->first();

            $report = CourseRegistration::
            //  join('subjects as s','s.id','=','course_registration.subject_id' )
            //                   ->
              leftJoin('results as r', function($join){
                $join->on('r.course_reg_id','=','course_registration.id');
                $join->where('r.status','=', 'approved');
            })
            ->join('student_registrations as sr','sr.id','course_registration.student_reg_id')
            ->join('programme_subject as ps', function($join){
              $join->on('ps.programme_id','sr.programme_id');
              $join->on('ps.subject_id','course_registration.subject_id');
            })
            ->join('subjects as s','s.id','ps.subject_id')
            ->select('r.*','s.subject_name','s.id as subject_id','sr.programme_id','ps.unit','ps.pass_mark')
            ->where(['course_registration.user_id'=>$user_id, 'course_registration.session_term_id'=>$sess_term_id, 'course_registration.subject_id'=>$subject->subject_id])
            ->first();


            if(!$report){

              $sub = Subject::where('id', $subject->subject_id)->first();
              $structure->ca = $noOfCa;
              $structure->exam_score = null;
              $structure->session_term_id = $sess_term_id;
              $structure->subject_name = $sub->subject_name;
              $structure->subject_id = $subject->subject_id;

              $myArr[] = $structure;
            } else{
              $myArr[] = $report;
            }
          }
        }
        foreach($myArr as $key => $rep){
          $standardize = null;
          if ($rep->ca != null) {

            $rep->ca = (gettype($rep->ca)=='array')?$rep->ca:json_decode($rep->ca,true);
            $rep->color = false;
            //get total score
            $allca = 0;
            $total_score = 0;

            $standardize = (gettype($rep->ca)=='array')?$rep->ca:json_decode($rep->ca,true);
            foreach ($standardize as $key => $val) {

              $allca += $ca_breakdown->calculateAllCa($val);
              $total_score = $allca + $rep->exam_score;
            }
            $rep->totalcore = $total_score;
            if($allca != 0){
                //color code based on pass mark
                ($rep->totalcore < $rep->pass_mark) ?  $rep->color = true : $rep->color = false;
            }
            $rep->ca_breakDown = $this->getNumberOfCa($standardize, $sess_term_id);
          }else{
            // $rep->totalcore = null;
            // color code based on pass mark
            ($rep->totalcore < $rep->pass_mark) ?  $rep->color = true : $rep->color = false;
          }

        }

        $caStructure = [];
        foreach($myArr as $ky => $val){
          if($val->ca != null){
            $caStructure = $val['ca_breakDown'];
            break;
          }
        }

        foreach($caStructure as $k => $va){
          $caStructure[$k] = "-";
        }

        foreach($myArr as $ky => $val){
          if($val->ca != null){
            $val->ca = $val['ca_breakDown'];
          }else{
            $val->ca = $caStructure;
          }
        }

      return $myArr;
    }
    //////  end of 3rd term new report function

    /////// new report function for grouped subjects
    private function grouped_subjects($user_id, $sess_term_id, $subject_group)
    {
      $subject_id_group_array = [];
      $sample_array = [];
      $report_two = null;

        if(count($subject_group) > 0){
            $ca_breakdown = new CaBreakdownController();
          foreach($subject_group as $sub)
          {
            $subject_ids = json_decode($sub->subject_id, true);
            //$subject_group_array[$sub->name] = $subject_ids;
            foreach ($subject_ids as $key) {
              array_push($subject_id_group_array, $key);
            }

            $n = count($subject_ids);
            $allCaTotal = 0;
            $allExamTotal = 0;

            $report_two = CourseRegistration::
                          leftjoin('results as r', function($join){
                              $join->on('r.course_reg_id','=','course_registration.id');
                              $join->where('r.status','=', 'approved');
                          })
                          ->join('student_registrations as sr','sr.id','course_registration.student_reg_id')
                          ->join('programme_subject as ps', function($join){
                            $join->on('ps.programme_id','sr.programme_id');
                            $join->on('ps.subject_id','course_registration.subject_id');
                          })
                          ->join('subjects as s','s.id','ps.subject_id')
                          ->select('r.*','s.subject_name','s.id as subject_id','sr.programme_id','ps.unit','ps.pass_mark')
                          ->where(['course_registration.user_id'=>$user_id, 'course_registration.session_term_id'=>$sess_term_id])
                          ->whereIn('s.id', $subject_ids)
                          ->get();

            if(count($report_two) > 0) {
                $student_class = StudentRegistration::where(['user_id'=>$user_id, 'session_term_id' =>  $sess_term_id])->first();

                $class_desc = ClassDescription::with('myClass.myClass')->where('id', $student_class->class_description_id)->first();

                $student_classes = DB::table('student_registrations as sr')
                ->join('class_descriptions as cd', 'sr.class_description_id', 'cd.id')
                ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                ->join('classes as c', 'c.id', '=', 'pc.class_id')
                ->where(['sr.user_id'=>$user_id, 'sr.session_term_id' =>  $sess_term_id])
                ->select('sr.*', 'cd.id as cd_id', 'cd.arm_name', 'cd.program_class_id',
                          'c.id as class_id')
                ->first();
                // DB::table('student_registrations as sr')
                //                     ->join('class_descriptions as cd', 'sr.class_description_id', 'cd.id')
                //                     ->where(['sr.user_id'=>$user_id, 'sr.session_term_id' =>  $sess_term_id])->first();

              //loop each record to serialize ca
              foreach($report_two as $repz){
                $repz->ca = json_decode($repz->ca,true);
                  //$repz->color = false;

                  if ($repz->ca != null) {
                    //get total score
                    $allca = 0;
                    $total_score = 0;
                    $exam_score = $repz->exam_score == null ? 0 : $repz->exam_score;

                  foreach (json_decode($repz->ca,true) as $key => $val) {
                    $allca += $ca_breakdown->calculateAllCa($val);
                    $total_score = $allca + $exam_score;
                  }


                    $allCaTotal += $allca;
                    $allExamTotal += $exam_score;

                    if($allca != 0) {
                        $repz->totalcore = $total_score;
                        //color code based on pass mark
                        ($repz->totalcore < $repz->pass_mark) ?  $repz->color = true : $repz->color = false;
                    }
                  }
              }

                $ca = $this->getGroupNumberOfCa($report_two, $sess_term_id, $n);
                $highest = $this->getGroupScore('highest', $report_two, $report_two[0]->user_id, $class_desc->id, null, $student_class->programme_id, $sess_term_id, $n);
                $lowest = $this->getGroupScore('lowest', $report_two, $report_two[0]->user_id, $class_desc->id, null,  $student_class->programme_id, $sess_term_id, $n);
                $positionz = $this->getGroupScore('position', $report_two, $report_two[0]->user_id, $class_desc->id, null, $student_class->programme_id, $sess_term_id, $n);
                // dd($student_classes);
                $highestInDiv = $this->getGroupScore('highest', $report_two, $report_two[0]->user_id, null, $student_classes->class_id, $student_class->programme_id, $sess_term_id, $n);
                $lowestInDiv = $this->getGroupScore('lowest', $report_two, $report_two[0]->user_id, null,  $student_classes->class_id, $student_class->programme_id, $sess_term_id, $n);
                $positionInDiv = $this->getGroupScore('position', $report_two, $report_two[0]->user_id, null, $student_classes->class_id, $student_class->programme_id, $sess_term_id, $n);

              $avgExamScore = round(($allExamTotal / $n), 2);
              $avgScore = round((($allCaTotal + $allExamTotal) / $n), 2);
              //$sample_array[$keyz] = $avgScore;

              array_push($sample_array, [
                'ca' => $ca,
                'color' => ($avgScore < $sub->pass_mark) ? true : false,
                'exam_score' => $avgExamScore,
                'id' => $sub->id,
                'pass_mark' => $sub->pass_mark,
                'programme_id' => $sub->programme_id,
                'session_term_id' => $report_two[0]->session_term_id,
                'status' => $report_two[0]->status,
                'subject_id' => $subject_ids[0],
                'subject_name' => strtoupper($sub->name),
                'totalcore' => $avgScore,
                'unit' => $sub->unit,
                'user_id' => $report_two[0]->user_id,
                'position' => $positionz,
                'positionInDiv' => $positionInDiv,
                'highest' => $highest,
                'highestInDiv' => $highestInDiv,
                'lowest' => $lowest,
                'lowestInDiv' => $lowestInDiv
              ]);
            }
            else {
                $ResConf = ResultMarksConfiguration::where('session_term_id', $sess_term_id)->first();
                $noOfCa = json_decode($ResConf->ca_content, true);
                array_push($sample_array, [
                    'ca' => $noOfCa,
                    'color' => false,
                    'exam_score' => '-',
                    'id' => $sub->id,
                    'pass_mark' => $sub->pass_mark,
                    'programme_id' => $sub->programme_id,
                    'session_term_id' => $sess_term_id,
                    'status' => 'Approved',
                    'subject_id' => $subject_ids[0],
                    'subject_name' => strtoupper($sub->name),
                    //'totalcore' => $avgScore,
                    'unit' => $sub->unit,
                    'user_id' => $user_id,
                    'position' => '-',
                    'positionInDiv' => '-',
                    'highest' => '-',
                    'highestInDiv' => '-',
                    'lowest' => '-',
                    'lowestInDiv' => '-'
                ]);
            }
          }
        }

        $data = ['sample_array' => $sample_array, 'sub_id_grp_array' => $subject_id_group_array];

        return $data;

    }

    //////  function to merge array
    public function merge_array($array1, $array2)
    {
      $temporary_array = [];
      foreach($array1 as $rep){
        array_push($temporary_array, $rep);
      }

      foreach($array2 as $rep2)
      {
        array_push($temporary_array, $rep2);
      }

      return $temporary_array;
    }

    //////  function to get student score for all terms
    public function getAllTermResult($id, $check_term, $subject_id_group_array, $subject_group, $marks)
    {
        $result_array = [];
        $subschid = Cookie::get('current_sub_school');

        $session_id = $check_term->session_id;
        $first_term_sess_id = SessionTerm::where(['session_id' => $session_id, 'term_id' => 1, 'sub_school_id' => $subschid])->first()->id;
        $second_term_sess_id = SessionTerm::where(['session_id' => $session_id, 'term_id' => 2, 'sub_school_id' => $subschid])->first()->id;
        $third_term_sess_id = $check_term->id;

        // ** first term **/
          $first_report = $this->report_one_third_term($id, $first_term_sess_id, $subject_id_group_array, $session_id);

          // $first_report = $first_report->toArray();
          if(!empty($first_report)){
            $first_temp = $this->grouped_subjects($id, $first_term_sess_id, $subject_group);
            $first_grouped = $first_temp == [] ? [] : $first_temp['sample_array'];
            $first_final = $this->merge_array($first_report, $first_grouped);
          }else{
            $first_final = [];
          }

        // ** end of first term **/


        // ** second term **/
          $second_report = $this->report_one_third_term($id, $second_term_sess_id, $subject_id_group_array, $session_id);
          //  $second_report = $second_report->toArray();
          if(!empty($second_report)){
            $second_temp = $this->grouped_subjects($id, $second_term_sess_id, $subject_group);
            $second_grouped = $second_temp == [] ? [] : $second_temp['sample_array'];
            $second_final = $this->merge_array($second_report, $second_grouped);
          }else{
            $second_final = [];
          }
        // ** end of second term **/


        // ** third term **/
          $third_report = $this->report_one_third_term($id, $third_term_sess_id, $subject_id_group_array, $session_id);
          // $third_report = $third_report->toArray();
          if(!empty($third_report)){
            $third_temp = $this->grouped_subjects($id, $third_term_sess_id, $subject_group);
            $third_grouped = $third_temp == [] ? [] : $third_temp['sample_array'];
            $third_final = $this->merge_array($third_report, $third_grouped);
          }else{
            $third_final = [];
          }
        // ** end of second term **/

        //  push all term result into one single array ($result_array)
        $result_array['first_term'] = $first_final;
        $result_array['second_term'] = $second_final;
        $result_array['third_term'] = $third_final;


        if(($marks->term_percentage) == null){  // check if term percentage is not set

          $config_value_array = [];                               //  new array to hold the percentage of terms student didn't register for
          //  loop through all term result
          $totalTermsRegisteredFor = 0;

          //  get total terms student registered for
        //   foreach($result_array as $keyz => $res){
        //     if(!empty($res)){
        //       $totalTermsRegisteredFor ++;
        //     }
        //   }

          //  loop through all term result
          foreach($result_array as $keyz => $res){

            if(empty($res)){
              // $result_array[$keyz][$key]['subject_average'] = null;
              // $result_array[$keyz][$key]['term_percentage'] = 100;
            }else{

              //  loop through the scores for each subject
              foreach($res as $key => $val){
                $subject_id = $val['subject_id'];
                $user_id = $val['user_id'];

                $totalTermsRegisteredFor = CourseRegistration::join('session_terms as st', 'course_registration.session_term_id', 'st.id')
                                                                ->where(['subject_id' => $subject_id, 'user_id' => $user_id, 'st.session_id' => $session_id])->count();
                $totalTermsRegisteredFor = $totalTermsRegisteredFor ?  $totalTermsRegisteredFor : 1;


                $tot = $val['totalcore']??0;
                // divide total score for a subject by the number of terms registered and assign new key subject average to hold calculated avg
                $result_array[$keyz][$key]['subject_average'] = $tot / $totalTermsRegisteredFor;
                $result_array[$keyz][$key]['term_percentage'] = 100;
                $result_array[$keyz][$key]['use_perc'] = 'no';
                if(!isset($val['totalcore'])){
                  $result_array[$keyz][$key]['totalcore'] = '-';
                  $result_array[$keyz][$key]['subject_average'] = '-';
                }
              }
            }
          }
        }else{    // check if term percentage is set
          $config = json_decode($marks->term_percentage, true);    // convert term percentage object to array
          $config_value_array = [];                               //  new array to hold the percentage of terms student didn't register for
          //  loop through all term result
          foreach($result_array as $keyz => $res){
            if(empty($res)){
              array_push($config_value_array, $config[$keyz]);   // push into new array the percentage of unregistered term
              // $result_array[$keyz][$key]['subject_average'] = null;
              // $result_array[$keyz][$key]['term_percentage'] = $config[$keyz];
            }else{

              //  when loop gets to third term result
              if($keyz == 'third_term'){

                //  sum all percentages in new array and add to third term percentage and hold in new variable
                $config_divider = array_sum($config_value_array) + $config['third_term'];
                foreach($res as $key => $val){
                  $tot = $val['totalcore']??0;
                  $result_array[$keyz][$key]['subject_average'] = ($config_divider / 100) * $tot;
                  $result_array[$keyz][$key]['term_percentage'] = $config_divider;
                  $result_array[$keyz][$key]['use_perc'] = 'yes';
                  if(!isset($val['totalcore'])){
                    $result_array[$keyz][$key]['totalcore'] = '-';
                    $result_array[$keyz][$key]['subject_average'] = '-';
                  }
                }
              }else{
                $config_divider = $config[$keyz];    // assign currently looped term percentage to variable

                foreach($res as $key => $val){
                  $tot = $val['totalcore']??0;
                  $result_array[$keyz][$key]['subject_average'] = ($config_divider / 100) * $tot;
                  $result_array[$keyz][$key]['term_percentage'] = $config_divider;
                  $result_array[$keyz][$key]['use_perc'] = 'yes';
                  if(!isset($val['totalcore'])){
                    $result_array[$keyz][$key]['totalcore'] = '-';
                    $result_array[$keyz][$key]['subject_average'] = '-';
                  }
                }
              }
            }
          }
        }
        return $result_array;
    }

    //////  function to calculate total of all term result per subject

    public function getAllTermSubjectTotal($result_array){
        $newArray = [];
          for($i=0; $i < count($result_array['third_term']); $i++){
            $first = 0;
            $second = 0;
            $third = 0;

            //  if student registered and sat for first term exams,
            if(count($result_array['first_term']) > 0 && array_key_exists($i, $result_array['first_term'])){
              //  get total score for firstterm
              $subject_avg = $result_array['first_term'][$i]['subject_average'] == '-' ? 0 : $result_array['first_term'][$i]['subject_average'];
              $first = $subject_avg;
            }

            //  if student registered and sat for second term exams,
            if(count($result_array['second_term']) > 0 && array_key_exists($i, $result_array['second_term'])){
              //  get total score for second term
              $subject_avg = $result_array['second_term'][$i]['subject_average'] == '-' ? 0 : $result_array['second_term'][$i]['subject_average'];
              $second = $subject_avg;
            }

            //  if student registered and sat for third term exams,
            if(count($result_array['third_term']) > 0 && array_key_exists($i, $result_array['third_term'])){
              //  get total score for third term
              $subject_avg = $result_array['third_term'][$i]['subject_average'] == '-' ? 0 : $result_array['third_term'][$i]['subject_average'];
              $third = $subject_avg;
            }

            //  add all term total scores together and push into a new array with the subject name as key
            $newArray[$result_array['third_term'][$i]['subject_name']] = $first + $second + $third;
          }

          return $newArray;
    }

    //////  end of report function for grouped subjects

    //function to get highest score , lowest score and position for cummulative term
    public function getAnnualScore($user_id = null, $class_desc = null, $class = null, $prog = null, $check_term= null, $subject_id_group_array = null, $subject_group = null, $marks = null){
      $subschid = Cookie::get('current_sub_school');
      // $check_term = getActiveTerm($subschid);
      $ses_term_id = $check_term->id;
      $studentArray = [];     //  Array to hold each syudent position
      $getPos = [];

        //   // set the current term to a variable $ses_term_id
        //   if(!is_null($check_term)){
        //       $ses_term_id = $check_term->id;
        //   }

      //  check if the result is to be calculated with respect to the  class arm
      if($class_desc != null){
        //  get all registered student in a class arm
        $registeredStudentForACourse = StudentRegistration::where(['session_term_id'=>$ses_term_id, 'class_description_id' => $class_desc, 'programme_id' =>  $prog])->get();

        foreach($registeredStudentForACourse as $rep){
          //  get all student result
          // $result_array = $this->getAllTermResult($rep->user_id, $check_term, $subject_id_group_array, $subject_group, $marks);


          // $total_term_score = $this->getAllTermSubjectTotal($result_array);       // get overall term score for all student

          $student_result = ResultPublish::where(['user_id' => $rep->user_id, 'programme_id' => $prog, 'class_description_id' => $rep->class_description_id, 'session_term_id' => $ses_term_id])->first();

          if(!is_null($student_result)){
            $studentArray[$rep->user_id] = json_decode($student_result->subjects, true); //  store overall term score for each student in Student Array
          }
        }

        $allStudents = array_keys($studentArray);             //  store array of user id in a variable
        $test = [];
        foreach ($studentArray[$user_id] as $key => $value) {
          foreach ($allStudents as $keyz => $value) {
            if(array_key_exists($key, $studentArray[$value])){
              $test[$key][$value] =  $studentArray[$value][$key];
            }

          }
        }
        foreach ($test as $key => $value) {

          $getPos['highest'][$key] = ($value==0)?'-':max($value);
          $getPos['lowest'][$key] = ($value==0)?'-':min($value);

          $numberFormatter = new NumberFormatter('en_US', NumberFormatter::ORDINAL);
            arsort($value);

          $getPos['position'][$key]  = ($value==0)?'-':$numberFormatter->format(array_search($user_id, array_keys($value))+1);
          // $getPos['position'][$key] = ;
        }

        $testArr = [];

        foreach($registeredStudentForACourse as $rep){
          $student_result = ResultPublish::where(['user_id' => $rep->user_id, 'programme_id' => $prog, 'class_description_id' => $rep->class_description_id, 'session_term_id' => $ses_term_id])->first();

          if(!is_null($student_result)){
            $testArr[$rep->user_id] = $student_result->cummulative;    //  store overall term score for each student in Student Array
          }
        }

        $numberFormatter = new NumberFormatter('en_US', NumberFormatter::ORDINAL);
          arsort($testArr);

        $getPos['overallPosition']  = $numberFormatter->format(array_search($user_id, array_keys($testArr))+1);
      }

      //  check if the result is to be calculated with respect to the overall class
      if($class != null){
        //  get all registered student in a class
        $registeredStudentForACourse = StudentRegistration::
                    join('class_descriptions as cd', 'student_registrations.class_description_id', 'cd.id')
                    ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                    ->join('classes as c', 'c.id', '=', 'pc.class_id')
                    ->select('student_registrations.*', 'c.id as class_id')
                    ->where(['student_registrations.session_term_id'=>$ses_term_id, 'c.id' => $class,  'student_registrations.programme_id' =>  $prog])
                    ->get();
                    foreach($registeredStudentForACourse as $rep){
                      //  get all student result
                      // $result_array = $this->getAllTermResult($rep->user_id, $check_term, $subject_id_group_array, $subject_group, $marks);


                      // $total_term_score = $this->getAllTermSubjectTotal($result_array);       // get overall term score for all student


                      $student_result = ResultPublish::where(['user_id' => $rep->user_id, 'programme_id' => $prog, 'class_id' => $rep->class_id, 'session_term_id' => $ses_term_id])->first();

                      if(!is_null($student_result)){
                        $studentArray[$rep->user_id] = json_decode($student_result->subjects, true); //  store overall term score for each student in Student Array
                      }
                    }

                    $allStudents = array_keys($studentArray);             //  store array of user id in a variable
                    $test = [];
                    foreach ($studentArray[$user_id] as $key => $value) {
                      foreach ($allStudents as $keyz => $value) {
                        if(array_key_exists($key, $studentArray[$value])){
                          $test[$key][$value] =  $studentArray[$value][$key];
                        }

                      }
                    }
                    foreach ($test as $key => $value) {

                      $getPos['highest'][$key] = ($value==0)?'-':max($value);
                      $getPos['lowest'][$key] = ($value==0)?'-':min($value);

                      $numberFormatter = new NumberFormatter('en_US', NumberFormatter::ORDINAL);
                        arsort($value);

                      $getPos['position'][$key]  = ($value==0)?'-':$numberFormatter->format(array_search($user_id, array_keys($value))+1);
                      // $getPos['position'][$key] = ;
                    }

                    $testArr = [];

                    foreach($registeredStudentForACourse as $rep){
                      $student_result = ResultPublish::where(['user_id' => $rep->user_id, 'programme_id' => $prog, 'class_id' => $rep->class_id, 'session_term_id' => $ses_term_id])->first();

                      if(!is_null($student_result)){
                        $testArr[$rep->user_id] = $student_result->cummulative;    //  store overall term score for each student in Student Array
                      }
                    }

                    $numberFormatter = new NumberFormatter('en_US', NumberFormatter::ORDINAL);
                      arsort($testArr);

                    $getPos['overallPosition']  = $numberFormatter->format(array_search($user_id, array_keys($testArr))+1);

      }

      return $getPos;
    }

    public function calculateAllCa($entities){
      $calculated = 0;
      foreach ($entities['entities'] as $key => $value) {
          if(isset($value['score']) && is_numeric($value['score'])){
              $calculated += $value['score'];
          }
      }
      return $calculated;
    }


    //function to get highest score , lowest score and position in the whole class and not based o class description
    public function getScoreInDivision($type, $id, $user_id = null, $class_desc=null, $prog=null, $sesion_term = null){
      $subschid = Cookie::get('current_sub_school');

      $ses_term = getActiveTerm($subschid);
      $ses_term_id = $ses_term->id;

        if(!is_null($sesion_term)){
            $ses_term_id = $sesion_term;
        }

      // Get the totalscore of all the student that takes that course for that active session term
      $registeredStudentForACourse = StudentRegistration::join('course_registration as cr', 'cr.user_id', '=', 'student_registrations.user_id')
                                      ->join('class_descriptions as cd', 'student_registrations.class_description_id', 'cd.id')
                                      ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                                      ->join('classes as c', 'c.id', '=', 'pc.class_id')
                                      ->join('results as r','r.course_reg_id','=','cr.id')
                                      ->select('r.*','cr.id as id')
                                      ->where(['student_registrations.session_term_id'=>$ses_term_id,
                                              'cr.subject_id'=>$id, 'c.id' => $class_desc,  'student_registrations.programme_id' =>  $prog])
                                      ->get();

      foreach($registeredStudentForACourse as $rep){
          $rep->ca = json_decode($rep->ca,true);
      }

      $allca = 0;
      $array = [];
      foreach ($registeredStudentForACourse as $key => $value) {

          $ca = json_decode($value->ca, true);
          // return $ca;
          foreach ($ca as $key => $val) {
             $allca += $this->calculateAllCa($val);
          }
          $allca += $value->exam_score;
          $array[$value->user_id] =  $allca;
          $allca = 0;
      }

      if($type == 'highest'){
          return (!empty($array)) ? round(max($array), 2):0;
      }
      if($type == 'lowest'){
          return (!empty($array)) ? round(min($array), 2):0;
      }
      if($type == 'position'){
        if(empty($array)){
          return null;
        }
          $numberFormatter = new NumberFormatter('en_US', NumberFormatter::ORDINAL);
          arsort($array);

        //re-sort position
        $position_count = 0;
        $pos = 0;
        $previous_score = 0;
        $new_position=[];

        foreach ($array as $key => $score) {
            $position_count ++;
            if ($previous_score == $score ) {
                $new_position[$key]= $pos == 0 ? 1 : $pos;
                $previous_score = $score;
            } else {
                $new_position[$key]= $position_count;
                $previous_score = $score;
                $pos = $position_count;
            }
        }

        if(!empty($new_position[$user_id])) {
            return $numberFormatter->format($new_position[$user_id]);
        }
        return '-';

      }

    }

    //  function to calculate total student score and overall position
    public function get_student_score_and_position($user_id,$allStudent, $ses_term_id, $subject_group, $subject_id_group_array)
    {
      // loop through each student, get all the subject offered and calculate the overall mark
      $array_to_get_overall_score = [];

      foreach ($allStudent as $key => $allStud) {
        $sumScore = 0;
        $sumScore_two = 0;
        $avg_scorez = 0;
        $subject_count = 0;
        $grouped_subject_count = 0;
        // $result = false;
        // $progSubj = ProgrammeSubject::where('programme_id', $allStud->programme_id)->get();
        $progSubj = CourseRegistration::join('student_registrations as st', 'st.id', 'course_registration.student_reg_id')
                  ->where(['st.programme_id'=>$allStud->programme_id, 'st.user_id' => $allStud->user_id,
                          'st.session_term_id' => $ses_term_id])->get();
        foreach ($progSubj as $key => $value) {
          if(count($subject_group) > 0){
            $avg_score = 0;
            $grouped_subject_count = 100;
            foreach($subject_group as $sub){
              $subject_ids = json_decode($sub->subject_id, true);
              $n = count($subject_ids);

              $reg = CourseRegistration::where(['user_id'=> $allStud->user_id, 'session_term_id' =>  $ses_term_id])
                              ->whereIn('subject_id', $subject_ids)->get();

              $sum_score = 0;

              if(!is_null($reg)){
                foreach($reg as $r){
                  $result = Result::where(['course_reg_id'=> $r->id])->first();
                  if($result){
                    $sum_score += array_sum(array_values($this->getNumberOfCa($result->ca, $ses_term_id)))+$result->exam_score;
                  }
                }
                $avg_score += round(($sum_score / $n), 2);
                $avg_scorez = $avg_score;
              }
            }
          }

          $reg = CourseRegistration::where(['user_id'=> $allStud->user_id, 'session_term_id' =>  $ses_term_id,
                              'subject_id' =>  $value->subject_id])->first();

          if($reg){
            if(!in_array($reg->subject_id, $subject_id_group_array)){
            $subject_count++;
            if(!is_null($reg)){
              $result = Result::where(['course_reg_id'=> $reg->id])->first();
              if($result){
                $sumScore_two += array_sum(array_values($this->getNumberOfCa($result->ca, $ses_term_id)))+$result->exam_score;
              }
            }
           }
          }

          $sumScore = $avg_scorez + $sumScore_two;
        }

        $total_subject_count = $subject_count * 100;
        $final_count = $grouped_subject_count + $total_subject_count;

        if($final_count > 0){

          $array_to_get_overall_score[$allStud->user_id] = round(($sumScore/$final_count), 3);

        }else{
          $array_to_get_overall_score[$allStud->user_id] = 0.0;
        }
      }

      $numberFormatter = new NumberFormatter('en_US', NumberFormatter::ORDINAL);
        arsort($array_to_get_overall_score);
        //re-sort position
        $position_count = 0;
        $pos = 0;
        $previous_score = 0;
        $new_position=[];
        foreach ($array_to_get_overall_score as $key => $score) {
            $position_count ++;
            if ($previous_score == $score ) {
                $new_position[$key]= $pos == 0 ? 1 : $pos;
                $previous_score = $score;
            } else {
                $new_position[$key]= $position_count;
                $previous_score = $score;
                $pos = $position_count;
            }
        }
      $studentScore = $array_to_get_overall_score[$user_id];

      if(!empty($new_position[$user_id])) {
            $position = $numberFormatter->format($new_position[$user_id]);
        } else {
            $position = '-';
        }


      $data = [
        'score' => $studentScore,
        'position' =>  $position
      ];
      return $data;
    }

    //func to get next class a student is promoted to
    public function next_class(Request $request)
    {
      $currentclass = Classes::where(['division_id'=>$request->div_id , 'class_name'=>$request->classname])->first();

      if ($currentclass) {
        $nextclassorder= $currentclass->order + 1;

        $nextclass = DB::table('classes as c')
                          ->join('divisions as d', 'd.id', 'c.division_id')
                          ->where(['d.sub_school_id'=> $this->subschool_id, 'order'=> $nextclassorder])
                          ->first();

        if ($nextclass) {
          $classname = $nextclass->class_name;

          return $classname;

        }else{
          $classname = 'graduated';

          return $classname;

        }
      }

    }

    public function calculate_existing_ca_total()
    {
        $ca_break = new CaBreakdownController();
        // DB::transaction(function () {
            DB::table('results as rs')
                ->chunkById(2000, function($results) use ($ca_break) {
                    foreach ($results as $res) {
                        if(!is_null($res->ca) && is_null($res->ca_total)) {
                            $allCa = 0;
                            $ca = json_decode($res->ca,true);
                            foreach (json_decode($ca,true) as $key => $val) {
                                $allCa += $ca_break->calculateAllCa($val);
                            }
                            $overall = $allCa + $res->exam_score;
                            // $total = is_null($res->exam_score) ? NULL : ($allCa + $res->exam_score);
                            // dd($total);

                            DB::table('results')
                                ->where('id', $res->id)
                                ->update(['ca_total' => $allCa, 'overall_total' => $overall]);

                            // $result = Result::where('id', $res->id)->first();
                            // $result->ca_total = $allCa;
                            // $result->overall_total = $total;
                            // $result->save();
                        }
                    }
                });
                return "Operation Successful";
        // });
    }
}
