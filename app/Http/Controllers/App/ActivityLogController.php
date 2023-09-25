<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Tenant\Staff;
use App\Tenant\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Spatie\Activitylog\Models\Activity;

class ActivityLogController extends Controller
{
    //function to render activity log page
    public function activitylog()
    {
        return Inertia::render('App/ActivityLog/Index');
    }
    //function to render single user page
    public function activitylogUser($id)
    {
        $user = User::where('id',$id)->first();
        return Inertia::render('App/ActivityLog/SingleUser',['user_id' => $id, 'username'=>$user->lname.' '.$user->fname ]);
    }

    //fuction to get all activities
    public function get_activity()
    {

        $activity_log = Activity::join('users as u', 'u.id', '=', 'causer_id')
                                ->select('activity_log.*', 'u.fname', 'u.lname', 
                                'u.mname')->orderBy('updated_at','desc')->paginate(8);
        
        foreach ($activity_log as $value) {
           $value->my_updated_at = $value->updated_at->diffForHumans();
        }
  
        return $activity_log;
    }

    // function to search user.......Returns 5 users at a time
    public function search_user(Request $request)
    {
        $user =[];
        if (!is_null($request->input('filters'))) {
            $searchData = $request->input('filters');
            $user = User::where('users.lname', 'like', "%$searchData%")
                            ->orWhere('users.fname', 'like', "%$searchData%")
                            ->orWhere('users.mname', 'like', "%$searchData%")->orderBy('lname', 'asc')
                            ->limit(5)->get();
        }
        return $user;
    }
    
    //function to get a single user's activity log via the user search box
    public function get_activity_User(Request $request, $id)
    {

        $activity_log = Activity::join('users as u', 'u.id', '=', 'causer_id')
                                ->select('activity_log.*', 'u.fname', 'u.lname', 
                                'u.mname')
                                ->where('u.id', $id)
                                ->orderBy('updated_at','desc')->paginate(10);
        
        foreach ($activity_log as $value) {
           $value->my_updated_at = $value->updated_at->diffForHumans();
        }
  
        return $activity_log;
    }

    //function to get a single user's activity log on a separate component
    public function get_User_activity(Request $request, $id)
    {

        $activity_log = Activity::join('users as u', 'u.id', '=', 'causer_id')
                                ->select('activity_log.*', 'u.fname', 'u.lname', 
                                'u.mname')
                                ->where('u.id', $id)
                                ->orderBy('updated_at','desc')->paginate(10);
        
        foreach ($activity_log as $value) {
           $value->my_updated_at = $value->updated_at->diffForHumans();
        }
        
        return $activity_log;
    }
}
