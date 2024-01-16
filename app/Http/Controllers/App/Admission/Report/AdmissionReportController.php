<?php

namespace App\Http\Controllers\App\Admission\Report;

use App\Http\Controllers\Controller;
use App\Tenant\Programme;
use Illuminate\Http\Request;
use App\Tenant\Admission\Prospective;
use App\Tenant\CourseRegistration;
use App\Tenant\ProgrammeSubject;
use App\Tenant\Result\Result;
use App\Tenant\Session;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use App\Tenant\SessionTerm;
use App\Tenant\Term;
use Inertia\Inertia;

class AdmissionReportController extends Controller
{
    private $subschool_id;

    public function __construct()
    {
        $this->subschool_id = Cookie::get('current_sub_school');
    }
    //  function to render admission-report index page
    public function index()
    {
        return Inertia::render('App/Admission/Admin/AdmissionReport/Index');
    }

    public function admission_list(Request $request) {

        $list = Prospective::join('users as u', 'u.id' , '=' , 'adm_prospectives.user_id')
                             ->join('adm_admission_batches as bh' ,'bh.id' , '=' , 'adm_prospectives.admission_batch_id')
                             ->join('adm_admissions as adm', 'bh.admission_id' , '=' , 'adm.id')
                             ->join('class_descriptions as cd' , 'adm_prospectives.admitted_class_description_id' , '=' , 'cd.id')
                             ->join('program_class as pc', 'pc.id', 'cd.program_class_id')
                             ->join('classes as cl' , 'cl.id' , '=' , 'pc.class_id')
                             ->join('programmes as pg' , 'pg.id' , '=' , 'adm_prospectives.admitted_programme_id')
                             ->where(['adm_prospectives.admission_status' => 'admitted', 
                                      'adm.sub_school_id' => $this->subschool_id]);

        

        if ($request->has('filters')) {

            if (!is_null($request->input('filters.session_id'))) {
                $list->where('adm.session_id', $request->input('filters.session_id'));
             }

             if (!is_null($request->input('filters.admission_id'))) {
                $list->where('adm.id', $request->input('filters.admission_id'));
             }

             if (!is_null($request->input('filters.search'))) {
                $searchData = $request->input('filters.search');
                $list->where('u.lname', 'like', "%{$searchData}%")
                        ->orWhere('u.fname', 'like', "%{$searchData}%")
                        ->orWhere('u.mname', 'like', "%{$searchData}%");
             }
        }

        return $list->orderBy('lname')->paginate(10);
    }

    public function admission_list_all(Request $request) {

        $list = Prospective::join('users as u', 'u.id' , '=' , 'adm_prospectives.user_id')
                             ->join('adm_admission_batches as bh' ,'bh.id' , '=' , 'adm_prospectives.admission_batch_id')
                             ->join('adm_admissions as adm', 'bh.admission_id' , '=' , 'adm.id')
                             ->join('class_descriptions as cd' , 'adm_prospectives.admitted_class_description_id' , '=' , 'cd.id')
                             ->join('program_class as pc', 'pc.id', 'cd.program_class_id')
                             ->join('classes as cl' , 'cl.id' , '=' , 'pc.class_id')
                             ->join('programmes as pg' , 'pg.id' , '=' , 'adm_prospectives.admitted_programme_id')
                             ->where(['adm_prospectives.admission_status' => 'admitted', 
                                      'adm.sub_school_id' => $this->subschool_id]);

        return $list->orderBy('lname')->get();
    }
    
    //  function to get counts to be shown on overview table
    public function show_count(Request $request)
    {
        $sess_term = getActiveTerm($this->subschool_id);
        $active_session_id = $sess_term->session->id;
        $selects = array(
            "COUNT(pro.user_id) as application",
            "SUM(pro.admission_status = 'admitted') as admitted ", 
            "SUM(pro.form_submit = 'yes') as formsubmit ", 
            "SUM(pro.accept_admission_offer = 'yes') as accepted",
            "p.prog_name"
        ); 

        $admission = DB::table('adm_prospectives as pro')
                        ->join('adm_admission_batches as adm_batch', 'adm_batch.id', '=', 'pro.admission_batch_id')
                        ->join('adm_admissions as adm', 'adm.id', '=', 'adm_batch.admission_id')
                        ->join('programmes as p', 'p.id', '=', 'adm.programme_id')
                        ->selectRaw(implode(',', $selects))
                        ->groupByRaw('p.prog_name with ROLLUP')
                        ->where(['adm.sub_school_id' => $this->subschool_id,'adm.session_id' => $active_session_id])
                        ->get();


        //  search applications by filters
        if ($request->has('filters')) {
            if (!is_null($request->input('filters.sessId'))) {
                $admission = DB::table('adm_prospectives as pro')
                                ->join('adm_admission_batches as adm_batch', 'adm_batch.id', '=', 'pro.admission_batch_id')
                                ->join('adm_admissions as adm', 'adm.id', '=', 'adm_batch.admission_id')
                                ->join('programmes as p', 'p.id', '=', 'adm.programme_id')
                                ->selectRaw(implode(',', $selects))
                                ->groupByRaw('p.prog_name with ROLLUP')
                                ->where(['adm.sub_school_id' => $this->subschool_id,'adm.session_id' => $request->input('filters.sessId')])
                                ->get();
            }
        }

        return response()->json($admission);   
    }

    //  method to get admitted class count by session for display on pie chart
    public function show_class_count(Request $request)
    {
        $sess_term = getActiveTerm($this->subschool_id);
        $active_session_id = $sess_term->session->id;

        $selects = array(
            "COUNT(pro.user_id) as enrol_class",
            "c.class_name"
        ); 

        $classes = DB::table('adm_prospectives as pro')
                        ->join('adm_admission_batches as adm_batch', 'adm_batch.id', '=', 'pro.admission_batch_id')
                        ->join('adm_admissions as adm', 'adm.id', '=', 'adm_batch.admission_id')
                        ->leftJoin('classes as c', 'c.id', '=', 'pro.admitted_class_id')
                        ->selectRaw(implode(',', $selects))
                        ->groupByRaw('c.class_name')
                        ->where(['adm.sub_school_id' => $this->subschool_id,'adm.session_id' => $active_session_id, 'pro.admission_status' =>'admitted'])
                        ->get()->toArray();

                        //  search applications by filters
        if ($request->has('filters')) {
            if (!is_null($request->input('filters.sessId'))) {
                $classes = DB::table('adm_prospectives as pro')
                                ->join('adm_admission_batches as adm_batch', 'adm_batch.id', '=', 'pro.admission_batch_id')
                                ->join('adm_admissions as adm', 'adm.id', '=', 'adm_batch.admission_id')
                                ->leftJoin('classes as c', 'c.id', '=', 'pro.admitted_class_id')
                                ->selectRaw(implode(',', $selects))
                                ->groupByRaw('c.class_name')
                                ->where(['adm.sub_school_id' => $this->subschool_id,'adm.session_id' => $request->input('filters.sessId'), 'pro.admission_status' =>'admitted'])
                                ->get()->toArray();
            }
        }        

        $class = [];
        $enrol = [];
        foreach ($classes as $key => $cl) {
            array_push($class, $cl->class_name);
            array_push($enrol, $cl->enrol_class);
        }

        return response()->json(['class' => $class, 'enrol' => $enrol]);
    }

    //  method to get admitted class count by session for display on pie chart
    public function show_count_all(Request $request)
    {
        $sess_term = getActiveTerm($this->subschool_id);
        $active_session_id = $sess_term->session->id;

        $selects = array(
            "COUNT(pro.user_id) as enrol_class",
            "SUM(u.sex = 'male') as male", 
            "SUM(u.sex = 'female') as female ",
            "c.class_name"
        ); 

        $classes = DB::table('adm_prospectives as pro')
                        ->join('adm_admission_batches as adm_batch', 'adm_batch.id', '=', 'pro.admission_batch_id')
                        ->join('adm_admissions as adm', 'adm.id', '=', 'adm_batch.admission_id')
                        ->join('users as u', 'u.id', '=', 'pro.user_id')
                        ->leftJoin('classes as c', 'c.id', '=', 'pro.admitted_class_id')
                        ->selectRaw(implode(',', $selects))
                        ->groupByRaw('c.class_name')
                        ->where(['adm.sub_school_id' => $this->subschool_id, 'adm.session_id' =>$active_session_id, 'pro.admission_status' =>'admitted'])
                        ->get()->toArray();

        if ($request->has('filters')) {
            if (!is_null($request->input('filters.sessId'))) {
                $classes = DB::table('adm_prospectives as pro')
                        ->join('adm_admission_batches as adm_batch', 'adm_batch.id', '=', 'pro.admission_batch_id')
                        ->join('adm_admissions as adm', 'adm.id', '=', 'adm_batch.admission_id')
                        ->join('users as u', 'u.id', '=', 'pro.user_id')
                        ->leftJoin('classes as c', 'c.id', '=', 'pro.admitted_class_id')
                        ->selectRaw(implode(',', $selects))
                        ->groupByRaw('c.class_name')
                        ->where(['adm.sub_school_id' => $this->subschool_id, 'adm.session_id' => $request->input('filters.sessId'), 'pro.admission_status' =>'admitted'])
                        ->get()->toArray();
            }
        }
        $class = [];
        $enrol = [];
        $male = [];
        $female = [];
        foreach ($classes as $key => $cl) {
            array_push($class, $cl->class_name);
            array_push($enrol, $cl->enrol_class);
            array_push($male, $cl->male);
            array_push($female, $cl->female);
        }

        return response()->json(['class' => $class, 'enrol' => $enrol, 'male'=>$male, 'female'=>$female]);
    }

    //  method to get admitted class count by session for display on dashboard
    public function dashboard(Request $request)
    {
        $sess_term = getActiveTerm($this->subschool_id);
        $active_session_id = $sess_term->session->id;
        $last_three_sessions = DB::table('sessions as s')
                                ->select('s.*')
                                ->orderby('s.created_at','desc')
                                ->limit(3)
                                ->get();
                                    
        $class = DB::table('classes as c')
                    ->join('divisions as d','d.id','c.division_id')
                    ->where('d.sub_school_id',$this->subschool_id);

        $classes = $class->orderBy('c.order','asc')->pluck('c.class_name')->toArray();

        $class_loop = $class->orderBy('c.order','asc')->select('c.id')->get();
        $sessions =$last_three_sessions->toArray();

        $first_adm = [];
        $second_adm = [];
        $third_adm = [];
        
        
        foreach ($class_loop as $key => $value) {
            if (array_key_exists(2, $sessions)) {
                $first_admission = DB::table('student_registrations as sr')
                                        ->join('class_descriptions as cd', 'cd.id', '=', 'sr.class_description_id')
                                        ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                                        ->leftJoin('classes as c', 'c.id', '=', 'pc.class_id')
                                        ->join('session_terms as st', 'st.id', '=', 'sr.session_term_id')
                                        ->join('sessions as s', 's.id', '=', 'st.session_id')
                                        ->where(['s.id'=>$sessions[2]->id, 'c.id'=>$value->id])
                                        ->count();

                $first_admission = round($first_admission / 3);

                $first_adm[] = $first_admission;
                
             }else {
                $first_adm[] = 0;
             }

             if (array_key_exists(1, $sessions)) {
                $second_admission = DB::table('student_registrations as sr')
                                        ->join('class_descriptions as cd', 'cd.id', '=', 'sr.class_description_id')
                                        ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                                        ->leftJoin('classes as c', 'c.id', '=', 'pc.class_id')
                                        ->join('session_terms as st', 'st.id', '=', 'sr.session_term_id')
                                        ->join('sessions as s', 's.id', '=', 'st.session_id')
                                        ->where(['s.id'=>$sessions[1]->id, 'c.id'=>$value->id])
                                        ->count();

                $second_admission = round($second_admission / 3);

                $second_adm[] = $second_admission;
                
             }else {
                $second_adm[] = 0;
             }

             if (array_key_exists(0, $sessions)) {
                $third_admission = DB::table('student_registrations as sr')
                                        ->join('class_descriptions as cd', 'cd.id', '=', 'sr.class_description_id')
                                        ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                                        ->leftJoin('classes as c', 'c.id', '=', 'pc.class_id')
                                        ->join('session_terms as st', 'st.id', '=', 'sr.session_term_id')
                                        ->join('sessions as s', 's.id', '=', 'st.session_id')
                                        ->where(['s.id'=>$sessions[0]->id, 'c.id'=>$value->id])
                                        ->count();

                $third_admission = round($third_admission / 3);

                $third_adm[] = $third_admission;

             }else {
                $third_adm[] = 0;
             }
        }

        return response()->json(['class' => $classes, 'first_adm' => $first_adm, 'second_adm'=>$second_adm, 'third_adm'=>$third_adm, 'last_three_sessions'=>$last_three_sessions]);
    }

     //  method to get admitted class count by session for display on dashboard
     public function studentPerformance(Request $request)
     {
        $allSessions = Session::all();

        $terms = Term::select('terms.*')->get();
        $all_ses_terms=[];
        $first = [];
        $second = [];
        $third = [];
        foreach($allSessions as $ses_id) {
            

            $ses_terms = SessionTerm::join('terms', 'terms.id', 'session_terms.term_id')
                                    ->where('session_id', $ses_id->id)->get();
            $avg_performance_per_term=[];
            foreach($ses_terms as $ses_term) {
                $student_performance = Result::join('course_registration as cr', 'results.course_reg_id', 'cr.id') 
                                        ->join('student_registrations as sr', 'cr.student_reg_id', 'sr.id')
                                        ->join('class_descriptions as cd', 'sr.class_description_id','cd.id')
                                        ->select(DB::raw('avg(overall_total) as overall_totaly'))
                                        ->where([
                                            'cd.id' =>  request()->class_desc_id,   
                                            'sr.session_term_id' =>  $ses_term->id,
                                            'cr.subject_id' => request()->subject_id
                                        ])->first();
                // array_push($avg_performance_per_term, round($student_performance->overall_totaly)); 
                $avg_performance_per_term[$ses_term->term_name] =  round($student_performance->overall_totaly);                 
            }

            array_push($all_ses_terms, $avg_performance_per_term);

            $sessions=Session::pluck('sessions.sesname')->toArray();
            $first[] = $avg_performance_per_term['First Term'] ?? 0;
            $second[] = $avg_performance_per_term['Second Term'] ?? 0;
            $third[] = $avg_performance_per_term['Third Term'] ?? 0;
        }

         return response()->json(['first_performance' => $first, 'second_performance' => $second, 'third_performance' => $third, 'allSessions'=> $sessions, 'terms'=> $terms]);


        
    }


    
}
