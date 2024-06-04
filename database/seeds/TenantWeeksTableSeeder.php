<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TenantWeeksTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('weeks')->insert($this->presetWeeks());
    }


    private function presetWeeks()
    {
        return array(
            array('id' => 1, 'week_name' => 'Week 1', 'status' => 'active'),
            array('id' => 2, 'week_name' => 'Week 2', 'status' => 'active'),
            array('id' => 3, 'week_name' => 'Week 3', 'status' => 'active'),
            array('id' => 4, 'week_name' => 'Week 4', 'status' => 'active'),
            array('id' => 5, 'week_name' => 'Week 5', 'status' => 'active'),
            array('id' => 6, 'week_name' => 'Week 6', 'status' => 'active'),
            array('id' => 7, 'week_name' => 'Week 7', 'status' => 'active'),
            array('id' => 8, 'week_name' => 'Week 8', 'status' => 'active'),
            array('id' => 9, 'week_name' => 'Week 9', 'status' => 'active'),
            array('id' => 10, 'week_name' => 'Week 10', 'status' => 'active'),
            array('id' => 11, 'week_name' => 'Week 11', 'status' => 'active'),
            array('id' => 12, 'week_name' => 'Week 12', 'status' => 'active'),
            array('id' => 13, 'week_name' => 'Week 13', 'status' => 'active'),
            array('id' => 14, 'week_name' => 'Week 14', 'status' => 'active'),
            array('id' => 15, 'week_name' => 'Week 15', 'status' => 'active'),

        );
    }
}
