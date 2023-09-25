<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;

class QuizCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    // public function run()
    // {
    //     DB::table('quiz_categories')->insert($this->quizCategory());
    // }

    // private function quizCategory(){
    //     $subschool_id = Cookie::get('current_sub_school');

    //     return $ratings = array(
    //         array('name' => 'General','code' => 'gen', 'status' => 'active','sub_school_id'=>$subschool_id),          
    //         array('name' => 'Science','code' => 'sci', 'status' => 'active','sub_school_id'=>$subschool_id),          
    //         array('name' => 'Arts','code' => 'art', 'status' => 'active','sub_school_id'=>$subschool_id),           
    //         array('name' => 'Humanities','code' => 'hum', 'status' => 'active','sub_school_id'=>$subschool_id),          
    //         array('name' => 'Commercial','code' => 'com', 'status' => 'active','sub_school_id'=>$subschool_id),           
        
    //     );
        

    // }
}
