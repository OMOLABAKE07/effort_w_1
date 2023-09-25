<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Tenant\ClassDescription;
use App\Tenant\CourseRegistration;
use App\Tenant\RecordedVideo;
use App\Tenant\RecordedVideoSetup;
use App\Tenant\Rating;
use App\Tenant\SessionTerm;
use App\Tenant\Subject;
use App\Tenant\UserMonitor;
use App\Tenant\UserRating;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Inertia\Inertia;

class RecordedClassController extends Controller
{
    public function index()
    {
        return Inertia::render('App/RecordedClass/Index');
    }

    public function classroom(Request $request)
    {
        $st = $request->get('st');
        $sow = $request->get('sow');
        $subschool_id = Cookie::get('current_sub_school');
        $term_id = SessionTerm::where('id', $request->get('stid'))->first()->term_id;

        $lesson = RecordedVideo::where([['staff_subject_id', $st], ['scheme_of_work_id', $sow]])->with(['staffSubject.user', 'staffSubject.schemeOfWork' => function ($query) use ($request, $subschool_id, $term_id){
            $query->where([['subject_id', $request->get('sid')], ['sub_school_id', $subschool_id], ['classes_id', $request->get('cid')], ['term_id', $term_id], ['id', $request->get('sow')]])->with('subject')->first();
        }])->first();
        return Inertia::render('App/RecordedClass/Classroom/Index', ['lesson' => $lesson]);
    }

    public function viewContent(Request $request)
    {
        $st = $request->get('st');
        $sow = $request->get('sow');
        $subschool_id = Cookie::get('current_sub_school');
        $term_id = SessionTerm::where('id', $request->get('stid'))->first()->term_id;

        $lesson = RecordedVideo::where([['staff_subject_id', $st], ['scheme_of_work_id', $sow]])->with(['staffSubject.user', 'staffSubject.schemeOfWork' => function ($query) use ($request, $subschool_id, $term_id){
            $query->where([['subject_id', $request->get('sid')], ['sub_school_id', $subschool_id], ['classes_id', $request->get('cid')], ['term_id', $term_id], ['id', $request->get('sow')]])->with('subject')->first();
        }])->first();
        return Inertia::render('App/RecordedClass/Classroom/view', ['lesson' => $lesson]);
    }

    /*****************
     * Function to get all subject in a class
     */
    public function allSubject(Request $request){

        $user = Auth::user();
        $classId = explode(", ", $request->input('selectedClass'))[0];
        $classDescId = explode(", ", $request->input('selectedClass'))[1];
        $stid = $request->input('selectedSesTerm');

        if($user->can('recorded.settings')){
            $subjects = Subject::whereHas('programmes.classes', function(Builder $query) use ($classId){
                $query->where('classes.id', $classId);
            })
            ->get();
    
            return $subjects;
        } 
        
        if($user->can('recorded.manage.content')){
            $subjects = Subject::whereHas('programmes.classes', function(Builder $query) use ($classId){
                $query->where('classes.id', $classId);
            })->whereHas('staffSubjects', function(Builder $query) use ($user, $stid){ ////////////////this where has condition is for those with subject teacher role.
                $query->where([['user_id', $user->id], ['session_term_id', $stid]]);  /////////////
            }) //////
            ->get();  //////////
    
            return $subjects;
        } 

        if($user->can('recorded.rate')){
            $subjects = Subject::whereHas('programmes.classes', function(Builder $query) use ($classId){
                $query->where('classes.id', $classId);
            })->whereHas('subjectRegistrations', function(Builder $query) use ($user, $stid){ ////////////////this where has condition is for student.
                $query->where([['user_id', $user->id], ['session_term_id', $stid]]);  /////////////
            })
            ->get();
    
            return $subjects;
        } 
    }


    /***************************************
     * FUnction to get all lesson note
     */
    public function RecordedVideos(Request $request){

        $user = Auth::user();
        $classId = explode(", ", $request->input('selectedClass'))[0];
        $classDescId = explode(", ", $request->input('selectedClass'))[1];
        $term_id = SessionTerm::where('id', $request->input('selectedSesTerm'))->first()->term_id;

        ///declearation of empty array for stat
        $joined = [];
        $rated = [];

        $subschool_id = Cookie::get('current_sub_school');

        $lessons = DB::table('scheme_of_works')
                    ->join('staff_subject','staff_subject.subject_id', '=', 'scheme_of_works.subject_id')
                    ->join('users', 'users.id', '=', 'staff_subject.user_id')
                    ->leftJoin('recorded_videos', function ($join) {
                        $join->on('recorded_videos.staff_subject_id', '=', 'staff_subject.id');
                        $join->on('recorded_videos.scheme_of_work_id', '=', 'scheme_of_works.id');
                    })
                    ->where([['scheme_of_works.subject_id', $request->input('selectedSubject')], ['scheme_of_works.sub_school_id', $subschool_id], ['scheme_of_works.classes_id', $classId], ['scheme_of_works.term_id', $term_id]])
                    ->where([['staff_subject.session_term_id', $request['selectedSesTerm']], ['staff_subject.class_description_id', $classDescId]])
                    ->select('scheme_of_works.*', 'scheme_of_works.id as sowid', 'staff_subject.*', 'staff_subject.id as ssid', 'users.fname', 'users.lname', 'users.mname', 'recorded_videos.*', 'recorded_videos.id as lsid', 'recorded_videos.status as lsstatus', 'staff_subject.user_id as tid')
                    ->orderBy('scheme_of_works.week_id', 'asc')
                    ->get()->toArray();   
                    
        foreach ($lessons as $key => $l) {

            // $lesson = RecordedVideo::find($l->lsid);
            $avgRating = UserRating::where([['ratingable_id', $l->lsid], ['ratingable_type', 'App\Tenant\RecordedVideo']])->avg('score');
            $studentJoined = UserMonitor::where([['monitorable_id', $l->lsid], ['monitorable_type', 'App\Tenant\RecordedVideo']])->whereJsonContains('parameters->joined', true)->count();
            $l->avgRating = $avgRating;
            $l->studentJoined = $studentJoined;

            if ($avgRating != null || $avgRating != 0) {
                array_push($rated, $avgRating);
            }
            if ($studentJoined != null || $studentJoined != 0) {
                array_push($joined, $studentJoined); 
            }                       

        }

        $totalStudent = DB::table('course_registration')->where([['course_registration.subject_id', $request->input('selectedSubject')], ['course_registration.session_term_id', $request->input('selectedSesTerm')]])
                            ->join('staff_subject', function ($join) use ($classDescId) {
                                $join->on('staff_subject.subject_id', '=', 'course_registration.subject_id');
                                $join->where('staff_subject.class_description_id', $classDescId);
                            })
                            ->join('student_registrations', function ($join) use ($classDescId) {
                                $join->on('student_registrations.user_id', '=', 'course_registration.user_id');
                                $join->where('student_registrations.class_description_id', $classDescId);
                            })
                            ->count();

        $stat = [
            'totalStudents' => $totalStudent,
            'avgJoined' => count($joined) == 0 ? 0 : round(array_sum($joined)/count($joined)),
            'totalRate' => count($rated),
            'avgRating' => count($rated) == 0 ? 0 : round(array_sum($rated)/count($rated))
        ];

        return response()->json(['lessons' => $lessons, 'stat' => $stat]);
        
    }

    /***************************************************************
     * function to get all classes
     */
    public function getAllClasses($id){

        $subschid = Cookie::get('current_sub_school');

        $user = Auth::user();

        /********************
         * For admin
         */
        if($user->can('recorded.settings')){
            $classes = ClassDescription::whereHas('myClass.division', function (Builder $query) use ($subschid) {
                $query->where('sub_school_id', $subschid);
            })->with('myClass')->get();

            return $classes;
        }

        /********************
         * For staff
         */
        if($user->can('recorded.manage.content')){
                $classes = ClassDescription::whereHas('myClass.division', function (Builder $query) use ($subschid) {
                    $query->where('sub_school_id', $subschid);
                })->whereHas('staffSubjects', function (Builder $query) use ($id, $user) {
                    $query->where([['user_id', $user->id], ['session_term_id', $id]]);
                })->with('myClass')->get();

                return $classes;
            }

        /********************
         * For student
         */
        if($user->can('recorded.rate')){
            $classes = ClassDescription::whereHas('myClass.division', function (Builder $query) use ($subschid) {
                $query->where('sub_school_id', $subschid);
            })->whereHas('studentRegistrations', function (Builder $query) use ($id, $user) {
                $query->where([['user_id', $user->id], ['session_term_id', $id]]);
            })->with('myClass')->get();

            return $classes;
        }

    }

    /*************************
     * Function to add content
     */
    public function addContent(Request $request){

        $contArr = [];
        
        $request->validate([
            'ssi' => 'required ',
            'sowi' => 'required',
        ]);

        $lesson = RecordedVideo::firstOrNew(['staff_subject_id' => $request->input('ssi'), 'scheme_of_work_id' => $request->input('sowi')]);
        $lesson->staff_subject_id = $request->input('ssi');
        $lesson->scheme_of_work_id = $request->input('sowi');

        // if($request->input('textData') != ""){
        //     $request->validate([
        //         'textData' => 'required ',
        //     ]);

        //     $textFile = $this->uploadContent($request->input('textData'));
        // }        

        if($request->input('videoData') != ""){
            $videoFile = $this->uploadContent($request->input('videoData'));   
        } else {
            $videoFile = $request->input('url');
        }

        $contArr = ['video' => [$videoFile]];              
        
        if($lesson->content == null){
            $lesson->content = json_encode($contArr);
        } else {
            $contentData = json_decode($lesson->content, true);

            // array_push($contentData['word'], $contArr['word'][0]);         
            array_push($contentData['video'], $contArr['video'][0]);           

            $lesson->content = json_encode($contentData);
        }   

        $lesson->save();

        activity()
            ->withProperties([
                'Content' => $lesson->content,                      
            ])
            ->log('Added new recorded video.');

    }

    private function uploadContent($fileData){
        $pos  = strpos($fileData, ';');
        $type = explode(':', substr($fileData, 0, $pos))[1];
        $name = time();
        $typeExt = explode('/',$type)[1];
        $ext='';
        $filename = '';
        
        if (strpos($fileData, ',') != false) {
            $data = explode(',', $fileData)[1];
        }

        $data = base64_decode($data);
        $path = storage_path('app/public/recordedVideo/');
        if(!File::isDirectory($path)){
            File::makeDirectory($path, 0777, true, true);
        }
        
        if ($typeExt == 'mp4' || $typeExt == 'mpeg' || $typeExt == 'avi'){
            $ext = 'mp4';
            $filename  = $name.'.'.$ext;           
        } else {
            $ext = 'docx';
            $filename  = $name.'.'.$ext;
        }
        
        file_put_contents($path.$filename, $data);

        return tenant_asset('recordedVideo/'.$filename);
     
    }

    /***************
     * Delete Content
     */
    public function deleteContent(Request $request){

        $lesson = RecordedVideo::where('id', $request->input('lsid'))->first();
        $contentData = json_decode($lesson->content, true);

        if($request->input('type') == 'word'){
            $url = $contentData['word'][$request->input('index')];
        } else {
            $url = $contentData['video'][$request->input('index')];
        }

        $name = substr($url, strrpos($url, '/') + 1);

         ///////get the file dir of tenant previous image
         $file = str_replace(url('/tenancy/assets/'), "", $url);
 
         ////if condition to check if image exist and if it exist it should delete it
         if (file_exists(storage_path('app/public' . $file))) {
             unlink(storage_path('app/public' . $file));
         }

         $request->input('type') == 'word' ? array_splice($contentData['word'], $request->input('index'), 1) : array_splice($contentData['video'], $request->input('index'), 1);

         $content = ['video' => $contentData['video']];
         $lesson->content = json_encode($content);
         $lesson->save();

         activity()
            ->withProperties([
                                     
            ])
            ->log('Deleted recorded video content.');

    }

    /***********
     * Function to get recorded rating
     */
    public function GetRatingCat()
    {
        $ratingCat = Rating::where('package_code', 'recorded_class')->get();

        return $ratingCat;
    }


    /***************
     * function to save student rating
     */
    public function saveRating(Request $request){

        $lesson = RecordedVideo::find($request->input('lsid'));

        foreach($request->input('rateCat') as $data){
            $ratings = $lesson->UserRatings()
                    ->firstOrNew([
                    'user_id' => Auth::user()->id,
                    'rating_id' => $data['id'],
                    ]);
                    $ratings->score = $data['rate'];
            $ratings->save();

        }
            
    }

    /*************
     * FUnction to activate lesson note
     */
    public function activate(Request $request){

        RecordedVideo::where('id', $request->get('id'))
            ->update([
                'status' => $request->get('status')
            ]);
            

        activity()
        ->withProperties([

        ])
        ->log('Activated a lesson');
        
        return true;
    }

    /*********************
     * 
     * function to store studentjoined class
     */
    public function studentJoined(Request $request){
        $lesson = RecordedVideo::find($request->input('lsid')); 
        
        $monitor =  $lesson->UserMonitor()
            ->firstOrNew([
                'user_id' => Auth::user()->id,
            ]);

        if ($monitor->parameters == null) {
            $monitor->parameters = json_encode(['joined' => true, 'engagement' => 0]);
        } else {
            $parameters = json_decode($monitor->parameters, true);
            $parameters['joined'] = true;
            $monitor->parameters = json_encode($parameters);
        }
        $monitor->save();

    }


    /**************
     * function to get settings
     */
    public function getSettings(){
        $subschool_id = Cookie::get('current_sub_school');
        $settings = RecordedVideoSetup::where('sub_school_id' ,$subschool_id)->first();

        if ($settings == null) {
            return 0;
        } else {
            return $settings;
        }
        
    }

    /****************
     * Update rating settings
     */
    public function updateSettings(Request $request){
        $subschool_id = Cookie::get('current_sub_school');
        $settings = RecordedVideoSetup::where('sub_school_id' ,$subschool_id)->first();

        if ($settings == null) {
            RecordedVideoSetup::create([
                'sub_school_id' => $subschool_id,
                'settings' => json_encode(['rating' => $request->input('value')])
            ]);
        } else {
            $set = json_decode($settings->settings, true);
            $set['rating'] = $request->input('value');
            $settings->settings = json_encode($set);
            $settings->save();
        }

        activity()
        ->withProperties([

        ])
        ->log('Updated the lesson note rating settings to ' . $request->input('value'));

    }
}
