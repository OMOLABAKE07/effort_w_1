<?php

namespace App\Http\Controllers\App\Result;

use App\Http\Controllers\Controller;
use App\Tenant\Result\ResultComment;
use App\Tenant\Result\ResultCommentBank;
use App\Tenant\Result\ResultCommentNomenclature;
use App\Tenant\StudentRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Inertia\Inertia;

class ResultCommentController extends Controller
{
    //func to add teachers comment
    public function TeacherComment(Request $request)
    {
        StudentRegistration::where('id', $request->st_reg_id)->update([
            'class_teachers_comment' => $request->comment
        ]);

        return $request->comment;
    }

    //func to add head of school comment
    public function AdminComment(Request $request)
    {
        StudentRegistration::where('id', $request->st_reg_id)->update([
            'hos_comment' => $request->comment
        ]);

        return $request->comment;
    }

    /***
     *
     * Result comment bank
     *
     * */

     //render comment bank view
    public function ComBankIndex()
    {
        Return Inertia::render('App/Result/CommentBank/Index');
    }

    //get comments from bank in comments bank
    public function getComment(Request $request)
    {
        $comments = ResultCommentBank::where('user_id', Auth::user()->id);

        //check if filter is selected
        if ($request->has('filters')) {
            if (!is_null($request->input('filters.type'))) {
                $comments->where('type',$request->input('filters.type'));

            }
        }

        return $comments->orderBy('updated_at','desc')->paginate(10);
    }

    //add comment to comment bank
    public function createComment(Request $request)
    {
        $validatedData = $request->validate([
            'comment' => 'required',
            'type' => 'required'
        ]);

        $create = ResultCommentBank::create([
            'comment' => $request->input('comment'),
            'type' => $request->input('type'),
            'user_id' => Auth::user()->id,
        ]);
        return true;
    }

    //edit comment in comment bank
    public function editComment(Request $request)
    {
        $validatedData = $request->validate([
            'comment' => 'required',
            'type' => 'required'
        ]);

        $edit = ResultCommentBank::where('id', $request->input('id'));

        $edit->update([
            'comment' => $request->input('comment'),
            'type' => $request->input('type'),
        ]);

        return true;
    }

    //get comments from bank in comments bank
    public function getTeacherComment(Request $request)
    {
        $comments = ResultCommentBank::where('user_id', Auth::user()->id);

        //check if filter is selected
        if ($request->has('filters')) {
            if (!is_null($request->input('filters.type'))) {
                $comments->where('type',$request->input('filters.type'));

            }
        }

        return $comments->orderBy('updated_at','desc')->get();
    }

    //get result nomenclature
    public function getNomenclature(Request $request)
    {
        $subschid = Cookie::get('current_sub_school');

        $nomenclature = ResultCommentNomenclature::where('sub_school_id', $subschid)->get();

        return $nomenclature;
    }

    //sync result nomenclature
    public function syncNomenclature(Request $request)
    {
        $subschid = Cookie::get('current_sub_school');

            //insert record to result nomenclature table
        $nomenclatures = [
            ['name' => 'Head of School','status' => 'active','sub_school_id'=>$subschid],
            ['name' => 'Class Teacher','status' => 'active','sub_school_id'=>$subschid],
        ];

        foreach($nomenclatures as $value){
            ResultCommentNomenclature::firstOrCreate([
                'position_name' => $value['name'],
                'status' => $value['status'],
                'sub_school_id' => $value['sub_school_id'],
            ]);
        }
        return true;
    }

    //edit nomenclature
    public function editNomenclature(Request $request)
    {
        $nomenclature = ResultCommentNomenclature::where('id', $request->input('id'));
        $subschid = Cookie::get('current_sub_school');


        $validated = $request->validate([
            'position_name' => 'required',
            'status' => 'required',
        ]);

        $nomenclature->update([
            'position_name' => $request->input('position_name'),
            'status' => $request->input('status'),
            'sub_school_id' => $subschid,
        ]);

        return true;
    }

    //  change principal signature
    public function upload_principal_signature(Request $request)
    {
        $nomenclature = ResultCommentNomenclature::where('id', $request->input('nomenclature.id'))->first();

        $nomenclature->signature = $request->signature;
        $nomenclature->save();

        return true;
    }

}
