<?php

namespace App\Http\Controllers\App\Admission\AdmissionProcessing;

use App\Http\Controllers\Controller;
use App\Tenant\Admission\AdmissionBatch;
use App\Tenant\Admission\AdmissionPaySchedule;
use App\Tenant\Admission\Prospective;
use App\Tenant\Bursary\BursaryPaymentCategory;
use App\Tenant\Bursary\BursaryPaymentTransaction;
use App\Tenant\Classes;
use App\Tenant\Guardian;
use App\Tenant\Programme;
use App\Tenant\SessionTerm;
use App\Tenant\Student;
use App\Tenant\StudentRegistration;
use App\Tenant\SubSchool;
use App\Tenant\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;

class AdmissionProcessingController extends Controller
{
    private $subschid;

    public function __construct()
    {
        $this->subschid = Cookie::get('current_sub_school');
    }

    // function to render admission-processing index page
    public function adm_process_index()
    {
        return Inertia::render('App/Admission/Admin/AdmissionProcessing/Index');
    }

    //  function to render application form processing page
    public function process_form(Request $request, $name, $id)
    {

        //  query to get the application details of a single applicant and send it to the front end
        $application = DB::table('adm_prospectives as adm_prosp')
                        ->join('users as u', 'u.id', '=', 'adm_prosp.user_id')
                        ->join('adm_admission_batches as adm_batch', 'adm_batch.id', '=', 'adm_prosp.admission_batch_id')
                        ->join('adm_admissions as adm', 'adm.id', '=', 'adm_batch.admission_id')
                        ->join('programmes as p', 'p.id', '=', 'adm.programme_id')
                        ->join('sessions as s', 's.id', '=', 'adm.session_id')
                        ->join('studymodes as stmod', 'adm_prosp.study_mode_id', '=', 'stmod.id')
                        ->leftJoin('state_lgas as sl', 'u.lga_id', '=', 'sl.id')
                        ->leftJoin('states as st', 'sl.state_id', '=', 'st.id')
                        ->select('s.id as session_id', 'p.id as prog_id','p.prog_name', 's.sesname', 'u.fname', 'u.lname', 'u.mname','u.dob',
                                'u.image', 'u.sex', 'u.religion', 'adm_batch.admission_id as admission_id', 'adm_batch.id as batch_id',
                                'adm_batch.batchname', 'adm_batch.use_assessment', 'adm_batch.assessment_passmark', 'adm.programme_id','adm.session_id','adm.curriculum_id',
                                'stmod.id as study_id', 'adm.sub_school_id', 'st.id as state_id','st.stname', 'sl.id as lga_id', 'sl.lganame', 'adm_prosp.*')
                        ->where(['adm_prosp.user_id'=> $id, 'adm.sub_school_id' => $this->subschid])->get();

        $parent = DB::table('guardian_wards as gw')
                            ->join('guardians as g', 'g.user_id', '=', 'gw.guardian_user_id')
                            ->join('users as u', 'u.id', '=', 'gw.guardian_user_id')
                            ->select('u.lname', 'u.fname', 'u.mname', 'u.email', 'u.phone', 'u.address', 'g.occupation')
                            ->where('gw.ward_user_id', $id)->first();

        if($application[0]->user_id == $id){
            return Inertia::render('App/Admission/Admin/AdmissionProcessing/Partials/process-form', ['name' => $name, 'prospective' => $application[0], 'parent' => $parent]);
        }else{
            return Redirect::route('app.admission.process_admission')->with('success', 'Your changes are saved now.');
        }

    }

        //  function to render application form print
    public function print_form($id)
        {

            //  query to get the application details of a single applicant and send it to the front end
            $application = DB::table('adm_prospectives as adm_prosp')
                            ->join('users as u', 'u.id', '=', 'adm_prosp.user_id')
                            ->join('adm_admission_batches as adm_batch', 'adm_batch.id', '=', 'adm_prosp.admission_batch_id')
                            ->join('adm_admissions as adm', 'adm.id', '=', 'adm_batch.admission_id')
                            ->join('programmes as p', 'p.id', '=', 'adm.programme_id')
                            ->join('sessions as s', 's.id', '=', 'adm.session_id')
                            ->join('studymodes as stmod', 'adm_prosp.study_mode_id', '=', 'stmod.id')
                            ->join('classes as cl', 'adm_prosp.intending_class_id', '=', 'cl.id')
                            ->leftJoin('state_lgas as sl', 'u.lga_id', '=', 'sl.id')
                            ->leftJoin('states as st', 'sl.state_id', '=', 'st.id')
                            ->leftJoin('sub_schools as sub', 'adm.sub_school_id', '=' , 'sub.id')
                            ->select('s.id as session_id', 'p.id as prog_id','p.prog_name', 's.sesname', 'u.fname', 'u.lname', 'u.mname','u.dob',
                                    'u.image', 'u.sex', 'u.religion', 'adm_batch.admission_id as admission_id', 'adm_batch.id as batch_id',
                                    'adm_batch.batchname', 'adm_batch.use_assessment', 'adm.programme_id','adm.session_id','adm.curriculum_id',
                                    'stmod.id as study_id','stmod.studymode_name', 'adm.sub_school_id', 'st.id as state_id','st.stname', 'sl.id as lga_id', 'sl.lganame','sub.sub_sch_name' ,
                                    'sub.sub_sch_phone', 'sub.sub_sch_address', 'cl.class_name', 'cl.id as class_id', 'sub.image as subimg','adm_prosp.*')
                            ->where(['adm_prosp.user_id'=> $id, 'adm.sub_school_id' => $this->subschid])->first();

            $parent = DB::table('guardian_wards as gw')
                                ->join('guardians as g', 'g.user_id', '=', 'gw.guardian_user_id')
                                ->join('users as u', 'u.id', '=', 'gw.guardian_user_id')
                                ->select('u.lname', 'u.fname', 'u.mname', 'u.email', 'u.phone', 'u.address', 'g.occupation')
                                ->where('gw.ward_user_id', $id)->first();


            return Inertia::render('App/Admission/Admin/AdmissionProcessing/Partials/print-form', ['prospective' => $application, 'parent' => $parent]);

        }

    //  function to fetch all applications
    public function get_all_applications(Request $request)
    {
        //  get applications and store in variable
        $applications = DB::table('adm_prospectives as adm_prosp')
                        ->join('users as u', 'u.id', '=', 'adm_prosp.user_id')
                        ->join('adm_admission_batches as adm_batch', 'adm_batch.id', '=', 'adm_prosp.admission_batch_id')
                        ->join('adm_admissions as adm', 'adm.id', '=', 'adm_batch.admission_id')
                        ->join('programmes as p', 'p.id', '=', 'adm.programme_id')
                        ->join('sessions as s', 's.id', '=', 'adm.session_id')
                        ->select('s.id as session_id', 'p.id as prog_id','p.prog_name', 's.sesname', 'u.fname', 'u.lname', 'u.mname',
                                'adm_batch.admission_id as admission_id', 'adm_batch.id as batch_id', 'adm_batch.batchname',
                                'adm_batch.use_assessment', 'adm.programme_id','adm.session_id','adm.curriculum_id',
                                'adm.sub_school_id', 'adm_prosp.*', 'adm_prosp.study_mode_id as study_id')
                        ->where('adm.sub_school_id', $this->subschid);

        //  search applications by filters
        if ($request->has('filters')) {
            if (!is_null($request->input('filters.appBatchId'))) {
                $applications->where('adm_prosp.admission_batch_id', $request->input('filters.appBatchId'));
            }
            if (!is_null($request->input('filters.search'))) {
                $searchData = $request->input('filters.search');
                $applications->where('u.lname', 'like', "%{$searchData}%")
                        ->orWhere('u.fname', 'like', "%{$searchData}%")
                        ->orWhere('u.mname', 'like', "%{$searchData}%");
            }
        }

        $app =  $applications->orderBy('adm_prosp.admission_batch_id', 'ASC')
                        ->orderBy('u.lname', 'ASC')
                        ->orderBy('u.fname', 'ASC')
                        ->paginate(20);

        foreach ($app as $key => $value) {
            $trans = DB::table('adm_prospectives as adm_prosp')
                ->join('adm_admission_batches as adm_batch', 'adm_batch.id', '=', 'adm_prosp.admission_batch_id')
                ->join('adm_pay_schedules as adm_sch', 'adm_sch.admission_batch_id', 'adm_batch.id')
                ->join('bursary_schedules as bs', 'bs.id', 'adm_sch.payment_schedule_id')
                ->join('bursary_payment_transactions as bpt', 'bpt.bursary_schedule_id', 'adm_sch.payment_schedule_id')
                ->select('bpt.*')
                ->where(['adm_prosp.user_id' => $value->user_id, 'bs.bursary_payment_name_id' => 1,
                        'bpt.user_id' => $value->user_id, 'bpt.status' => 'APPROVED'])->get();

            $app[$key]->transactions = $trans;
        }

        return $app;
    }

    //  function to get admission application statistics
    public function get_app_stat(Request $request)
    {
        $total_applications = Prospective::select('*');
        $admitted = Prospective::where(['admission_status' => 'admitted', 'sub_school_id' => $this->subschid]);
        $pending =  Prospective::where(['admission_status' => 'pending', 'sub_school_id' => $this->subschid]);
        $declined = Prospective::where(['admission_status' =>'declined', 'sub_school_id' => $this->subschid]);

        //  search applications by filters
        if ($request->has('filters')) {
            if (!is_null($request->input('filters.appBatchId'))) {
                $total_applications->where('admission_batch_id', $request->input('filters.appBatchId'));
                $admitted->where('admission_batch_id', $request->input('filters.appBatchId'));
                $pending->where('admission_batch_id', $request->input('filters.appBatchId'));
                $declined->where('admission_batch_id', $request->input('filters.appBatchId'));
            }
        }

        //  store the count stats in a data array to be passed to the frontend
        $data = [
            'applications' => $total_applications->count(),
            'admitted' => $admitted->count(),
            'pending' => $pending->count(),
            'declined' => $declined->count()
        ];

        return response()->json(['data' => $data], 200);

    }

    //  function to automatically admit applicants
    public function auto_admit_applicants(Request $request)
    {
        $subschoolname = SubSchool::where('id', $this->subschid)->first()->sub_sch_name;          //  get subschool name

        //  loop through the array of data from front end
        foreach($request->input('data') as $key => $value){

            //  check if the batch is set to require entrance exam
            if ($value['use_assessment'] == 'yes'){

                //  query admission batch table to get the expected passmark for entrance exam
                $exam_score = AdmissionBatch::join('adm_admissions as adm', 'adm_admission_batches.admission_id', '=', 'adm.id')
                            ->where(['adm_admission_batches.id'=> $value['batch_id'], 'adm.sub_school_id' => $this->subschid])
                            ->first()->assessment_passmark;

                //  fetch the content of the admission prospective table for update
                $prospective = Prospective::where([
                    'user_id' => $value['user_id'],
                    'admission_batch_id' => $value['batch_id'],
                    'sub_school_id' => $this->subschid
                ])->first();

                //  check if each applicants score is greater than or equal to expected passmark
                if ($value['entrance_exam_score'] >= $exam_score){

                    //  if true, change the admission status of each applicants to 'admitted' and update their admitted class column
                    $auto_admission = $prospective->update([
                        'admission_status' => 'admitted',
                        'admitted_class_id' => $prospective->intending_class_id,
                        'treated_by' => Auth::user()->id
                    ]);
                }else {
                    $auto_admission = $prospective->update([
                        'admission_status' => 'declined',
                        'treated_by' => Auth::user()->id
                    ]);
                }
            }

            //  log all activities during auto-admission
            activity()
            ->withProperties([
                'Session' => $value['sesname'],
                'Programme' => $value['prog_name'],
                'Batch' => $value['batchname'],
                'status' => $prospective->admission_status,
                'Treated By' => Auth::user()->id,
            ])
            ->log(
                'Performed Auto-admission at '. $subschoolname. ' for '.
                $value['sesname'].' - '.$value['prog_name'].' ('.$value['batchname'].')'.'admission'
            );
        }
        return true;
    }


    public function reset_admission_offer(Request $request)
    {

        // dd($request->all());
        $user = Auth::user();
        // dd($user);

        $reset_adm_status= Prospective::where('form_number', $request->id)->update([
                'accept_admission_offer' => $request->status
            ]);

                activity()
                // ->performedOn($reset_adm_status)
                ->withProperties([
                    'first name' => $request->fname, 'last name' => $request->lname,
                    'middle name' => $request->mname, 'session name' => $request->sesname,
                    'prog name' => $request->prog_name, 'batch name' => $request->batchname,
                ])
                ->log(' reset admission status for ' . $request->fname .' '. $request->mname .' '. $request->lname . ' for ' . $request->sesname .' '.
                 $request->prog_name .' '. $request->batchname );

                return response()->json(['success' => 'Admission Status Reset Successfully'], 280);

    }


    //  function to update application form details
    public function update_app_form(Request $request)
    {
        $user = User::where('id', $request->input('user_id'))->first();     //  get user details for update
        $prospective_student = Prospective::where('user_id', $request->input('user_id'))->first();  //  get prospective detail for update

        $users = User::where('id', $request->input('user_id'))->first();
        $prospective_students = Prospective::where('user_id', $request->input('user_id'))->first();

        // $old_intended_class = Classes::where('id', $prospective_student->intending_class_id)->first()->class_name;
        // $new_intended_class = Classes::where('id', $request->input('intending_class_id'))->first()->class_name;


        // get current sub-school Id
        $subschid = Cookie::get('current_sub_school');
        $subschoolname = SubSchool::where('id', $subschid)->first()->sub_sch_name;

        $old_lga = DB::table('state_lgas as sl')
                        ->join('states as s', 'sl.state_id', '=', 's.id')
                        ->select('s.stname', 'sl.lganame')
                        ->where('sl.id', $users->lga_id)->get();

        if(intVal(count($old_lga)) == 0){
            $old_lga = null;
        }

        if ($request->input('lga_id') != ''){
            //$lga = StateLga::where('id', $request->input('lga_id'))->first()->lganame;

            $new_lga = DB::table('state_lgas as sl')
                        ->join('states as s', 'sl.state_id', '=', 's.id')
                        ->select('s.stname', 'sl.lganame')
                        ->where('sl.id', $request->input('lga_id'))->get();

        }else {
            $new_lga = null;
        }

        // store updated application details record into database
        $user->fname = $request->input('fname');
        $user->lname = $request->input('lname');
        $user->mname = $request->input('mname');
        $request->input('sex') == '' ? '' : $user->sex = $request->input('sex');
        $request->input('dob') == '' ? '' : $user->dob = $request->input('dob');
        $user->lga_id = $request->input('lga_id');
        $request->input('religion') == '' ? '' : $user->religion = $request->input('religion');
        $request->input('study_mode_id') == '' ? '' : $prospective_student->study_mode_id = $request->input('study_mode_id');
        $prospective_student->prev_school_name = $request->input('prev_school_name');
        $prospective_student->prev_school_address = $request->input('prev_school_address');
        $prospective_student->admission_batch_id = $request->input('admission_batch_id');

        $user->save();
        $updated = $prospective_student->save();

        if($updated)
        {
            $old_adm_pay_schedule = AdmissionPaySchedule::where('admission_batch_id', $prospective_students->admission_batch_id)->get();
            $new_adm_pay_schedule = AdmissionPaySchedule::where('admission_batch_id', $request->input('admission_batch_id'))->get();

            foreach ($old_adm_pay_schedule as $key => $sch) {
                $bursary_transactions = BursaryPaymentTransaction::where(['bursary_schedule_id' => $sch->payment_schedule_id,
                                                                          'user_id' => $request->input('user_id')])->get();
                foreach ($bursary_transactions as $trans) {
                    $transaction = BursaryPaymentTransaction::where('id', $trans->id)->first();
                    if($new_adm_pay_schedule[$key]->payment_schedule_id){
                        $transaction->update([
                            'bursary_schedule_id' => $new_adm_pay_schedule[$key]->payment_schedule_id
                        ]);
                    }
                }
            }
        }

        //  log all activities for application form details update
        activity()
            ->withProperties([
                'Previous firstname' => $users->fname,'New firstname' => $request->input('fname'),
                'Previous lastname' => $users->lname,'New lastname' => $request->input('lname'),
                'Previous middlename' => $users->mname,'New middlename' => $request->input('mname'),
                'Previous sex' => $users->sex, 'New sex' => $request->input('sex'),
                'Previous D.O.B' => $users->dob,'New D.O.B' => $request->input('dob'),
                'Previous State' => $old_lga == null? '':$old_lga[0]->stname,'New State' => $new_lga == null ? '':$new_lga[0]->stname,
                'Previous lga' => $old_lga == null? '': $old_lga[0]->lganame,'New lga' => $new_lga ==   null ? '':$new_lga[0]->lganame,
                'Previous religion' => $users->religion,'New religion' => $request->input('religion'),
                //'Previous form number' => $prospective_students->form_number,'New form number' => $request->input('form_number'),
                //'Previous Intended class' => $old_intended_class,'New Intended class' => $new_intended_class,
                //'Previous entrance exam score' => $prospective_students->entrance_exam_score,'New entrance exam score' => $request->input('entrance_exam_score'),
                //'Previous admission status' => $prospective_students->admission_status,'New admission status' => $request->input('admission_status'),
                //'Previous form submit status' => $prospective_students->form_submit,'New form submit status' => $request->input('form_submit'),
                'Previous current School name' => $prospective_students->prev_school_name,'New current School name' => $request->input('prev_school_name'),
                'Previous current School address' => $prospective_students->prev_school_address,'New current School address' => $request->input('prev_school_address'),
            ])
            ->log(
                'Updated Application Form details '. $subschoolname. ' for '.
                $request->input('sesname').' - '.$request->input('prog_name').' ('.$request->input('batchname').')'.'admission'
            );

        return true;
    }

    //  function to admit/decline single application
    public function change_applicant_status(Request $request)
    {
        $subschoolname = SubSchool::where('id', $this->subschid)->first()->sub_sch_name;          //  get subschool name
        $prospective_student = Prospective::where('user_id', $request->input('data')['user_id'])->first();

        if($prospective_student->form_submit == 'no')
        {
            return response()->json(['status' => false, 'message' => 'Application form not completed'], 400);
        }

        $programme = $request->input('prog') == ''? '' : Programme::where('id', $request->input('prog'))->first()->prog_name;

        $prospective = DB::table('adm_prospectives as adm_prosp')
                        ->join('users as u', 'u.id', '=', 'adm_prosp.user_id')
                        ->join('adm_admission_batches as adm_batch', 'adm_batch.id', '=', 'adm_prosp.admission_batch_id')
                        ->join('adm_admissions as adm', 'adm.id', '=', 'adm_batch.admission_id')
                        ->join('programmes as p', 'p.id', '=', 'adm.programme_id')
                        ->join('sessions as s', 's.id', '=', 'adm.session_id')
                        ->select('s.id as session_id', 'p.id as prog_id','p.prog_name', 's.sesname', 'u.fname', 'u.lname', 'u.mname',
                                'adm_batch.admission_id as admission_id', 'adm_batch.id as batch_id', 'adm_batch.batchname',
                                'adm_batch.use_assessment', 'adm.programme_id','adm.session_id','adm.curriculum_id',
                                'adm.sub_school_id', 'adm_prosp.*')
                        ->where('adm.sub_school_id', $this->subschid)->get();


        //  update the admission status column in prospective table to either admitted or declined
        $prospective_student->update([
            'admission_status' => $request->input('status'),
            'treated_by' => Auth::user()->id,
            'date_treated' => date('Y-m-d h:i:s')
        ]);

        /**
            * if status is changed to admitted, update move student to student registration and student table in DB
            * and update the admitted class ID in prospective table
        */
        if ($prospective_student->admission_status == 'admitted'){
            //  update the admitted class Id column to the ID of selected class

            $prospective_student->admitted_class_id = $request->input('level');
            $prospective_student->admitted_programme_id = $request->input('prog');
            $prospective_student->admitted_class_description_id = $request->input('class');
            $prospective_student->admitted_session_term_id = $request->sessTermId;
            $prospective_student->save();
        }

        //  log all activities during status change
        activity()
        ->withProperties([
            'Applicant Name' => $prospective[0]->lname. '  '. $prospective[0]->fname. '  '.$prospective[0]->mname,
            'Previous Admission Status' => $prospective[0]->admission_status, 'New Admission Status' => $request->get('status'),
            'Class' => $request->input('classname'),
            'Programme' => $programme
        ])
        ->log('Changed Applicant\'s Admission status at '. $subschoolname. ' for '. $prospective[0]->sesname.' academic session');
    }
}
