<?php

namespace App\Http\Controllers\App\HomeWork;

use Inertia\Inertia;
use App\Tenant\Rating;
use App\Tenant\Classes;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cookie;
use App\Tenant\Homework\HomeworkCategory;
use Illuminate\Database\Eloquent\Builder;

class HomeworkSettingsController extends Controller
{
    public function HomeworkSettingsIndex()
    {
        return Inertia::render('App/HomeWork/Settings/Index');  
    }

    //func to get categories
    public function GetCategory()
    {
        $subschool_id = Cookie::get('current_sub_school');
        $categories = HomeworkCategory::where('sub_school_id', $subschool_id)->get();

        return $categories;
    }

    //seed homework/rating categories and 
    public function seedHomeworkCategories()
    {
        $subschid = Cookie::get('current_sub_school');
        //insert record to Homework category table
     $Homework_category = [
         ['name' => 'General','code' => 'gen', 'status' => 'active','sub_school_id'=>$subschid],               
        ['name' => 'Staff','code' => 'staff', 'status' => 'active','sub_school_id'=>$subschid],          
        ['name' => 'Prospective','code' => 'pros', 'status' => 'active','sub_school_id'=>$subschid],  
    ];

    $classes = Classes::whereHas('division', function (Builder $query) use ($subschid) {
        $query->where('sub_school_id', $subschid);
    })->get()->toArray();

    foreach($classes as $c) {
        $class_name = $c['class_name'];
        $arr = ['name' => $class_name, 'code' =>  $class_name, 'status' => 'active','sub_school_id' => $subschid]; 
        array_push($Homework_category, $arr);
    }
    
    foreach($Homework_category as $value){
        HomeworkCategory::firstOrCreate([
            'name' => $value['name'],
            'code' => $value['code'],
            'status' => $value['status'],
            'sub_school_id' => $value['sub_school_id'],
        ]);
    }

    //insert homework rating category record to ratings table
    $homework_rating_category = [
        ['name' => 'Homework Clarity','package_code' => 'homework'],          
        ['name' => 'General Experience','package_code' => 'homework'],   
    ];
    
        foreach($homework_rating_category as $value){
            Rating::firstOrCreate([
                'name' => $value['name'],
                'package_code' => $value['package_code'],
            ]);
        }

    return true;
    }

    //func to add categories
    public function AddCategory(Request $request)
    {
        $subschool_id = Cookie::get('current_sub_school');
        $validated = $request->validate([
            'cat_name' => 'required',
            'status' => 'required',
        ]);
        $create = HomeworkCategory::create([
            'name' => $request->input('cat_name'),
            'status' => $request->input('status'),
            'sub_school_id' => $subschool_id,

        ]);
        activity()
            ->withProperties(['name' => $request->input('cat_name'), 'status' => $request->input('status')])
            ->log('Created a homework Category' );
    }

    //func to edit category
    public function EditCategory(Request $request)
    {
        $subschool_id = Cookie::get('current_sub_school');
        $editCat = HomeworkCategory::where('id', $request->input('id'));
        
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
            ->log('Updated a Homework Category');
    }

    //func manage cat Status
    public function manage_cat_status(Request $request)
    {
        $status = HomeworkCategory::where('id', $request->input('id'));

        $status->update([
            'status' => $request->input('status')
        ]);
    }

    //delete category
    public function deleteCat(Request $request){
        $id = $request->get('id');

        $delete = HomeworkCategory::where('id', $id)->has('homeworks')->first();
        if($delete){
            
            return response()->json(['message' => 'Homework Category already in use'], 422);

        } else {
            $delete = HomeworkCategory::where('id', $id)->first();

            activity()
                ->withProperties(['category' => $delete])
                ->log('Deleted a Homework Category');

            $delete->delete();
            
        }

    }









}
