<?php

namespace App\Http\Controllers\App\Phet;

use App\Http\Controllers\Controller;
use App\PhetSimulationLinks;
use App\PhetSubject;
use App\PhetTopics;
use App\Tenant\Phet\Client\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class ClientController extends Controller
{
    public function index()
    {
        return Inertia::render('App/Phet/User/Index.vue');
    }

    public function showSimulation()
    {
        return Inertia::render('App/Phet/User/ViewSimulation.vue');
    }

    public function show()
    {
        $sims = PhetSimulationLinks::join('phet_topics as pt', 'pt.id', 'phet_simulation_links.phet_topic_id')
        ->join('phet_subjects as ps', 'ps.id', 'pt.phet_subject_id')
        ->select("phet_simulation_links.*", "pt.topic","ps.subject_name","ps.subject_code")->where('phet_simulation_links.status', 'active');
        if(request()->has('filters')) {
            if(!is_null(request()->input("filters.phet_subject_id"))) {
                $sims->where('pt.phet_subject_id', request()->input("filters.phet_subject_id"));
            }
            if(!is_null(request()->input("filters.sub_topic"))) {
                $sims->where('phet_simulation_links.sub_topic', 'like', '%'.request()->input("filters.sub_topic").'%');
            }
        }
        $sims = $sims->orderBy('phet_simulation_links.created_at', 'desc')->paginate(40);

        return response($sims, 200);
    }


    public function streamPhetSim()
    {
        $user = Auth::user();
        $data = Activity::firstOrNew(
            [
                'user_id' => request()->user_id,
                'sim_link' => request()->sim_link,
            ],
            [
                'user_id' => request()->user_id,
                'sim_link' => request()->sim_link
            ]
        );
       $data->watch_count +=1;
       
       if($data){
           activity()->log('with email (' . $user->email . ') and phone number ('. $user->phone .') viewed phet simulation video ');
        }

        $data->save();
        return response('Ok..', 200);
    }


    public function streamedPhetSim($id)
    {
        $data =  Activity::where(['user_id' => $id, 'sim_link' => request()->sim_link])->select('watch_count', 'updated_at')->first();

       
        
        return response(
           $data,
            200
        );

    }

    public function all_subjects()
    {
        $allSubjects = PhetSubject::select("phet_subjects.*");
        if(request()->has("clientRequest") && request()->has("clientRequest")) return $allSubjects->where('phet_subjects.status', 'active')->orderBy('phet_subjects.created_at', 'desc')->get();

        if(request()->has("filters")) {
            if(!is_null(request()->input("filters.search"))){
                $allSubjects->where('subject_name', 'LIKE', '%' .request()->input("filters.search").'%');
            }
        }
        return $allSubjects->orderBy('phet_subjects.created_at', 'desc')->paginate(2);
    }

    public function all_topic()
    {
        $allTopic = PhetTopics::join('phet_subjects as ps', 'ps.id', 'phet_topics.phet_subject_id')
        ->select("phet_topics.*", "ps.subject_name")->orderBy('phet_topics.created_at', 'desc');

        if(request()->has("activeStatus")) return response( $allTopic->where('phet_topics.status', 'active')->orderBy('phet_topics.created_at', 'desc')->get(),200);

        if(request()->has("filters")){
            if(!is_null(request()->input("filters.search"))) {
                $allTopic->where('topic', request()->input("filters.search"));
            }
        }
        return $allTopic->paginate(40);
    }

}
