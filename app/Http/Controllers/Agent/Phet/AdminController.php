<?php

namespace App\Http\Controllers\Agent\Phet;

use App\Http\Controllers\Controller;
use App\PhetSimulationLinks;
use App\PhetSubject;
use App\PhetTopics;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return Inertia::render('App/Phet/Admin/SubjectaAndSims/Index.vue');
    }

    // public function divisions()
    // {
    //    return DB::table("divisions")->where('status', 'active')->get();

    // }


    public function all_subjects()
    {
        $allSubjects = DB::table("phet_subjects")->select("phet_subjects.*");
        if(request()->has("clientRequest") && request()->has("clientRequest")) return $allSubjects->where('phet_subjects.status', 'active')->orderBy('phet_subjects.created_at', 'desc')->get();

        if(request()->has("filters")) {
            if(!is_null(request()->input("filters.search"))){
                $allSubjects->where('subject_name', 'LIKE', '%' .request()->input("filters.search").'%');
            }
        }
        return $allSubjects->orderBy('phet_subjects.created_at', 'desc')->paginate(20);
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function create_subject()
    {
        request()->validate([
            'subject_code' => 'required',
            'subject_name' => 'required'
        ]);

        $duplicate = PhetSubject::where(['subject_name' => request()->subject_name])->get();
        
        if(count($duplicate) > 0) return response('Duplicate entry for Subject name and Admission', 405);
        $create_subject = PhetSubject::create([
            'subject_name' => request()->subject_name,
            'subject_code' => request()->subject_code,
            'status' => request()->status ?? 'active'
        ]);

        if($create_subject){
            activity()->log('Created ' . request()->subject_name. ' as a new Phet Subject');
        }

        if($create_subject) return response('Phet Subject created Successfully', 200);
        return response('Unable to create Phet Subject please try again later', 500);
    }

    public function edit_subject()
    {
        request()->validate([
            'subject_code' => 'required',
            'subject_name' => 'required'
        ]);

        $editPhetSubject = PhetSubject::where('id', request()->id)->update([
            'subject_name' => request()->subject_name,
            'subject_code' => request()->subject_code,
            'status' => request()->status ?? 'active'
        ]);

        if($editPhetSubject){
            activity()->log('Edited ' . request()->subject_name. ' as a Phet Subject');
        }

        if($editPhetSubject) return response('Phet subject updated Successfully', 200);
        return response('Unable to update Topic please try again later', 500);
    }
    public function delete_subject()
    {
        request()->validate([
            'id' => 'required'
        ]);

        try {
            $deletePhetSubject = PhetSubject::where('id', request()->id)->delete();
            return response('Phet subject deleted Successfully', 200);
        } catch (\Throwable $th) {
            return response($th, 405);
        }
       
        if($deletePhetSubject){
            activity()->log('Deleted Phet Subject');
        }
      
    }


    public function all_topic()
    {
        $allTopic = DB::table("phet_topics")->join('phet_subjects as ps', 'ps.id', 'phet_topics.phet_subject_id')
        ->select("phet_topics.*", "ps.subject_name")->orderBy('phet_topics.created_at', 'desc');

        if(request()->has("activeStatus")) return response( $allTopic->where('phet_topics.status', 'active')->orderBy('phet_topics.created_at', 'desc')->get(),200);

        if(request()->has("filters")){
            if(!is_null(request()->input("filters.search"))) {
                $allTopic->where('topic', request()->input("filters.search"));
            }
        }
        return $allTopic->paginate(20);
    }

    public function create_topic()
    {
        request()->validate([
            'topic' => 'required',
            'phet_subject_id' => 'required',
            'status' => 'required',
        ]);

        $create_topic = PhetTopics::create([
            'topic' => request()->topic,
            'phet_subject_id' => request()->phet_subject_id,
            'status' => request()->status ?? 'active'
        ]);

        if($create_topic){
            activity()->log('Created ' . request()->topic. ' as a new Phet Subject Topic');
        }



        if($create_topic) return response('Phet topic created Successfully', 200);
        return response('Unable to create Topic please try again later', 500);
    }


    public function edit_topic()
    {
        request()->validate([
            'topic' => 'required',
            'phet_subject_id' => 'required',
        ]);

        $editPhetSubject = DB::table("phet_topics")->where('id', request()->id)->update([
            'topic' => request()->topic,
            'phet_subject_id' => request()->phet_subject_id,
            'status' => request()->status ?? 'active',
        ]);

        if($editPhetSubject){
            activity()->log('Edited ' . request()->topic. ' Phet Subject Topic');
        }

        if($editPhetSubject) return response('Phet topic updated Successfully', 200);
        return response('Unable to update Topic please try again later', 500);
    }

    public function delete_topic()
    {
        request()->validate([
            'id' => 'required'
        ]);

        try {
            $deletePhetSubject = DB::table("phet_topics")->where('id', request()->id)->delete();
            return response('Phet topic deleted Successfully', 200);
        } catch (\Throwable $th) {
            return response($th, 405);
        }

        
        if($deletePhetSubject){
            activity()->log('Deleted Phet Subject Topic');
        }
       
      
    }

    // Simulation Link
    public function simulation_link_index()
    {
        return Inertia::render('App/Phet/Admin/SimulationLink/Index.vue');

    }

    public function all_simulation_links()
    {
        $allSimLinks = DB::table("phet_simulation_links")->join('phet_topics as pt', 'pt.id', 'phet_simulation_links.phet_topic_id')
        ->join('phet_subjects as ps', 'ps.id', 'pt.phet_subject_id')
        ->select("phet_simulation_links.*", "pt.topic","ps.subject_name")->orderBy('phet_simulation_links.created_at', 'desc');

        if(request()->has("filters")) {
            if(!is_null(request()->input("filters.search"))) {
               $allSimLinks->where("sub_topic", "like", "%".request()->input('filters.search')."%") ;
            }
        }
        return $allSimLinks->paginate(20);
    }

    public function create_simulation_link()
    {
        request()->validate([
            'sub_topic' => 'required',
            'phet_topic_id' => 'required',
            'status' => 'required',
        ]);

        $create_topic = new PhetSimulationLinks;
        $create_topic->sub_topic = request()->sub_topic;
        $create_topic->phet_topic_id = request()->phet_topic_id;
        $create_topic->link = request()->link;
        $create_topic->status = request()->status ?? 'active';

        if($create_topic){
            activity()->log('Created ' . request()->sub_topic. ' Phet Subject Topic Link');
        }

        if($create_topic->save()) return response('Phet Simulation link created Successfully', 200);
        return response('Unable to create Phet Simulation link  please try again later', 500);
    }


    public function edit_simulation_link()
    {
        request()->validate([
            'sub_topic' => 'required',
            'phet_topic_id' => 'required',
            'link' => 'required',
        ]);

        $editPhetSimulationLink = DB::table("phet_simulation_links")->where('id', request()->id)->update([
            'sub_topic' => request()->sub_topic,
            'phet_topic_id' => request()->phet_topic_id,
            'link' => request()->link,
            'status' => request()->status ?? 'active',
        ]);

        if($editPhetSimulationLink){
            activity()->log('Edited ' . request()->sub_topic. ' SImulation Link');
        }

        if($editPhetSimulationLink) return response('Phet simulation link updated Successfully', 200);
        return response('Unable to update Simulation link please try again later', 500);
    }

    public function delete_simulation_link()
    {
        request()->validate([
            'id' => 'required'
        ]);

        try {
            $delete = DB::table("phet_simulation_links")->where('id', request()->id)->delete();
            return response('Phet topic deleted Successfully', 200);
        } catch (\Throwable $th) {
            return $th;
        }

        if($delete){
            activity()->log('Deleted Phet SImulation Link');
        }
       
      
    }
}
