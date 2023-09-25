<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class FrequentlyAskedQuestionsController extends Controller
{
    public function index()
    {
        return Inertia::render('Agent/FrequentlyAskedQuestions/index');
    }

    public function create(Request $request)
    {
        ////Input validation

        // dd($request->all());

        $validatedData = $request->validate([
            // 'name' => 'required | unique:plans',
            'question' => 'required',
            'answer' => 'required',
            'status' => 'required'
        ]);

        dd($validatedData);

        /////Here the plan is added to database after the data has been validated
        $data = array("students_limit" => $request->input('students_limit'));
        Plan::create([
            'name' => $request->input('name'),
            'description' => $request->input('description'),
            'price' => $request->input('price'),
            'status' => $request->input('status'),
            'data' => json_encode($data)
        ]);

        return Redirect::route('agent.plan')->with('success', 'Your changes are saved now.');
    }
}
