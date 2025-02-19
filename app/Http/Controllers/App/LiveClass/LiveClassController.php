<?php

namespace App\Http\Controllers\App\LiveClass;

use App\Http\Controllers\Controller;
use App\Tenant\LiveClass;
use App\Tenant\Rating;
use App\Tenant\SchemeofWork;
use App\Tenant\UserRating;
use App\Tenant\User;
use App\Tenant\UserMonitor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class LiveClassController extends Controller
{
    //function to render the live class page
    public function liveClass()
    {
        return Inertia::render('App/LiveClass/Index');
    }

    //function to create meeting link
    public function CreateMeetingLink(Request $request)
    {
        $meetingLink = User::where('id', $request->input('id'));
        $validatedData = $request->validate([
            'link' => 'required',
        ]);
        $meetingLink->update([
            'meeting_url' => $request->input('link')
        ]);

        activity()
                // ->performedOn($meetingLink)
                ->withProperties(['Meeting Link' => $request->input('link')])
                ->log('added a meeting link for Live Class' );

        return true;
    }

    // function to get classes based on the subject the teacher is taking
    public function GetClasses()
    {
        $subschid = Cookie::get('current_sub_school');
        $user = Auth::user();

        // $user->hasRole('admin') || $user->is_admin == 1 || $user->is_admin == 2
        if ($user->hasPermissionTo('live-class.view.admin.features')){
            $classes = DB::table('class_descriptions as cd')
                        ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                        ->join('classes as c', 'c.id', '=', 'pc.class_id')
                        ->join('divisions as d', 'c.division_id', '=', 'd.id')
                        ->select('cd.id as class_description_id','c.class_name', 'cd.arm_name')
                        ->where('d.sub_school_id', $subschid)
                        ->groupBy('cd.id','c.class_name', 'cd.arm_name')->get();
        }else{
            $teacher_id = Auth::user()->id;
            $classes = DB::table('staff_subject as ss')
                        ->join('class_descriptions as cd', 'cd.id', '=', 'ss.class_description_id')
                        ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                        ->join('classes as c', 'c.id', '=', 'pc.class_id')
                        ->join('divisions as d', 'c.division_id', '=', 'd.id')
                        ->select('cd.id as class_description_id','c.class_name', 'cd.arm_name')
                        ->where(['ss.user_id' => $teacher_id, 'd.sub_school_id' => $subschid])
                        ->groupBy('cd.id','c.class_name', 'cd.arm_name')->get();
        }
        return $classes;
    }

    // function to get subject based on the class selected
    public function GetSubjects($id)
    {
        $subschid = Cookie::get('current_sub_school');
        $ses_term = getActiveTerm($subschid);
        $user =Auth::user();
        // $user->hasRole('admin') || in_array($user->is_admin, ['1', '2'])
        if ($user->hasPermissionTo('live-class.view.admin.features')){
            $subjects = DB::table('staff_subject as ss')
                        ->join('class_descriptions as cd', 'cd.id', '=', 'ss.class_description_id')
                        ->join('subjects as s', 's.id', '=', 'ss.subject_id')
                        ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                        ->join('classes as c', 'c.id', '=', 'pc.class_id')
                        ->join('divisions as d', 'c.division_id', '=', 'd.id')
                        ->select('s.id as subject_id','s.subject_name', 's.subject_code')
                        ->where(['d.sub_school_id'=> $subschid, 'ss.class_description_id'=> $id, 'ss.session_term_id'=> $ses_term->id])->get();
        }else if ($user->is_admin == null){
            $teacher_id = Auth::user()->id;
            $subjects = DB::table('staff_subject as ss')
                        ->join('class_descriptions as cd', 'cd.id', '=', 'ss.class_description_id')
                        ->join('subjects as s', 's.id', '=', 'ss.subject_id')
                        ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                        ->join('classes as c', 'c.id', '=', 'pc.class_id')
                        ->join('divisions as d', 'c.division_id', '=', 'd.id')
                        ->select('s.id as subject_id','s.subject_name', 's.subject_code')
                        ->where(['ss.user_id' => $teacher_id, 'd.sub_school_id' => $subschid, 'ss.session_term_id'=> $ses_term->id,
                                'ss.class_description_id'=> $id])->get();
        }
        return $subjects;
    }

    //func to get liveclasses for staff and admin
    public function GetLiveClasses(Request $request)
    {
        date_default_timezone_set('Africa/Lagos');

        // Then call the date functions
        $date = date('Y-m-d');

        $statusElasped = LiveClass::where('date' ,'<',  $date)
                        ->update(['status' => '3']);

        $statusOngoing = LiveClass::where('date' , $date)
                        ->update(['status' => '1']);

        $statusScheduled = LiveClass::where('date','>' , $date)
                        ->update(['status' => '2']);


        $subschid = Cookie::get('current_sub_school');
        $ses_term = getActiveTerm($subschid);
        $ratingCat = Rating::where('package_code', 'digital_class')->count();
        $getClass = DB::table('live_class as lc')
                    ->join('class_descriptions as cd', 'cd.id', '=', 'lc.class_description_id')
                    ->join('subjects as s', 's.id', '=', 'lc.subject_id')
                    ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                        ->join('classes as c', 'c.id', '=', 'pc.class_id')
                    ->join('divisions as d', 'c.division_id', '=', 'd.id')
                    ->select('lc.*','s.subject_name', 's.subject_code',)
                    ->where(['lc.sub_school_id'=> $subschid, 'lc.subject_id'=> $request->input('subj_id'),
                                'lc.class_description_id'=> $request->input('class_id'),
                                'lc.session_term_id'=> $ses_term->id ])
                    ->orderBy('status', 'asc')
                    ->get()->toArray();
            //get rating for an individual class
            foreach($getClass as $data){
                $averageRate = UserRating::where('ratingable_id', $data->id)
                                ->where('ratingable_type','App\Tenant\LiveClass')->avg('score');
                $data->rate = $averageRate;
                $totalRate = UserRating::where('ratingable_id', $data->id)
                                ->where('ratingable_type','App\Tenant\LiveClass')->count();
                if ($ratingCat == 0) {
                    $ratingCat = 1;
                };
                $data->totalRate = $totalRate / $ratingCat;

                //student monitor
                $totalJoined = UserMonitor::where('monitorable_id', $data->id)
                                ->where('monitorable_type','App\Tenant\LiveClass')->count();
                $data->joined = $totalJoined;

                //view student in monitor
                $studentJoined =DB::table('user_monitors as um')
                                    ->join('users as u', 'u.id', '=', 'um.user_id')
                                    ->select('u.id','u.user_id','u.fname','u.lname','u.mname','u.image')
                                    ->where('monitorable_id', $data->id)
                                    ->where('monitorable_type','App\Tenant\LiveClass')
                                    ->get();
                $data->student = $studentJoined;
            }

        return $getClass;
    }

    //function to get all weeks
    public function GetWeeks()
    {
        $subschid = Cookie::get('current_sub_school');
        $ses_term = getActiveTerm($subschid);
        $getweeks = DB::table('week_terms as wt')
                    ->join('weeks as w', 'w.id', '=', 'wt.week_id' )
                    ->join('session_terms as st', 'st.id', '=', 'wt.session_term_id' )
                    ->select('w.week_name','w.id')
                    ->where(['st.sub_school_id'=> $subschid, 'wt.session_term_id'=> $ses_term->id])
                    ->get();

        return $getweeks;
    }

    //function to schedule classes
    public function createLiveClass(Request $request)
    {
        $subschid = Cookie::get('current_sub_school');
        $ses_term = getActiveTerm($subschid);
        $url = Auth::user()->meeting_url;
        $validatedData = $request->validate([
            'class_id' => 'required',
            'subject_id' => 'required',
            'week_id' => 'required',
            'topic' => 'required',
            'date_id' => 'required',
            'time_id' => 'required',
        ]);

        $create = LiveClass::create([
            'class_description_id' => $request->input('class_id'),
            'subject_id' => $request->input('subject_id'),
            'week_id' => $request->input('week_id'),
            'session_term_id' => $ses_term->id,
            'topic' => $request->input('topic'),
            'date' => $request->input('date_id'),
            'time' => $request->input('time_id'),
            'sub_school_id' => $subschid,
            'meeting_url' => $url,
            'status' => '2',

        ]);
        activity()
        // ->performedOn($create)
                ->withProperties(['Topic' => $request->input('topic'),
                                    'Date' => $request->input('date_id'),
                                    'Time' => $request->input('time_id'),])
                ->log('Scheduled a Live Class' );
        return true;
    }

    //update live class status
    public function UpdateStatus()
    {
         date_default_timezone_set('Africa/Lagos');

        // Then call the date functions
        $time = date('H:i:s');
        $date = date('Y-m-d');

        $statusElasped = LiveClass::where('date' ,'<',  $date)
                        ->update(['status' => '3']);

        $statusOngoing = LiveClass::where('date' , $date)
                        ->update(['status' => '1']);

        $statusScheduled = LiveClass::where('date','>' , $date)
                        ->update(['status' => '2']);

    }

    //edit live class schedule
    public function editLiveClass(Request $request)
    {
        $liveClassEdit = LiveClass::where('id', $request->input('id'));

         // get the old request and store it in a variable to use to log activity
         $logEdit = LiveClass::where('id', $request->input('id'))->first();

        $validatedData = $request->validate([
            'topic' => 'required',
            'date' => 'required',
            'time' => 'required'
        ]);
            $liveClassEdit->update([
                'topic' => $request->input('topic'),
                'date' => $request->input('date'),
                'time' => $request->input('time'),
            ]);
            activity()
                // ->performedOn($logEdit)
                ->withProperties(['Topic' => $request->input('topic'),
                                     'Date' => $request->input('date'),
                                     'Time' => $request->input('time'),])
                ->log('Edited a Scheduled Live Class' );
            return true;
    }

    //func to get liveclasses for student
    public function GetStudentLiveClasses(Request $request)
    {
        $subschid = Cookie::get('current_sub_school');
        $ses_term = getActiveTerm($subschid);
        $getClass = DB::table('live_class as lc')
                    ->join('student_registrations as sr', 'sr.class_description_id', '=', 'lc.class_description_id')
                    ->join('subjects as s', 's.id', '=', 'lc.subject_id')
                    ->select('lc.*','s.subject_name', 's.subject_code')
                    ->where(['lc.sub_school_id'=> $subschid, 'sr.user_id'=> Auth::user()->id,
                             'lc.session_term_id'=> $ses_term->id]);

                    // check if filters are being selected
                    if ($request->has('filters')) {
                        // check if filter is by session term
                        if (!is_null($request->input('filters.selectedSubj'))) {
                            $getClass->where('lc.subject_id' , $request->input('filters.selectedSubj'));
                        }
                    }

        return $getClass->orderBy('status', 'asc')->paginate(10);
    }

    //function to get student subjects
    public function getStudentSubjects()
    {
        $subschid = Cookie::get('current_sub_school');
        $student_id = Auth::user()->id;
            $subjects = DB::table('programme_subject as ps')
                        ->join('student_registrations as sr', 'sr.programme_id', '=', 'ps.programme_id')
                        ->join('class_descriptions as cd', 'cd.id', '=', 'sr.class_description_id')
                        ->join('subjects as s', 's.id', '=', 'ps.subject_id')
                        ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                        ->join('classes as c', 'c.id', '=', 'pc.class_id')
                        ->join('divisions as d', 'c.division_id', '=', 'd.id')
                        ->select('s.id as subject_id','s.subject_name', 's.subject_code')
                        ->where(['sr.user_id' => $student_id, 'd.sub_school_id' => $subschid,])->get();

        return $subjects;
    }

    //func to get scheme of work topic
    public function SchemeTopic(Request $request)
    {
        $subschid = Cookie::get('current_sub_school');
        $ses_term = getActiveTerm($subschid);
        $topic = DB::table('class_descriptions as cd')
                        ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                        ->join('classes as c', 'c.id', '=', 'pc.class_id')
                        ->join('scheme_of_works as sw', 'sw.classes_id', '=', 'cd.class_id')
                        ->join('divisions as d', 'c.division_id', '=', 'd.id')
                        ->select('sw.topic')
                        ->where([  'd.sub_school_id' => $subschid, 'sw.week_id'=> $request->input('filters.week_id'),
                                'sw.subject_id' => $request->input('filters.subject_id'),
                                'sw.term_id' => $ses_term->term_id , 'cd.id' => $request->input('filters.class_id')])
                        ->get();

        return $topic;
    }



    /////////ANALYTICS

    //func to get number of liveclasses for staff and admin
    public function GetClassesCount(Request $request )
    {
        $subschid = Cookie::get('current_sub_school');
        $ses_term = getActiveTerm($subschid);
        $getClassCount = DB::table('live_class as lc')
                    ->join('class_descriptions as cd', 'cd.id', '=', 'lc.class_description_id')
                    ->join('subjects as s', 's.id', '=', 'lc.subject_id')
                    ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                        ->join('classes as c', 'c.id', '=', 'pc.class_id')
                    ->join('divisions as d', 'c.division_id', '=', 'd.id')
                    ->select('lc.*','s.subject_name', 's.subject_code')
                    ->where(['lc.sub_school_id'=> $subschid, 'lc.subject_id'=> $request->input('subj_id'),
                                'lc.class_description_id'=> $request->input('class_id'),
                                 'lc.session_term_id'=> $ses_term->id ])
                    ->count();
        return $getClassCount;
    }

    //func to get number of liveclasses for student
    public function GetStudentClassesCount(Request $request )
    {
        $subschid = Cookie::get('current_sub_school');
        $ses_term = getActiveTerm($subschid);
        $getClassCount = DB::table('live_class as lc')
                    ->join('student_registrations as sr', 'sr.class_description_id', '=', 'lc.class_description_id')
                    ->join('subjects as s', 's.id', '=', 'lc.subject_id')
                    ->select('lc.*','s.subject_name', 's.subject_code')
                    ->where(['lc.sub_school_id'=> $subschid, 'sr.user_id'=> Auth::user()->id,
                             'lc.session_term_id'=> $ses_term->id]);

                    // check if filters are being selected
                    if ($request->has('filters')) {
                        // check if filter is by session term
                        if (!is_null($request->input('filters.selectedSubj'))) {
                            $getClassCount->where('lc.subject_id' , $request->input('filters.selectedSubj'));
                        }
                    }

        $getOngoingClasses = DB::table('live_class as lc')
                        ->join('student_registrations as sr', 'sr.class_description_id', '=', 'lc.class_description_id')
                        ->join('subjects as s', 's.id', '=', 'lc.subject_id')
                        ->select('lc.*','s.subject_name', 's.subject_code')
                        ->where(['lc.sub_school_id'=> $subschid, 'sr.user_id'=> Auth::user()->id,
                                    'lc.session_term_id'=> $ses_term->id, 'lc.status'=> 1]);

                        // check if filters are being selected
                        if ($request->has('filters')) {
                            // check if filter is by session term
                            if (!is_null($request->input('filters.selectedSubj'))) {
                                $getOngoingClasses->where('lc.subject_id' , $request->input('filters.selectedSubj'));
                            }
                        }

            $getScheduledClasses = DB::table('live_class as lc')
                        ->join('student_registrations as sr', 'sr.class_description_id', '=', 'lc.class_description_id')
                        ->join('subjects as s', 's.id', '=', 'lc.subject_id')
                        ->select('lc.*','s.subject_name', 's.subject_code')
                        ->where(['lc.sub_school_id'=> $subschid, 'sr.user_id'=> Auth::user()->id,
                                    'lc.session_term_id'=> $ses_term->id, 'lc.status'=> 2]);

                        // check if filters are being selected
                        if ($request->has('filters')) {
                            // check if filter is by session term
                            if (!is_null($request->input('filters.selectedSubj'))) {
                                $getScheduledClasses->where('lc.subject_id' , $request->input('filters.selectedSubj'));
                            }
                        }

            //student monitor
            $totalJoined = UserMonitor::whereIn('monitorable_id', $getClassCount->pluck('id')->toArray())
                        ->where('user_id', Auth::user()->id)
                        ->where('monitorable_type','App\Tenant\LiveClass')->count();

        return response()->json(['classCount' => $getClassCount->count(),
                                'ongoingClass' => $getOngoingClasses->count(),
                                'totalJoined' => $totalJoined,
                                'scheduledClass' => $getScheduledClasses->count()]);
    }

    //func to get rating categories
    public function GetRatingCat()
    {
        $ratingCat = Rating::where('package_code', 'digital_class')->get();

        return $ratingCat;
    }

    //func to save student rating for a live class
    public function SaveStudentRating(Request $request)
    {
        $class = LiveClass::find($request->input('class_id'));
        foreach($request->input('rateCat') as $data){
            $ratings = $class->ratings()
                    ->firstOrNew([
                        'user_id' => Auth::user()->id,
                        'rating_id' => $data['id'],
                    ]);
                    $ratings->score = $data['rate'];
            $ratings->save();
        }
    }

    //func to get the rating and number of students who joined the liveclasses
    public function GetStudentClassesRating(Request $request )
    {
        $subschid = Cookie::get('current_sub_school');
        $ses_term = getActiveTerm($subschid);
        $ClassRating = DB::table('live_class as lc')
                    ->join('class_descriptions as cd', 'cd.id', '=', 'lc.class_description_id')
                    ->join('subjects as s', 's.id', '=', 'lc.subject_id')
                    ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                        ->join('classes as c', 'c.id', '=', 'pc.class_id')
                    ->join('divisions as d', 'c.division_id', '=', 'd.id')
                    ->select('lc.*','s.subject_name', 's.subject_code')
                    ->where(['lc.sub_school_id'=> $subschid, 'lc.subject_id'=> $request->input('subj_id'),
                                'lc.class_description_id'=> $request->input('class_id'), 'lc.session_term_id'=> $ses_term->id ])
                    ->pluck('id')->toArray();
        //ratings
        $averageRate = UserRating::whereIn('ratingable_id', $ClassRating)
                        ->where('ratingable_type','App\Tenant\LiveClass')->avg('score');
        $totalRate = UserRating::whereIn('ratingable_id', $ClassRating)
                        ->where('ratingable_type','App\Tenant\LiveClass')->count();
        $ratingCat = Rating::where('package_code', 'digital_class')->count();
        if ($ratingCat == 0) {
            $ratingCat = 1;
        };

        $totalRate = $totalRate / $ratingCat;

        //student monitor
        $totalJoined = UserMonitor::whereIn('monitorable_id', $ClassRating)
                        ->where('monitorable_type','App\Tenant\LiveClass')->count();

        return response()->json(['averageRate' => $averageRate,
                                'totalRate' => $totalRate, 'totalJoined' => $totalJoined, ]);
    }

    //func to populate the user monitor table when a student joins a class
    public function StudentJoinsClass(Request $request)
    {
        $class = LiveClass::find($request->input('class_id'));
            $joined = $class->monitors()
                    ->firstOrNew([
                        'user_id' => Auth::user()->id,
                    ]);
                    $joined->parameters = 1;
            $joined->save();

    }

    ///sync liveclass  settings
    public function SyncSettings()
    {
        $ratingCat = Rating::where('package_code', 'digital_class')->count();
        if ($ratingCat == 0) {

        //insert liveclass rating category record to ratings table
        $liveclass_rating_category = [
            ['name' => 'Teaching Technique','package_code' => 'digital_class'],
            ['name' => 'Communication/Class Interaction','package_code' => 'digital_class'],
        ];

            foreach($liveclass_rating_category as $value){
                Rating::firstOrCreate([
                    'name' => $value['name'],
                    'package_code' => $value['package_code'],
                ]);
            }
            }
        return true;
    }
}
