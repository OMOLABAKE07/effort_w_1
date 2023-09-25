<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LandlordSessionTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('app_sessions')->insert($this->presetSessions());
    }


    /**
     * generate term
     */
    private function presetSessions()
    {
        return array(
            array('id' => 1, 'sesname' => '2016/2017', 'status' => 'active', 'is_current' => 'no', 'created_at' => now(), 'updated_at' => now()),
            array('id' => 2, 'sesname' => '2017/2018', 'status' => 'active', 'is_current' => 'no', 'created_at' => now(), 'updated_at' => now()),
            array('id' => 3, 'sesname' => '2018/2019', 'status' => 'active', 'is_current' => 'no', 'created_at' => now(), 'updated_at' => now()),
            array('id' => 4, 'sesname' => '2019/2020', 'status' => 'active', 'is_current' => 'no', 'created_at' => now(), 'updated_at' => now()),
            array('id' => 5, 'sesname' => '2020/2021', 'status' => 'active', 'is_current' => 'yes', 'created_at' => now(), 'updated_at' => now()),
            array('id' => 6, 'sesname' => '2021/2022', 'status' => 'active', 'is_current' => 'no', 'created_at' => now(), 'updated_at' => now()),
        );
    }
}
