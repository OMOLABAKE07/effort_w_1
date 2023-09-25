<?php

namespace App\Http\Controllers;

use App\State;
use App\StateLga;
use App\Tenant;
use Illuminate\Http\Request;

class StateLgaController extends Controller
{
    /**
     * Get State Data
     */
    public function states()
    {
        return State::all();
    }

    public function getState(Request $request){
        return StateLga::where('id', $request->id)->first();
    }

    public function state(Request $request)
    {
        return State::where('id', 2);
    }


    public function lgas(Request $request, $id)
    {   
        if(!$id){
            return StateLga::all();
        }
        $state =  StateLga::where('state_id', $id)->with('state')->get();
        // dd($state);
        return $state;
    }
}
