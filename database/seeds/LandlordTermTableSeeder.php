<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LandlordTermTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('app_terms')->insert($this->presetTerms());
    }


    /**
     * generate term
     */
    private function presetTerms()
    {
        return array(
            array('id' => 1, 'term_name' => 'First Term', 'status' => 'active'),
            array('id' => 2, 'term_name' => 'Second Term', 'status' => 'active'),
            array('id' => 3, 'term_name' => 'Third Term', 'status' => 'active'),
        );
    }
}
