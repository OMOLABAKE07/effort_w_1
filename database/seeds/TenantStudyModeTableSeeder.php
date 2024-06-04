<?php

namespace Database\Seeders;

use App\Tenant\Studymode;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TenantStudyModeTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('studymodes')->insert($this->studymode());
    }

    private function studymode()
    {
        return array(
            array('studymode_name' => 'Day', 'status' => "active"),
            array('studymode_name' => 'Boarding', 'status' => "active"),
        );
    }
}
