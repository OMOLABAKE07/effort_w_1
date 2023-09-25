<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RatingCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('ratings')->insert($this->rateCategory());
    }

    private function rateCategory(){
        return $ratings = array(
            array('id' => '1','name' => 'Teaching Technique','package_code' => 'digital_class'),          
            array('id' => '2','name' => 'Communication/Class Interaction','package_code' => 'digital_class'),          
            array('id' => '3','name' => 'Teaching Technique','package_code' => 'elearning'),          
            array('id' => '4','name' => 'Communication/Class Interaction','package_code' => 'elearning'),           
        
        );
        

    }
}
