<?php

namespace App\Http\Controllers\App\HomeWork;

use App\Tenant\Role;
use App\Tenant\User;
use Inertia\Inertia;
use App\Tenant\Classes;
use App\Tenant\UserRating;
use App\Tenant\ClassTeacher;
use App\Tenant\StaffSubject;
use Illuminate\Http\Request;
use App\Tenant\Homework\Homework;
use Illuminate\Support\Facades\DB;
use App\Tenant\StudentRegistration;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Redirect;
use App\Tenant\Homework\HomeworkCategory;
use Illuminate\Database\Eloquent\Builder;

class HomeWorkController extends Controller
{
    //func to render Homework tiles
    public function HomeWork()
    {
       return Inertia::render('App/HomeWork/Index');
    }

    /**
     * function to return homework bank page
     */
    public function bank()
    {
        return Inertia::render('App/HomeWork/Bank/Index');
    }

    /**
     * function to get all admissions
     */
    public function getAllAdmissions(){
        //  get admissions and store in variable
        $subschid = Cookie::get('current_sub_school');

        $all_admissions = DB::table('adm_admissions as adm')
                            ->join('programmes as p', 'p.id', '=', 'adm.programme_id')
                            ->join('sessions as s', 's.id', '=', 'adm.session_id')
                            ->select('s.id as session_id', 'p.id as prog_id','s.sesname', 'p.prog_name', 'adm.status', 'adm.id')
                            ->where('adm.sub_school_id', $subschid);

        $ses_term = getActiveTerm($subschid);
        $all_admissions->where('session_id', $ses_term->session->id);

        return $all_admissions->orderBy('s.sesname')->get();
    }

    /***************************************************************
     * function to get all classes
     */
    public function getAllClassTeacherClasses(){

        $subschid = Cookie::get('current_sub_school');
        $ses_term = getActiveTerm($subschid);
        $user = Auth::user();
        $classDescIDs = [];

        if ($user->can('setup.registration.student_registration.register_course')) {
            $IDs = ClassTeacher::where('user_id', $user->id)->where('session_term_id', $ses_term->id)->select('class_description_id')->get()->toArray();
            foreach ($IDs as $key => $cdid) {
                array_push($classDescIDs, $cdid['class_description_id']);
            }
        }

        if ($user->hasRole('subject_teacher')) {
            $IDs = StaffSubject::where('user_id', $user->id)->where('session_term_id', $ses_term->id)->select('class_description_id')->get()->toArray();
            foreach ($IDs as $key => $cdid) {
                array_push($classDescIDs, $cdid['class_description_id']);
            }
        }

       $classDescIDs = array_unique($classDescIDs);

        if($user->can('homework.admin.create.bank')){
            // dd(32);
            // $classes = Classes::whereHas('classDescription.classTeacher', function (Builder $query) use ($ses_term) {
            $classes = Classes::whereHas('programClass.myClassDescription.classTeacher', function (Builder $query) use ($ses_term) {
                $query->where('session_term_id', $ses_term->id);
                $query->where('user_id', Auth::user()->id);
            })
            ->orWhereHas('programClass.myClassDescription.staffSubjects', function (Builder $query) use ($ses_term) {
                $query->where('session_term_id', $ses_term->id);
                $query->where('user_id', Auth::user()->id);
            })
            ->whereHas('division', function (Builder $query) use ($subschid) {
                $query->where('sub_school_id', $subschid);
            })->with(['programClassNew.myClassDescription.myClass.myProgramme' => function ($query) use ($classDescIDs){

            // })->with(['programClass.myClassDescription' => function ($query) use ($classDescIDs){
                // $query->whereIn('id', $classDescIDs);
            }])->orderBy('id', 'asc')
            ->get();
        }

        if($user->can('homework.admin.setup')){
            $classes = Classes::whereHas('division', function (Builder $query) use ($subschid) {
                $query->where('sub_school_id', $subschid);
            // })->with('programClass.myClassDescription')->orderBy('id', 'asc')->get();
        })->with('programClassNew.myClassDescription.myClass.myProgramme')->orderBy('id', 'asc')->get();

        }

       return $classes;
    }

    /**
     * function to get roles
     */
    public function getRoles()
    {
        $subschool_id = Cookie::get('current_sub_school');
        $roles = Role::where('sub_school_id', $subschool_id)->whereNotIn('name', ['student', 'parent', 'user', 'prospective'])->get();

        return $roles;
    }

    /**
     * function to create homework
     */
    public function createHomework(Request $request){

        $subschid = Cookie::get('current_sub_school');
        $ses_term = getActiveTerm($subschid);

        $request->validate([
            'applicable_to' => 'required',
            'application_data' => 'required',
            'category' => 'required',
            'closing_date' => 'required',
            'title' => 'required',
        ]);

        $homework = Homework::create([
            'title' => $request->input('title'),
            'homework_cat_id' => $request->input('category'),
            'session_term_id' => $ses_term->id,
            'created_by' => Auth::user()->id,
            'closing_date' => $request->input('closing_date'),
            'applicable_to' => $request->input('applicable_to'),
            'applicable_data' => json_encode($request->input('application_data')),
            'view_report' => $request->input('view_report'),
        ]);

        activity()
        ->withProperties($homework)
        ->log('Created a New homework' );

        return true;
    }

    /**
     * function to get allHomework
     */
    public function allHomework(Request $request){
        $user = Auth::user();
        $subschid = Cookie::get('current_sub_school');
        $ses_term = getActiveTerm($subschid);
        $homework = HomeWork::with([ 'questions', 'category'])->where('session_term_id', $request->input('filters.stid'));

        if($user->hasRole('classteacher') || $user->hasRole('subject_teacher')){
            $homework->where('created_by', $user->id);
        }
        if($request->input('filters.cid') != ''){
            $homework->where('homework_cat_id', $request->input('filters.cid'));
        }

        if($request->input('filters.search') != ''){
            $searchData = $request->input('filters.search');
            $homework->where('title', 'like', "%{$searchData}%");
        }
        $totHomework = $homework->count();
        $homework = $homework->paginate(10);

        $sum = 0;
        $totalParticipated = 0;
        foreach ($homework->items() as $key => $q) {
            $q->user = User::where('id', $q->created_by)->first();

            $avgRating = UserRating::where([['ratingable_id', $q->id], ['ratingable_type', 'App\Tenant\Homework\Homework']])->avg('score');
            if ( $avgRating == null) {
                $q->avgRating = 0;
            } else {
                $q->avgRating = $avgRating;
                $sum += 1;
            }

            //get total participants
            $totalParticipated = DB::table('homeworks as h')
                        ->join('homework_questions as hq', 'hq.homework_id', 'h.id')
                        ->join('homework_answers as ha', 'ha.homework_question_id', 'hq.id')
                        ->where(['h.id'=>$q->id])
                        ->select('ha.user_id')
                        ->groupBy('ha.user_id')
                        ->distinct()
                        ->get();

            //get total number of users supposed to take homework
            if ($q->applicable_to == 'staff') {

                $staff = DB::table('users as u')
                            ->join('model_has_roles as mr', 'mr.model_id', '=', 'u.id')
                            ->select('u.*')
                            ->whereIn('mr.role_id', json_decode($q->applicable_data, true)['roles'])
                            ->count();
                $q->students = $staff;

            }
            if ($q->applicable_to == 'returning') {

                $student = StudentRegistration::where(['session_term_id'=>$ses_term->id ])
                                ->whereIn('class_description_id', json_decode($q->applicable_data, true)['classDescID'])
                                ->count();
                $q->students = $student;

            }
            if ($q->applicable_to == 'prospective') {
                // $q->students = 0;

                $prospective = DB::table('adm_prospectives as ap')
                            ->whereIn('admission_batch_id', [json_decode($q->applicable_data, true)['applicationBatchID']])
                            ->count();
                $q->students = $prospective;

            }

        }

        foreach ($homework->items() as $key => $q) {
            $q->totalRating = $sum;
            $q->totalParticipated = $totalParticipated;
            $q->totHomework = $totHomework;
        }

        return $homework;
    }

    /**
     * function to update homework
     */
    public function updateHomework(Request $request){

        $subschid = Cookie::get('current_sub_school');
        $ses_term = getActiveTerm($subschid);

        $request->validate([
            'applicable_to' => 'required',
            'application_data' => 'required',
            'category' => 'required',
            'closing_date' => 'required',
            'title' => 'required',
            'id' => 'required',
        ]);

        $homework = Homework::where('id', $request->input('id'))->first();
        $homework->title = $request->input('title');
        $homework->homework_cat_id = $request->input('category');
        $homework->session_term_id = $ses_term->id;
        $homework->closing_date = $request->input('closing_date');
        $homework->applicable_to = $request->input('applicable_to');
        $homework->applicable_data = json_encode($request->input('application_data'));
        $homework->view_report = $request->input('view_report');

        activity()
        ->withProperties(['old' => $homework->getOriginal(), 'new' => $homework])
        ->log('Updated a homework' );

        $homework->save();

        return true;
    }

    //func to get total average rating for Homework
    public function Stats(Request $request)
    {
        $user = Auth::user();
        $subschid = Cookie::get('current_sub_school');

        $homework = Homework::with(['user', 'questions', 'category'])->where('session_term_id', $request->input('filters.stid'));
        if($user->hasRole('classteacher') || $user->hasRole('subject_teacher')){
            $homework->where('created_by', $user->id);
        }
        if($request->input('filters.cid') != ''){
            $homework->where('homework_category_id', $request->input('filters.cid'));
        }

        if($request->input('filters.search') != ''){
            $searchData = $request->input('filters.search');
            $homework->where('title', 'like', "%{$searchData}%");
        }

        $homework = $homework->pluck('id')->toArray();

        $averageRate = UserRating::whereIn('ratingable_id', $homework)
                        ->where('ratingable_type','App\Tenant\Homework\Homework')->avg('score');

        //get average participation
        $participation = DB::table('homework_answers as ha')
                                ->join('homework_questions as hq', 'hq.id', 'ha.homework_question_id')
                                ->join('homeworks as h', 'h.id','hq.homework_id')
                                ->select('ha.user_id')
                                ->whereIn('h.id', $homework)
                                ->groupBy('ha.user_id')
                                ->distinct()
                                ->get();

        $participation = count($participation);

        $tothomework = count($homework);
        if ($tothomework == 0 ) {
            $averageParticipation = $participation / 1;
        }else {
            $averageParticipation = $participation / $tothomework;
        }

        $homeworkCat = HomeworkCategory::where('sub_school_id',$subschid)->count();
        if ($homeworkCat == 0 ) {
            $homeworkCat = $tothomework / 1;
        }else {
            $homeworkCat = $tothomework / $homeworkCat;
        }
        return response()->json(['averageParticipation' => $averageParticipation, 'averageRate' => $averageRate, 'homeworkCat'=> $homeworkCat]);
    }




}
