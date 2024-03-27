<?php

namespace App\Http\Controllers\App\Result\Upload;

use App\Http\Controllers\Controller;
use App\Tenant\Programme;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

use Inertia\Inertia;

class ResultMessagingController extends Controller
{
    private $subschid;

    public function __construct()
    {
        $this->subschid = Cookie::get('current_sub_school');
    }
    public function result_message_index()
    {
        return Inertia::render('App/Result/Uploads/ResultMessage/Index');
    }
    public function result_message()
    {
        return Inertia::render('App/Result/Uploads/ResultMessage/MailResult');
    }


    //  function to get programme
    public function get_programme_result_message()
    {
        $user = Auth::user();
        $sess_term = getActiveTerm($this->subschid);
        $active_session_term_id = $sess_term->id;

        if ($user->hasRole('admin') || in_array($user->is_admin, ['1', '2'])) {
            $programme = Programme::join('divisions as d', 'programmes.division_id', '=', 'd.id')
                ->select('programmes.*')
                ->where('d.sub_school_id', $this->subschid)->get();
        } else if (($user->is_admin == null) && $user->hasRole('classteacher')) {
            $teacher_id = $user->id;
            $programme = DB::table('class_teachers as cls_teacher')
                ->join('class_descriptions as cd', 'cd.id', '=', 'cls_teacher.class_description_id')
                ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                ->join('programmes as prog', 'prog.id', '=', 'pc.program_id')
                ->join('divisions as d', 'prog.division_id', '=', 'd.id')
                ->select('prog.*')
                ->where([
                    'cls_teacher.user_id' => $teacher_id,
                    'cls_teacher.session_term_id' => $active_session_term_id,
                    'd.sub_school_id' => $this->subschid
                ])->distinct()->get();
        }
        return $programme;
    }

    //  function to get classes
    public function get_all_classes_result_message(Request $request)
    {
        $user = Auth::user();
        $sess_term = getActiveTerm($this->subschid);
        $active_session_term_id = $sess_term->id;
        $prog_id = $request->progId;


        if ($user->hasRole('admin') || in_array($user->is_admin, ['1', '2'])) {
            $classes = DB::table('program_class as pc')
                ->join('class_descriptions as cd', 'cd.program_class_id', '=', 'pc.id')
                ->join('classes as c', 'c.id', '=', 'pc.class_id')
                ->join('divisions as d', 'c.division_id', '=', 'd.id')
                ->select('cd.id as class_description_id', 'c.class_name', 'cd.arm_name', 'c.id as cID')
                ->where(['pc.program_id' => $prog_id, 'd.sub_school_id' => $this->subschid])->orderBy('c.class_name')->get();
        } else if (($user->is_admin == null) && $user->hasRole('classteacher')) {

            $teacher_id = $user->id;

            $classes = DB::table('class_teachers as ct')
                ->join('class_descriptions as cd', 'cd.id', '=', 'ct.class_description_id')
                ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                ->join('programmes as prog', 'prog.id', '=', 'pc.program_id')
                ->join('classes as c', 'c.id', '=', 'pc.class_id')
                ->join('divisions as d', 'c.division_id', '=', 'd.id')
                ->select('ct.class_description_id', 'c.class_name', 'cd.arm_name')
                ->where([
                    'ct.user_id' => $teacher_id,
                    'd.sub_school_id' => $this->subschid,
                    'ct.session_term_id' => $active_session_term_id,
                    'pc.program_id' => $prog_id
                ])->distinct()->orderBy('c.class_name')->get();
            // dd($classes);
        }
        return $classes;
    }
}
