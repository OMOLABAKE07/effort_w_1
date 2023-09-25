<?php

namespace App\Http\Controllers\App\Quiz;

use App\Http\Controllers\Controller;
use App\Tenant;
use App\Tenant\Classes;
use App\Tenant\Quiz\QuizCategory;
use App\Tenant\Quiz\QuizStyle;
use App\Tenant\Rating;
use App\Tenant\School;
use App\Tenant\SubSchool;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Inertia\Inertia;

class QuizSettingsController extends Controller
{
    public function QuizSettingsIndex()
    {
        return Inertia::render('App/Quiz/Settings/Index');

    }

    //func to add categories
    public function AddCategory(Request $request)
    {
        $subschool_id = Cookie::get('current_sub_school');
        $validated = $request->validate([
            'cat_name' => 'required',
            'status' => 'required',
        ]);
        $create = QuizCategory::create([
            'name' => $request->input('cat_name'),
            'status' => $request->input('status'),
            'sub_school_id' => $subschool_id,

        ]);
        activity()
            ->withProperties(['name' => $request->input('cat_name'), 'status' => $request->input('status')])
            ->log('Created a Quiz Category' );
    }

    //func to get categories
    public function GetCategory()
    {
        $subschool_id = Cookie::get('current_sub_school');
        $categories = QuizCategory::where('sub_school_id', $subschool_id)->get();

        return $categories;
    }

    //func to edit category
    public function EditCategory(Request $request)
    {
        $subschool_id = Cookie::get('current_sub_school');
        $editCat = QuizCategory::where('id', $request->input('id'));

        $validated = $request->validate([
            'name' => 'required',
            'status' => 'required',
        ]);

        $editCat->update([
            'name' => $request->input('name'),
            'status' => $request->input('status'),
            'sub_school_id' => $subschool_id,
        ]);
        activity()
            ->withProperties(['name' => $request->input('name'), 'status' => $request->input('status')])
            ->log('Updated a Quiz Category');
    }

    //func manage cat Status
    public function manage_cat_status(Request $request)
    {
        $status = QuizCategory::where('id', $request->input('id'));

        $status->update([
            'status' => $request->input('status')
        ]);
    }

    //func to get quiz styles
    public function GetStyle()
    {
        $subschool_id = Cookie::get('current_sub_school');
        $styles = QuizStyle::where('sub_school_id', $subschool_id)->get();

        return $styles;
    }

    //func manage style Status
    public function manage_style_status(Request $request)
    {
        $status = QuizStyle::where('id', $request->input('id'));

        $status->update([
            'status' => $request->input('status')
        ]);
    }

    //fun to seed quiz settings for already existing schools
    public function seedQuizSetup()
    {
        // $tenant = Tenant::all(); //get all schools

        Tenant::chunk(500, function($tenant) {
            foreach ($tenant as $key => $t) { ///loop through all the schoools
                $tent = Tenant::find($t->id); // for each of the schoool create a new initialisation
                tenancy()->initialize($tent); //set the database configuration to the initialized schoool

                $subschs = SubSchool::all();
                foreach ($subschs as $key => $ss) {
                   $this->seed_quiz($ss->id);
                }
                tenancy()->end();
            }
        });
        return 'success';
    }

    //fun to seed quiz ratings for already existing schools
    public function seedQuizRating()
    {
        // $tenant = Tenant::all(); //get all schools

        Tenant::chunk(500, function($tenant) {
            foreach ($tenant as $key => $t) { ///loop through all the schoools
                $tent = Tenant::find($t->id); // for each of the schoool create a new initialisation
                tenancy()->initialize($tent); //set the database configuration to the initialized schoool

                $subschs = School::all();
                foreach ($subschs as $key => $ss) {
                    $this->seed_quiz_rating($ss->id);
                }
                tenancy()->end();
            }
        });
        return 'success';
    }

    //delete category
    public function deleteCat(Request $request){
        $id = $request->get('id');

        $delete = QuizCategory::where('id', $id)->has('quizzes')->first();
        if($delete){
            return response()->json(['message' => 'Quiz attached to a category'], 422);
        } else {
            $delete = QuizCategory::where('id', $id)->first();

            activity()
            ->withProperties(['category' => $delete])
            ->log('Deleted a Quiz Category');

            $delete->delete();

        }

    }



    /*
function to seed quiz setup for already existing schools
*/
 function seed_quiz($subschid)
{
     //insert record to quiz category table
     $quiz_category = [
        ['name' => 'Staff','code' => 'staff', 'status' => 'active','sub_school_id'=>$subschid],
        ['name' => 'Prospective Student','code' => 'pros', 'status' => 'active','sub_school_id'=>$subschid],
    ];

    $classes = Classes::whereHas('division', function (Builder $query) use ($subschid) {
        $query->where('sub_school_id', $subschid);
    })->get()->toArray();

    foreach($classes as $c) {
        $class_name = $c['class_name'];
        $arr = ['name' => $class_name, 'code' =>  $class_name, 'status' => 'active','sub_school_id' => $subschid];
        array_push($quiz_category, $arr);
    }

    foreach($quiz_category as $value){
        QuizCategory::firstOrCreate([
            'name' => $value['name'],
            'code' => $value['code'],
            'status' => $value['status'],
            'sub_school_id' => $value['sub_school_id'],
        ]);
    }

    //insert record to quiz style table
    $quiz_style = [
        ['name' => 'Multiple Choice (Tiles)','status' => 'active','sub_school_id'=>$subschid],
        ['name' => 'Multiple Choice (List)','status' => 'active','sub_school_id'=>$subschid],
        ['name' => 'True or False','status' => 'active','sub_school_id'=>$subschid],
        ['name' => 'Multiple Choice (Shapes)','status' => 'active','sub_school_id'=>$subschid],
    ];

    foreach($quiz_style as $value){
        QuizStyle::firstOrCreate([
            'name' => $value['name'],
            'status' => $value['status'],
            'sub_school_id' => $value['sub_school_id'],
        ]);
    }
}

/*
function to seed quiz rating for already existing schools
*/
function seed_quiz_rating()
{
    //insert quiz rating category record to ratings table
    $quiz_rating_category = [
        ['name' => 'Quiz Clarity','package_code' => 'quiz'],
        ['name' => 'General Experience','package_code' => 'quiz'],
    ];

        foreach($quiz_rating_category as $value){
            Rating::firstOrCreate([
                'name' => $value['name'],
                'package_code' => $value['package_code'],
            ]);
        }
}
}
