<?php

namespace App\Http\Controllers\App\Quiz;

use App\Http\Controllers\Controller;
use App\Tenant\Quiz\Quiz;
use App\Tenant\Rating;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RateQuizController extends Controller
{
    //func to get rating categories
    public function GetRatingCat()
    {
        $ratingCat = Rating::where('package_code', 'quiz')->get();

        return $ratingCat;
    }

    //func to save rating for a quiz
    public function SaveStudentRating(Request $request)
    {
        $class = Quiz::find($request->input('quiz_id'));
        foreach($request->input('rateCat') as $data){
            $ratings = $class->QuizRatings()
                    ->firstOrNew([
                        'user_id' => Auth::user()->id,
                        'rating_id' => $data['id'],
                    ]);
                    $ratings->score = $data['rate'];
            $ratings->save();
        }
    }
}
