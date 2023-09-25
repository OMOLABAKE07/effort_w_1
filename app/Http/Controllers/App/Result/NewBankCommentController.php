<?php

namespace App\Http\Controllers\App\Result;

use Inertia\Inertia;
use Illuminate\Http\Request;
use App\Tenant\Result\ResultGrade;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Tenant\Result\CommentBank;
use App\Tenant\SessionTerm;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Database\Query\JoinClause;

class NewBankCommentController extends Controller
{
    private $subschid;
    public function __construct()
    {
        $this->subschid = Cookie::get('current_sub_school');
    }
    
    public function Index()
    {
        
        return Inertia::render('App/Result/NewComment/Index');
    }

    public function CommentBank(Request $request){
        $bank_comments = DB::table('comment_grades')
            ->leftJoin('comment_banks', function($q) {
                $q->on('comment_grades.id', '=', 'comment_banks.comment_grade_id');
                $q->where('user_id', Auth::user()->id);
            })
            ->select(
                'comment_grades.*',
                'comment_grades.id as rg_id',
                'comment_banks.user_id',
                'comment_banks.id as cmb_id',
                'comment_banks.comment_grade_id',
                'comment_banks.0-2 as comment1',
                'comment_banks.3-4 as comment2',
                'comment_banks.=5 as comment3',
                'comment_banks.gender'
            )
            ->orderBy('comment_grades.max_score', 'DESC')->get();

            return response()->json($bank_comments);
    }

    public function saveCommentBank(Request $request)
    {
        $user_id = Auth::id();
        $result_grade_id = $request->data['rg_id'];
        $comment0_2 = $request->data['comment1'];
        $comment3_4 = $request->data['comment2'];
        $comment5 = $request->data['comment3'];

        $comment = CommentBank::firstOrNew([
            'comment_grade_id' => $result_grade_id,
            'sub_school_id' => $this->subschid,
            'user_id' => $user_id
        ]);
        $comment->{"0-2"} = $comment0_2;
        $comment->{"3-4"} = $comment3_4;
        $comment->{"=5"} = $comment5;
        $comment->save();

        return response()->json(['message' => 'Comment saved successfully']);
    }
}
