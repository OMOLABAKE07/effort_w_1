<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Tenant\Result\SubjectGroupResult;
use App\Tenant\StaffSubject;
use App\Tenant\Subject;
use App\Tenant\SubjectGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class SubjectGroupController extends Controller
{
    private $subschid;

    public function __construct()
    {
        $this->subschid = Cookie::get('current_sub_school');
    }
    public function createSubjectGroup(Request $request)
    {
        $sesterm = getActiveTerm($this->subschid);
        $validatedData = $request->validate([
            'name' => 'required',
            'prog_id' => 'required',
            'unit' => 'required',
            'mark' => 'required',
        ]);
        if ($request->has('subject')) {
            $subj_id = [];
            foreach ($request->input('subject') as $key => $subj) {
                array_push($subj_id, (int)$subj['id']);
                StaffSubject::where(['subject_id'=> $subj['id'], 'programme_id'=> $request->input('prog_id'),
                    'session_term_id'=> $sesterm->id
                ])->update([
                    'teacher_submit'=>'no'
                ]);
            }
             $subject_group = SubjectGroup::create([
                'programme_id' => $request->input('prog_id'),
                'name' => $request->input('name'),
                'unit' => $request->input('unit'),
                'pass_mark' => $request->input('mark'),
                'subject_id' => json_encode($subj_id),
            ]);

            if($subject_group){
                activity()->log(' Added ' . $request->input('name') .' As A Subject Group');
             }

            return true;
        }
        else {
            return response()->json(['message' => 'No subject was selected'], 422);
        }
    }

    //get subj group
    public function getSubjectGroup(Request $request)
    {
        $subject_group = SubjectGroup::where('programme_id',$request->input('progid'))->get();

        foreach ($subject_group as $key => $sub_grp) {
            $subjects =[];
            foreach (json_decode($sub_grp->subject_id) as $key => $sub_id) {
                $subj = Subject::where('id', $sub_id)->first();
                array_push($subjects, $subj);
            }
            $sub_grp->subjects = $subjects;
        }

        return $subject_group;

    }
    public function editSubjectGroup(Request $request)
    {
        // dd($request->all());

        $validatedData = $request->validate([
            'name' => 'required',
            'programme_id' => 'required',
            'unit' => 'required',
            'pass_mark' => 'required',
        ]);
        $sesterm = getActiveTerm($this->subschid);

        if ($request->input('subjects') != []) {
            $subj_id = [];
            foreach ($request->input('subjects') as $key => $subj) {
                array_push($subj_id, (int)$subj['id']);
                StaffSubject::where(['subject_id'=> $subj['id'], 'programme_id'=> $request->input('prog_id'),
                    // 'session_term_id'=> $sesterm->id
                ])->update([
                    'teacher_submit'=>'no'
                ]);
            }

            $subject_group = SubjectGroup::where('id', $request->input('id'))->first()->update([
                'programme_id' => $request->input('programme_id'),
                'name' => $request->input('name'),
                'unit' => $request->input('unit'),
                'pass_mark' => $request->input('pass_mark'),
                'subject_id' => json_encode($subj_id),
            ]);

            if($subject_group){
                activity()->log(' Edited '. $request->input('name') .' Subject Group');
             }


            return true;
        }
        else {
            return response()->json(['message' => 'No subject was selected'], 422);
        }
    }

    //delete subject group
    /**
     * Function to delete subject
     */
    public function deleteSubject(Request $request){
        SubjectGroupResult::where('subject_group_id', $request->get('id'))->delete();
        $subject = SubjectGroup::where('id', $request->get('id'))->delete();

        activity()
        ->withProperties($subject)
        ->log('Deleted subject group');
    }
}
