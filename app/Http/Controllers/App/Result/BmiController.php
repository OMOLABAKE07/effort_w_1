<?php

namespace App\Http\Controllers\App\Result;

use App\Http\Controllers\Controller;
use App\Tenant\BmiParameters;
use App\Tenant\StudentRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BmiController extends Controller
{
    //

    public function bmiComment(Request $request) {
        $bmiParameters = $request->validate([
            'startTermWeight'=> 'required',
            'endTermWeight'=> 'required',
            'startTermHeight'=> 'required',
            'endTermHeight'=> 'required',
            'cleanliness'=> 'required',
        ]);

        $registration = StudentRegistration::where('id', $request->st_reg_id)->first();

        $createOrUpdateBmiComment = BmiParameters::firstOrNew([
            'user_id' => $registration->user_id,
            'session_term_id' => $registration->session_term_id,
        ]);

        $createOrUpdateBmiComment->startTermWeight =  $request->startTermWeight;
        $createOrUpdateBmiComment->endTermWeight = $request->endTermWeight;
        $createOrUpdateBmiComment->startTermHeight = $request->startTermHeight;
        $createOrUpdateBmiComment->endTermHeight = $request->endTermHeight;
        $createOrUpdateBmiComment->cleanliness = $request->cleanliness;

        $createOrUpdateBmiComment->save();

        $data = [
            'startTermWeight' =>  $request->startTermWeight,
            'endTermWeight' => $request->endTermWeight,
            'startTermHeight' => $request->startTermHeight,
            'endTermHeight' => $request->endTermHeight,
            'cleanliness' => $request->cleanliness,
        ];

        return $data;
    }


    public function showBmiComments(Request $request)
    {
        $Bmi = BmiParameters::where('user_id', $request->user_id)->where('session_term_id' , $request->session_term_id)->first();
        return $Bmi;

    }
}
