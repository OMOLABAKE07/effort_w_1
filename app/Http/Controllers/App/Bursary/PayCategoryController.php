<?php

namespace App\Http\Controllers\App\Bursary;

use App\Events\StudentPayCategoryChanged;
use App\Http\Controllers\Controller;
use App\Tenant\Bursary\BursaryPaymentCategory;
use App\Tenant\Bursary\BursarySchedule;
use App\Tenant\StudentRegistration;
use App\Tenant\SubSchool;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;

class PayCategoryController extends Controller
{
    //  function to get programme
    public function get_programme()
    {
        $subschid = Cookie::get('current_sub_school');
        $programmes = DB::table('programmes as p')
                    ->join('divisions as d', 'p.division_id', '=', 'd.id')
                    ->select('p.*')
                    ->where('d.sub_school_id', $subschid)->get();
        return $programmes;  
    }
    
    // function to get classes assigned to the logged in teacher
    public function get_classes(Request $request)
    {
        $subschid = Cookie::get('current_sub_school');
        $classes = [];
        if (!is_null($request->progId)){
            $classes = DB::table('class_descriptions as cd')
                        ->join('program_class as pc', 'pc.class_id', 'cd.class_id')
                        ->join('classes as c', 'c.id', '=', 'pc.class_id')
                        ->join('divisions as d', 'c.division_id', '=', 'd.id')
                        ->select('cd.id as class_description_id','c.class_name', 'cd.arm_name')
                        ->where(['d.sub_school_id' => $subschid, 'pc.program_id' => $request->progId])->get();
        }
        return $classes;
    }

    // function to fetch registered students for a selected or set of selected class
    public function show_students(Request $request)
    {
        $subschid = Cookie::get('current_sub_school');
        $reg_students = DB::table('student_registrations as sr')
                        ->join('studymodes as sm', 'sr.study_mod_id', '=', 'sm.id')
                        ->join('programmes as p', 'sr.programme_id', '=',  'p.id')
                        ->join('class_descriptions as cd', 'cd.id', '=', 'sr.class_description_id')
                        // ->join('classes as c', 'c.id', '=', 'cd.class_id')
                        ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                        ->join('classes as c', 'c.id', '=', 'pc.class_id')
                        ->join('divisions as d', 'c.division_id', '=', 'd.id')
                        ->join('bursary_payment_categories as bc', 'sr.bursary_payment_category_id', '=', 'bc.id')
                        ->join('users as u', 'sr.user_id', '=', 'u.id')
                        ->join('session_terms as st', 'st.id', '=', 'sr.session_term_id')
                        ->join('sessions as ss', 'ss.id', '=', 'st.session_id')
                        ->join('terms as tm', 'tm.id', '=', 'st.term_id')
                        ->leftJoin('guardian_wards as gw', 'sr.user_id', '=', 'gw.ward_user_id')
                        ->leftJoin('users as gu', 'gw.guardian_user_id', '=', 'gu.id')
                        ->select('u.fname', 'u.lname','u.mname', 'u.email', 'u.phone', 'u.sex', 'u.dob', 'u.image', 
                            'u.address','u.lga_id', 'u.religion', 'u.user_id', 'u.id', 'sm.studymode_name', 'p.prog_name', 
                            'c.class_name', 'cd.arm_name', 'sr.class_description_id', 'gu.fname as parent_fname', 'gu.lname as parent_lname', 
                            'gu.mname as parent_mname', 'gu.image as parent_pic', 'gu.phone as parent_phone', 'gu.id as parent_id',
                            'bc.name as pay_category', 'sr.id as student_reg_id', 'bc.id as pay_cat_id', 'ss.sesname', 'tm.term_name',
                            'sr.session_term_id as sess_term_id', 'sr.programme_id')
                        ->where(['d.sub_school_id' => $subschid, 'sr.session_term_id' => $request->input('filters.sessTermId')]);

        // check if filters are being selected
        if ($request->has('filters')) {
            // check if filter is by session term
            if (!is_null($request->input('filters.sessTermId'))) {
                $reg_students->where(['sr.session_term_id' => $request->input('filters.sessTermId'), 'd.sub_school_id' => $subschid]);
            }

            // check if filter is by Programme
            if (!is_null($request->input('filters.progId'))) {
                $reg_students->where(['sr.programme_id' => $request->input('filters.progId'), 'd.sub_school_id' => $subschid]);
            }

            // check if filter is by class description
            if (!is_null($request->input('filters.classDescId'))) {
                $reg_students->where(['sr.class_description_id' => $request->input('filters.classDescId'), 'd.sub_school_id' => $subschid]);
            }

            // check if filter is by text search field
            if (!is_null($request->input('filters.search'))) {
                $searchData = $request->input('filters.search');
                $reg_students->where([['u.lname', 'like', "%$searchData%"], ['d.sub_school_id', $subschid]])
                            ->orWhere([['u.fname', 'like', "%$searchData%"], ['d.sub_school_id', $subschid]])
                            ->orWhere([['u.mname', 'like', "%$searchData%"], ['d.sub_school_id', $subschid]]);
                            //->orWhere([['u.user_id', 'like', "%$searchData%"], ['d.sub_school_id', $subschid]]);
            }
        }
        
        // return the result
        return $reg_students->orderBy('u.lname')->paginate(10);
    }

    //  function to update student payment category
    public function updatePaymentCategory(Request $request)
    {
        // get current sub-school Id
        $subschid = Cookie::get('current_sub_school');

        $ses_term = getActiveTerm($subschid);                                               //  get active session-term details
        $ses_term_name = $ses_term->session->sesname.' - '.$ses_term->term->term_name;      //  get the session-term name from session and term 
        
        $subschoolname = SubSchool::where('id', $subschid)->first()->sub_sch_name;
        $student_reg = StudentRegistration::where(['user_id' => $request->input('student.id'), 'session_term_id' => $ses_term->id])->first();
        $student_reg->update([
            'bursary_payment_category_id' => $request->newCategoryId
        ]);

        event(new StudentPayCategoryChanged($student_reg));

        $student_fullname = $request->input('student.lname'). ' '. $request->input('student.fname') . ' '. $request->input('student.mname');
        $newCategory = BursaryPaymentCategory::where('id', $request->newCategoryId)->first()->name;
        activity()
            ->performedOn($student_reg)
            ->withProperties([
                'Student Name' => $student_fullname,
                'Previous Payment Category' => $request->input('student.pay_category'),
                'New Payment Category' => $newCategory
            ])
            ->log('Changed Student Payment Category at '. $subschoolname. ' for '. $ses_term_name );
        return true;
    }

    //  function to get registration statistics
    public function get_registered_students_stats(Request $request)
    {
        $subschid = Cookie::get('current_sub_school');
        $data = [];

            $total_reg_students = DB::table('student_registrations as sr')
                                    ->join('session_terms as st', 'st.id', 'sr.session_term_id')
                                    ->where(['st.sub_school_id' => $subschid, 'sr.session_term_id' => $request->input('filters.sessTermId')]);


            $bursary_pay_category_student = DB::table('student_registrations as sr')
                                                        ->join('session_terms as st', 'st.id', 'sr.session_term_id')
                                                        ->join('bursary_payment_categories as bpc', 'bpc.id', 'sr.bursary_payment_category_id')
                                                        ->select('sr.user_id', 'bpc.*')
                                                        ->where(['st.sub_school_id' => $subschid, 'sr.session_term_id' => $request->input('filters.sessTermId')]);
                

            $total_male_registered_students = DB::table('student_registrations as sr')
                                                ->join('session_terms as st', 'st.id', 'sr.session_term_id')
                                                ->join('users as u', 'sr.user_id', '=', 'u.id')
                                                ->where(['st.sub_school_id' => $subschid, 'sr.session_term_id' => $request->input('filters.sessTermId'), 'u.sex' => 'male']);

            $total_female_registered_students = DB::table('student_registrations as sr')
                                                ->join('session_terms as st', 'st.id', 'sr.session_term_id')
                                                ->join('users as u', 'sr.user_id', '=', 'u.id')
                                                ->where(['st.sub_school_id' => $subschid, 'sr.session_term_id' => $request->input('filters.sessTermId'), 'u.sex' => 'female']);

        // check if filters are being selected
        if ($request->has('filters')) {

            // check if filter is by Programme
            if (!is_null($request->input('filters.progId'))) {
                $total_reg_students->where(['sr.programme_id' => $request->input('filters.progId'), 'st.sub_school_id' => $subschid]);
                $total_male_registered_students->where(['sr.programme_id' => $request->input('filters.progId'), 'st.sub_school_id' => $subschid]);
                $total_female_registered_students->where(['sr.programme_id' => $request->input('filters.progId'), 'st.sub_school_id' => $subschid]);
                $bursary_pay_category_student->where(['sr.programme_id' => $request->input('filters.progId'), 'st.sub_school_id' => $subschid]);
            }

            // check if filter is by class description
            if (!is_null($request->input('filters.classDescId'))) {
                $total_reg_students->where(['sr.class_description_id' => $request->input('filters.classDescId'), 'st.sub_school_id' => $subschid]);
                $total_male_registered_students->where(['sr.class_description_id' => $request->input('filters.classDescId'), 'st.sub_school_id' => $subschid]);
                $total_female_registered_students->where(['sr.class_description_id' => $request->input('filters.classDescId'), 'st.sub_school_id' => $subschid]);
                $bursary_pay_category_student->where(['sr.class_description_id' => $request->input('filters.classDescId'), 'st.sub_school_id' => $subschid]);
            }
        }
        
        $data = [
            'all_registered' => $total_reg_students->count(),
            'male_registered' => $total_male_registered_students->count(),
            'female_registered' => $total_female_registered_students->count(),
            'bursary_pay' => $bursary_pay_category_student->get()
        ];

        return response()->json(['data' => $data], 200);
    }

    public function importSchedule(Request $request)
    {

        // dd($request);
        $subschid = Cookie::get('current_sub_school');
        $ses_term = getActiveTerm($subschid)->id;

        
        $get_sch = BursarySchedule::where(['session_term_id'=> $request->input('Ses_term'), 'sub_school_id'=>$subschid,
                                             'bursary_payment_category_id'=> $request->input('payCat')])->get();

        // dd($get_sch);

        foreach ($get_sch as $key => $value) {
            BursarySchedule::firstOrCreate([
                'sub_school_id' => $value->sub_school_id,
                'class_id' =>$value->class_id,
                'session_term_id' => $request->selSesTerm,
                'bursary_payment_category_id' => $value->bursary_payment_category_id,
                'bursary_instalment_id' => $value->bursary_instalment_id,
                'bursary_payment_name_id' => $value->bursary_payment_name_id,
                'amount' => $value->amount
            ]);
        }
        activity()->log('imported payment schedule for this session term');

        return true;
    }
}
