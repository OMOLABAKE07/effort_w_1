<?php

namespace App\Listeners;

use App\Events\SubSchoolCreated;
use App\Tenant\Classes;
use App\Tenant\Division;
use App\Tenant\Position;
use App\Tenant\Quiz\QuizCategory;
use App\Tenant\Quiz\QuizStyle;
use App\Tenant\Rating;
use App\Tenant\Stage;
use App\Tenant\SubSchool;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Queue\InteractsWithQueue;

class CreateDivisionListener
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  SubSchoolCreated  $event
     * @return void
     */
    public function handle(SubSchoolCreated $event)
    {
         $subschid = $event->subschool->id;
         $subschidType = $event->subschool->sub_sch_type;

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
                QuizStyle::create([
                    'name' => $value['name'],
                    'status' => $value['status'],
                    'sub_school_id' => $value['sub_school_id'],
                ]);
            }

        //insert quiz rating category record to ratings table
        $quiz_rating_category = [
            ['name' => 'Quiz Clarity','package_code' => 'quiz'],
            ['name' => 'General Experience','package_code' => 'quiz'],
        ];
            foreach($quiz_rating_category as $value){
                Rating::create([
                    'name' => $value['name'],
                    'package_code' => $value['package_code'],
                ]);
            }

        // record forn position table
        $position_data = [
            ['position_name'=>"Head Master/Mistress", 'abbreviate'=>'HM', 'status'=> 'active', "type" =>1],
            ['position_name'=>"Bursar", 'abbreviate'=>'BUR', 'status'=> 'active', "type" =>1],
            ['position_name'=>"Principal", 'abbreviate'=>'PR', 'status'=> 'active', "type" =>2],
            ['position_name'=>"Vice-Principal", 'abbreviate'=>'VP', 'status'=> 'active', "type" =>2],
            ['position_name'=>"Bursar", 'abbreviate'=>'BUR', 'status'=> 'active', "type" =>2],
            ['position_name'=>"Registrar", 'abbreviate'=>'REG', 'status'=> 'active', "type" =>2],
            ['position_name'=>"Principal", 'abbreviate'=>'PR', 'status'=> 'active', "type" =>3],
            ['position_name'=>"Vice-Principal", 'abbreviate'=>'VP', 'status'=> 'active', "type" =>3],
            ['position_name'=>"Bursar", 'abbreviate'=>'BUR', 'status'=> 'active', "type" =>3],
            ['position_name'=>"Registrar", 'abbreviate'=>'REG', 'status'=> 'active', "type" =>3],
            ['position_name'=>"Principal", 'abbreviate'=>'PR', 'status'=> 'active', "type" =>4],
            ['position_name'=>"Vice-Principal", 'abbreviate'=>'VP', 'status'=> 'active', "type" =>4],
            ['position_name'=>"Bursar", 'abbreviate'=>'BUR', 'status'=> 'active', "type" =>4],
            ['position_name'=>"Registrar", 'abbreviate'=>'REG', 'status'=> 'active', "type" =>4],
        ];

        $filteredPosition = array_filter($position_data, function($data) use($subschidType){
            return $subschidType == $data['type'];
        });

        foreach ($filteredPosition as $value) {

            Position::create([
                'sub_school_id' => $subschid,
                'position_name' => $value['position_name'],
                'abbreviate' => $value['abbreviate'],
                'is_sys' => 'yes',
                'status' => $value['status'],
            ]);
        }
        // insert record into the division table
        $divisions = [
            ['div_name'=>"Creche", 'div_title'=>'CRECHE', 'div_code'=> 'CRE', "type" =>1, 'status'=>'active'],
            ['div_name'=>"Kindergarten", 'div_title'=>'KG', 'div_code'=> 'KG', "type" =>1, 'status'=>'active'],
            ['div_name'=>"Nursery", 'div_title'=>'NUR', 'div_code'=> 'NUR', "type" =>1, 'status'=>'active'],
            ['div_name'=>"Primary", 'div_title'=>'PRY', 'div_code'=> 'PRY', "type" =>1, 'status'=>'active'],
            ['div_name'=>"Junior Secondary", 'div_title'=>'JSS', 'div_code'=> 'JSS', "type" =>2, 'status'=>'active'],
            ['div_name'=>"Senior Secondary", 'div_title'=>'SSS', 'div_code'=> 'SSS', "type" =>3, 'status'=>'active'],
            ['div_name'=>"Junior Secondary", 'div_title'=>'JSS', 'div_code'=> 'JSS', "type" =>4, 'status'=>'active'],
            ['div_name'=>"Senior Secondary", 'div_title'=>'SSS', 'div_code'=> 'SSS', "type" =>4, 'status'=>'active'],
        ];

        if($subschidType == 1){
            $schDiv = array_filter($divisions,function($div){
                return $div['type'] == 1;
            });
        }elseif($subschidType == 2){
            $schDiv =  array_filter($divisions,function($div){
                return $div['type'] == 2;
            });
        }elseif($subschidType == 3){
            $schDiv =  array_filter($divisions,function($div){
                return $div['type'] == 3;
            });
        }else {
            $schDiv =  array_filter($divisions,function($div){
                return $div['type'] == 4;
            });
        }


        foreach ($schDiv as $value) {
            Division::create([
                'div_name' => $value['div_name'],
                'sub_school_id' => $subschid,
                'div_title' => $value['div_title'],
                'div_code' => $value['div_code'],
                'status' => $value['status'],
            ]);

            // as soon as this loop creates a record in the division table, the division model emits an event to create program
        }

        $subschools = SubSchool::count();
        Stage::create([
            'sub_school_id' => $subschid,
        ]);

        if($subschools > 1){
            Stage::where('sub_school_id', $subschid)->update([
                'stage1' => '1'
            ]);
        }



        // after that emit an event to create programme
    }
}
