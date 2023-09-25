<?php

namespace App\Http\Controllers\App\Admission\Setup;

use App\Http\Controllers\Controller;
use App\Tenant\Admission\Admission;
use App\Tenant\Admission\AdmissionBatch;
use App\Tenant\Admission\AdmissionPaySchedule;
use App\Tenant\Admission\Prospective;
use App\Tenant\Bursary\BursaryInstalment;
use App\Tenant\Bursary\BursaryPaymentCategory;
use App\Tenant\Bursary\BursaryPaymentName;
use App\Tenant\Bursary\BursarySchedule;
use App\Tenant\Curriculum;
use App\Tenant\Programme;
use App\Tenant\Session;
use App\Tenant\SessionTerm;
use App\Tenant\SubSchool;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;
use Stevebauman\Purify\Facades\Purify;

class AdmissionSetupController extends Controller
{
    private $subschid;

    public function __construct()
    {
        $this->subschid = Cookie::get('current_sub_school');
    }

    //  function to render the setup index page 
    public function setup_index()
    {
        return Inertia::render('App/Admission/Admin/Setup/Index');
    }

    //  function to render the WYSIWYG editor
    public function admision_editor(Request $request, $name, $id)
    {
        $adm_id = intval($id);

        $batch = DB::table('adm_admission_batches as adm_batch')
                ->join('adm_admissions as adm', 'adm.id', '=', 'adm_batch.admission_id')
                ->join('programmes as p', 'p.id', '=', 'adm.programme_id')
                ->join('sessions as s', 's.id', '=', 'adm.session_id')
                ->select('s.id as session_id', 'p.id as prog_id','s.sesname', 'p.prog_name', 'adm.status', 
                        'adm_batch.id as batch_id', 'adm_batch.batchname', 'adm.id', 'adm_batch.admission_letter', 'adm_batch.admission_instruction')
                ->where(['adm_batch.id'=>$adm_id, 'adm.sub_school_id' => $this->subschid])->first();

        $batchname = $batch->sesname.' - '.$batch->prog_name.' ('.$batch->batchname.') Admission';
        $content = '';

        if($name == 'admission-letter'){
            $content = $batch->admission_letter;
        }
        if($name == 'app-instruction'){
            $content = $batch->admission_instruction;
        }

        return Inertia::render('App/Admission/Admin/Setup/Partials/admission-editor', ['id' => $adm_id, 'type' => $name, 'name' => $batchname, 'contentField' => $content]);
    }

    //  function to show admission docs
    public function view_docs(Request $request, $name, $id)
    {                                               
        $adm_id = intval($id);                                                      //  get the aadmission batch ID
        $admission_batch = AdmissionBatch::where('id', $adm_id)->first();           //  get the particular admission batch details

        //  get admision batch to get the batchname to the frontend
        $batch = DB::table('adm_admission_batches as adm_batch')
                ->join('adm_admissions as adm', 'adm.id', '=', 'adm_batch.admission_id')
                ->join('programmes as p', 'p.id', '=', 'adm.programme_id')
                ->join('sessions as s', 's.id', '=', 'adm.session_id')
                ->select('s.id as session_id', 'p.id as prog_id','s.sesname', 'p.prog_name', 'adm.status', 
                        'adm_batch.id as batch_id', 'adm_batch.batchname', 'adm.id')
                ->where(['adm_batch.id'=>$adm_id, 'adm.sub_school_id' => $this->subschid])->first();

        $batchname = $batch->sesname.' - '.$batch->prog_name.' ('.$batch->batchname.') Admission';
        
        if($name == 'admission-letter'){
            $docs = $admission_batch->admission_letter;
        }

        if($name == 'app-instruction'){
            $docs = $admission_batch->admission_instruction;
        }

        return Inertia::render('App/Admission/Admin/Setup/Partials/view-docs', ['id' => $adm_id, 'type' => $name, 'data'=>$docs, 'name' => $batchname]);
    }

    //  function to get all admissions for a subschool
    public function get_all_admissions(Request $request)
    {

        //  get admissions and store in variable
        $all_admissions = DB::table('adm_admissions as adm')
                            ->join('programmes as p', 'p.id', '=', 'adm.programme_id')
                            ->join('sessions as s', 's.id', '=', 'adm.session_id')
                            ->select('s.id as session_id', 'p.id as prog_id','s.sesname', 'p.prog_name', 'adm.status', 'adm.id')
                            ->where('adm.sub_school_id', $this->subschid);

        //  search admissions by filters
        if ($request->has('filters')) {
            if (!is_null($request->input('filters.sessId'))) {
                $all_admissions->where('session_id', $request->input('filters.sessId'));
            }
            if (!is_null($request->input('filters.prog_id'))) {
                $all_admissions->where('programme_id', $request->input('filters.prog_id'));
            }
        }

        return $all_admissions->orderBy('s.sesname')->paginate(10);
    }

    //  function to create new admission
    public function create_admission(Request $request)
    {
        // admission creation form field validation
        $validatedData = $request->validate([
            'programme_id' => 'required',
            'session_id' => 'required|unique_with:adm_admissions, programme_id, sub_school_id',
            'status' => 'required'
        ]);
        
        // get active curriculum
        $active_curr = Curriculum::where(['status' => 'active', 'sub_school_id' => $this->subschid])->get();
    
        $active_curr_name = $active_curr[0]->curname;                                               // get curriculum name   
        $curriculum_id = $active_curr[0]->id;                                                      // get curriculum Id

        $subschoolname = SubSchool::where('id', $this->subschid)->first()->sub_sch_name;          //  get subschool name

        //  store form field values into admissions table in DB
        $new_admission = Admission::create([
            'programme_id' => $request->input('programme_id'),
            'session_id' => $request->input('session_id'),
            'curriculum_id' => $curriculum_id,
            'status' => $request->input('status'),
            'sub_school_id' => $this->subschid
        ]);

        $session = $request->input('sessionName');                                          //  variable to hold session name

        if ($new_admission){
            //  log all activities during creation
            activity()
            ->withProperties([
                'Session' => $session,
                'Active curriculum' => $active_curr_name,
                'Programme' => $request->input('progName'),
                'Status' => $request->input('status')
            ])
            ->log('Created a new Admission at '. $subschoolname. ' for '. $session.' academic session');
        }
        return $new_admission;
    }

    //  function to update admission details
    public function update_admission(Request $request)
    {
        // admission edit form field validation
        $validatedData = $request->validate([
            'prog_id' => 'required:adm_admissions, programme_id',
            'session_id' => 'required:adm_admissions',
            'status' => 'required:adm_admissions'
        ]);
        
        //  get the current admission details for updating
        $admission = Admission::where(['id'=> $request->input('id'), 'sub_school_id' => $this->subschid])->first();

        //  get the current admission details for activity logging
        $adm = Admission::where(['id'=> $request->input('id'), 'sub_school_id' => $this->subschid])->first();

        // get active curriculum
        $active_curr = Curriculum::where(['status' => 'active', 'sub_school_id' => $this->subschid])->get();
        $active_curr_name = $active_curr[0]->curname;                                               // get curriculum name   
        $subschoolname = SubSchool::where('id', $this->subschid)->first()->sub_sch_name;            //  get subschool name
        $old_prog = Programme::where('id', $adm->programme_id)->first()->prog_name;                 //  get previous programme from DB
        $new_prog = Programme::where('id', $request->input('prog_id'))->first()->prog_name;         //  get new programme from DB
        $old_session = Session::where('id', $adm->session_id)->first()->sesname;                    //  get previous session from DB
        $new_session = Session::where('id', $request->input('session_id'))->first()->sesname;       //  get new session from DB
       
        //  update selected record in DB
        $adm_updated = $admission->update([
            'programme_id' => $request->input('prog_id'),
            'session_id' => $request->input('session_id'),
            'status' => $request->input('adm_status')
        ]);

        if ($adm_updated) {
            //  log all activities during updating
            activity()
            ->withProperties([
                'Previous Session' => $old_session, 'New Session' => $new_session,
                'Active curriculum' => $active_curr_name,
                'Previous Programme' => $old_prog, 'New Programme' => $new_prog,
                'Previous Status' => $adm->status, 'New Status' => $request->input('status')
            ])
            ->log('Updated Admission details at '. $subschoolname. ' for '. $old_session.' academic session');
        }
        return $adm_updated;
    }

    //  function to change admission status
    public function change_admission_status(Request $request)
    {
        $admission = Admission::where('id', $request->get('id'))->first();                          //  get admission details from DB
        $adm = Admission::where('id', $request->get('id'))->first();
        $subschoolname = SubSchool::where('id', $this->subschid)->first()->sub_sch_name;            //  get subschool name
        $session = Session::where('id', $admission->session_id)->first()->sesname;                  //  get session from DB
        $change_status = $admission->update([
                            'status' => $request->get('status')
                        ]);
        if($change_status){
            //  log all activities during status change
            activity()
            ->withProperties([
                'Previous Status' => $adm->status, 'New Status' => $request->get('status')
            ])
            ->log('Changed Admission status at '. $subschoolname. ' for '. $session.' academic session');
        }
        
    }

    //  function to create admission batches
    public function create_adm_batch(Request $request)
    {
        // admission batches create form field validation
        $validatedData = $request->validate([
            'admissionId' => 'required:adm_admissions_batches, admission_id',
            'batchName' => 'required:adm_admissions_batches, batchname',
            'entranceExam' => 'required:adm_admissions_batches, use_assessment',
            'payCondition' => 'required:adm_admissions_batches, require_payment',
            'status'    =>  'required:adm_admissions_batches',
        ]);

        $subschoolname = SubSchool::where('id', $this->subschid)->first()->sub_sch_name;          //  get subschool name

        //  store form data into admission batches table in DB
        $create_batches = AdmissionBatch::create([
            'admission_id' => $request->input('admissionId'),
            'batchname' => $request->input('batchName'), 
            'use_assessment' => $request->input('entranceExam'), 
            'require_payment' => $request->input('payCondition'),
            'assessment_passmark' => $request->input('passMark'), 
            'status' => $request->input('status'), 
            'penalty_fee' => $request->input('penaltyAmount'), 
        ]);

        if ($create_batches){
            //  check if application requires payment and application fee is set
            if ($request->input('appAmount') != ''){
                $class = DB::table('program_class as pc')
                            ->where('pc.program_id', $request->input('progId'))->first();                  //  get class

                //// Check if session term exists
                $sess_term = SessionTerm::where(['session_id' => $request->input('sessionId') ,
                                                  'term_id' => 1 ,
                                                  'sub_school_id' => $this->subschid])->first();
                if($sess_term == null) {

                    $sess_term = SessionTerm::create([
                        'session_id' => $request->input('sessionId') ,
                        'term_id' => 1 , 'status' =>'inactive' , 
                        'sub_school_id' => $this->subschid 
                    ]);
                }    
                //  get session-term ID
                
                $bursary_cat_id = BursaryPaymentCategory::where('code', 'new')->first()->id;               //  get bursary category ID

                $bursary_instalment_id = BursaryInstalment::where('code', 100)->first()->id;               //  get bursary instalment ID

                $bursary_app_pay_id = BursaryPaymentName::where('code', 'application_fee')->first()->id;   //   get bursary payment ID for application fee

                $bursary_acceptance_pay_id = BursaryPaymentName::where('code', 'acceptance_fee')->first()->id;  //   get bursary payment ID for acceptance fee

                $penalty = $request->input('penaltyAmount') == '' ? 0 : intVal($request->input('penaltyAmount'));   //   get penalty amount and set to 0 if null

                $amount = $penalty + intVal($request->input('appAmount'));      //  add penalty amount to application fee to get total

                //  store application fee details in bursary pay schedule table 
                $bursary_schedule = BursarySchedule::create([
                    'sub_school_id' => $this->subschid,
                    'class_id' => $class->class_id,
                    'session_term_id' => $sess_term->id,
                    'bursary_payment_category_id' => $bursary_cat_id,
                    'bursary_instalment_id' => $bursary_instalment_id,
                    'bursary_payment_name_id' => $bursary_app_pay_id,
                    'amount' => $amount 
                ]);

                //  if successfully stored in bursary schedule, move bursary schedule ID to admission payment schedule table
                if($bursary_schedule){
                    $admission_schedule = AdmissionPaySchedule::create([
                        'payment_schedule_id' => $bursary_schedule->id,
                        'admission_batch_id' => $create_batches->id,
                        'pay_stage' => '0'
                    ]);
                }
            }

            //  check if acceptance fee amount is set
            if($request->input('acceptanceAmount') != ''){
                //  store acceptance fee amount into bursary pay schedule table
                $bursary_schedule = BursarySchedule::create([
                    'sub_school_id' => $this->subschid,
                    'class_id' => $class->class_id,
                    'session_term_id' => $sess_term->id,
                    'bursary_payment_category_id' => $bursary_cat_id,
                    'bursary_instalment_id' => $bursary_instalment_id,
                    'bursary_payment_name_id' => $bursary_acceptance_pay_id,
                    'amount' => $request->input('acceptanceAmount') 
                ]);
                
                //  if successful, copy bursary pay schedule ID to admission pay schedule table
                if($bursary_schedule){
                    $admission_schedule = AdmissionPaySchedule::create([
                        'payment_schedule_id' => $bursary_schedule->id,
                        'admission_batch_id' => $create_batches->id,
                        'pay_stage' => '1'
                    ]);
                }
            }

            //  log all activities during creation
            activity()
            ->withProperties([
                'Admission' => $request->input('sessionName'). ' - '.$request->input('progName'),
                'batchname' => $request->input('batchName'), 
                'Entrance Exam' => $request->input('entranceExam'), 
                'Application Payment' => $request->input('payCondition'),
                'Exam pass mark' => $request->input('passMark'), 
                'status' => $request->input('status'), 
                'Penalty Fee amount' => $request->input('penaltyAmount'),
            ])
            ->log('Created a new Admission Batch at '. $subschoolname. ' for '. $request->input('sessionName').' academic session');
        }
        return $create_batches;
    }

    //  function to fetch all admission batches
    public function get_all_adm_batches()
    {
        $all_adm_batches = DB::table('adm_admission_batches as adm_batch')
                            ->join('adm_admissions as adm', 'adm.id', '=', 'adm_batch.admission_id')
                            ->join('programmes as p', 'p.id', '=', 'adm.programme_id')
                            ->join('sessions as s', 's.id', '=', 'adm.session_id')
                            ->select('s.id as session_id', 'p.id as prog_id','s.sesname', 'p.prog_name', 'adm.status', 
                                    'adm_batch.id as batch_id', 'adm_batch.batchname', 'adm.id')
                            ->where('adm.sub_school_id', $this->subschid);
                            

        return $all_adm_batches->get();
    }

    //  function to fetch all batches for a selected admission
    public function get_adm_batches(Request $request)
    {

        // dd($request);
        
        $adm_batches = DB::table('adm_admission_batches as adm_batch')
                            ->leftJoin('adm_admissions as adm', 'adm.id', '=', 'adm_batch.admission_id')
                            
                            ->leftJoin('adm_pay_schedules as adms', function($join) {
                                $join->on('adms.admission_batch_id', '=', 'adm_batch.id');
                                $join->where('adms.pay_stage', 1);
                            })
                            ->leftJoin('bursary_schedules as bs', 'bs.id', '=', 'adms.payment_schedule_id')
                            ->leftJoin('bursary_payment_names as bpn', 'bpn.id', 'bs.bursary_payment_name_id')
                            
                            ->leftJoin('adm_pay_schedules as admps', function($join) {
                                $join->on('admps.admission_batch_id', '=', 'adm_batch.id');
                                $join->where('admps.pay_stage', 2);
                            })
                            ->leftJoin('bursary_schedules as bsch', 'bsch.id', '=', 'admps.payment_schedule_id')
                            ->leftJoin('bursary_payment_names as bpns', 'bpns.id', 'bs.bursary_payment_name_id')

                  
                            ->select('adm_batch.*', 'adm_batch.id as admission_batch_id','adm_batch.status as adm_status','bs.id as bs_id',
                             'bsch.id as bsch_id', 'bs.amount as applicationAmount', 'bpn.*', 'bsch.amount as acceptanceAmount','bpns.*')
                            ->where(['adm.sub_school_id' => $this->subschid, 'adm_batch.admission_id' => $request->input('admId'),
                            // 'bs.bursary_payment_name_id' => 'Application Fee', 'bsch.bursary_payment_name_id' => 'Acceptance Fee'
                             ]);

        return $adm_batches->get();
    }

    public function get_adm_by_session($sesid) {
        
        $admission = Admission::with('programmes')->where(['session_id' => $sesid , 'sub_school_id' => $this->subschid])->get();

         return $admission;
    }
    //  function to update admission batch sdetails
    public function edit_adm_batch(Request $request)
    {

        // dd($request);
        $subschoolname = SubSchool::where('id', $this->subschid)->first()->sub_sch_name;          //  get subschool name 

        // admission batches update form field validation
        // $validatedData = $request->validate([
        //     'admission_id' => 'required:adm_admissions_batches',
        //     'batchname' => 'required:adm_admissions_batches',
        //     'use_assessment' => 'required:adm_admissions_batches',
        //     'require_payment' => 'required:adm_admissions_batches',
        //     'status'    =>  'required:adm_admissions_batches',
        // ]);
        
        //  get admission batch detail for update
        // $adm_batch = AdmissionBatch::where('id', $request->input('id'))->first();

        //  get admission batch detail for logging
        $admission_batch = DB::table('adm_admission_batches as adm_batch')
                                ->join('adm_admissions as adm', 'adm.id', '=', 'adm_batch.admission_id')
                                ->join('programmes as p', 'p.id', '=', 'adm.programme_id')
                                ->join('sessions as s', 's.id', '=', 'adm.session_id')
                                ->select('p.prog_name', 's.sesname', 'adm_batch.admission_id as id', 'adm_batch.batchname',
                                        'adm_batch.use_assessment', 'adm_batch.assessment_id', 'adm_batch.assessment_passmark','adm_batch.require_payment',
                                        'adm_batch.penalty_fee', 'adm_batch.status',
                                        'adm.programme_id','adm.session_id','adm.curriculum_id', 'adm.sub_school_id')
                                ->where(['adm_batch.id'=> $request->input('id'), 'adm.sub_school_id' => $this->subschid])->get();

        //  update admission batch details in DB
        $update_adm_batch = AdmissionBatch::where('id', $request->admission_batch_id)->update([
            //'admission_id' => $request->input('admission_id'),
            'batchname' => $request->input('batchname'), 
            'use_assessment' => $request->input('use_assessment'), 
            'require_payment' => $request->input('require_payment'),
            'assessment_passmark' => $request->input('assessment_passmark'), 
            'status' => $request->input('adm_status'), 
            'penalty_fee' => $request->input('penalty_fee'), 
            
        ]); 

        $bursary_app_schedule = BursarySchedule::where('id', $request->input('bs_id'))->update([
            'amount' => $request->applicationAmount
        ]);

        $bursary_app_schedule = BursarySchedule::where('id', $request->input('bsch_id'))->update([
            'amount' => $request->acceptanceAmount
        ]);
        

            // dd($update_bursary_schedule);

            
        //     $bursary_accept_schedule = BursarySchedule::where('id', $request->input('bsch_id'))->first();

        // $update_bursary_schedule = $bursary_accept_schedule->update([
        //     'bursary_payment_name_id'=>$request->input('amount')
        // ]);

        if ($update_adm_batch){
            //  log all activities during update
            activity()
            ->withProperties([
                'Admission' => $admission_batch[0]->sesname. ' - '.$admission_batch[0]->prog_name,
                'Previous Batchname'=> $admission_batch[0]->batchname,'New Batchname' => $request->input('batchname'), 
                'Previous Entrance Exam' => $admission_batch[0]->use_assessment, 'New Entrance Exam' => $request->input('use_assessment'), 
                'Previous Application Payment' => $admission_batch[0]->require_payment, 'New Application Payment' => $request->input('require_payment'),
                'Previous Exam Passmark' => $admission_batch[0]->assessment_passmark, 'New Exam Passmark' => $request->input('assessment_passmark'), 
                'Previous Status' => $admission_batch[0]->status, 'New status' => $request->input('status'), 
                'Previous penalty Fee amount' => $admission_batch[0]->penalty_fee, 'New Penalty Fee amount' => $request->input('penalty_fee') 
            ])
            ->log('Updated an Admission Batch details at '. $subschoolname. ' for '. $admission_batch[0]->sesname.' academic session');
        }
        return $admission_batch;
    }

    //  function to change admission batch status
    public function change_adm_batch_status(Request $request)
    {
        $subschoolname = SubSchool::where('id', $this->subschid)->first()->sub_sch_name;          //  get subschool name 

        //  get admission batch detail for update
        $adm_batch = AdmissionBatch::where('id', $request->get('id'))->first();

        //  get admission batch detail for logging
        $admission_batch = DB::table('adm_admission_batches as adm_batch')
                                ->join('adm_admissions as adm', 'adm.id', '=', 'adm_batch.admission_id')
                                ->join('programmes as p', 'p.id', '=', 'adm.programme_id')
                                ->join('sessions as s', 's.id', '=', 'adm.session_id')
                                ->select('p.prog_name', 's.sesname', 'adm_batch.admission_id as id', 'adm_batch.batchname',
                                'adm_batch.use_assessment', 'adm_batch.assessment_id', 'adm_batch.assessment_passmark','adm_batch.require_payment',
                                'adm_batch.penalty_fee', 'adm_batch.status',
                                'adm.programme_id','adm.session_id','adm.curriculum_id', 'adm.sub_school_id')
                                ->where(['adm_batch.id'=> $request->get('id'), 'adm.sub_school_id' => $this->subschid])->get();
        
        //  update stautus in admission batch table in DB
        $change_batch_status = $adm_batch->update([
                                    'status' => $request->get('status')
                                ]);
        
        if ($change_batch_status){
            //  log all activities during status change
            activity()
            ->withProperties([
                'Previous Status' => $admission_batch[0]->status, 'New Status' => $request->get('status')
            ])
            ->log('Changed Admission Batch status at '. $subschoolname. ' for '. $admission_batch[0]->sesname.' academic session');
        }
        return $admission_batch;
    }

    //  function to save admission documents (admission letter & app instructions) into admission batch table
    public function save_adm_docs(Request $request)
    {
        $subschoolname = SubSchool::where('id', $this->subschid)->first()->sub_sch_name;          //  get subschool name 

        //  get particular admission batch details from DB for update
        $adm_batch = AdmissionBatch::where('id', $request->input('id'))->first();

        //  get admission batch detail for logging
        $admission_batch = DB::table('adm_admission_batches as adm_batch')
                                ->join('adm_admissions as adm', 'adm.id', '=', 'adm_batch.admission_id')
                                ->join('programmes as p', 'p.id', '=', 'adm.programme_id')
                                ->join('sessions as s', 's.id', '=', 'adm.session_id')
                                ->select('p.prog_name', 's.sesname', 'adm_batch.admission_id as id', 'adm_batch.batchname',
                                'adm_batch.use_assessment', 'adm_batch.assessment_id', 'adm_batch.assessment_passmark','adm_batch.require_payment',
                                'adm_batch.penalty_fee', 'adm_batch.status',
                                'adm.programme_id','adm.session_id','adm.curriculum_id', 'adm.sub_school_id')
                                ->where(['adm_batch.id'=> $request->input('id'), 'adm.sub_school_id' => $this->subschid])->get();

        //  check if the editor isnt sending an empty data
        if($request->input('data') != ''){

            if($request->input('type') == 'admission-letter'){
                $name = 'Admission Letter';
                
                $adm_docs = $adm_batch->update([
                    'admission_letter' => $request->input('data')
                ]);
            }

            if($request->input('type') == 'app-instruction'){
                $name = 'Application Instruction';
                $adm_docs = $adm_batch->update([
                    'admission_instruction' => $request->input('data')
                ]);
            }

            if($adm_docs){
               //  log all activities for admission documents creation
                activity()
                ->log('Updated '.$name.' content at '. $subschoolname. ' for '. $admission_batch[0]->sesname.' academic session'); 
            }
        }
        return $admission_batch;
    }

    public function studentInfo(Request $request){
        // dd($request->all());
        $prospective = Prospective::join('users', 'users.id', '=', 'adm_prospectives.user_id')
                                    ->join('adm_admission_batches as aab', 'aab.id', '=', 'adm_prospectives.admission_batch_id')
                                    ->join('adm_admissions as aa', 'aa.id', '=', 'aab.admission_id')
                                    ->join('sessions', 'sessions.id', '=', 'aa.session_id')
                                    ->where('form_number', "$request->formno")
                                    ->select('admission_status', 'lname', 'mname', 'fname', 'batchname', 'sesname')->first();
        return response()->json(['prospective'=>$prospective], 200);
    }

   
}
