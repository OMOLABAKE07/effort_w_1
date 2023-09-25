<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('plans')->insert($this->getMyPlans());
    }

    private function getMyPlans()
    {
        return $plans = array(
            array('id' => '1','name' => 'Basic','price' => '15000','description' => 'Entail basic features','status' => 'active','data' => '{"students_limit":"0 - 99"}','created_at' => '2020-08-13 19:05:21','updated_at' => '2020-08-13 19:05:21'),
            array('id' => '2','name' => 'Basic','price' => '20000','description' => 'Entails basic features','status' => 'active','data' => '{"students_limit":"100 - 199"}','created_at' => '2020-08-13 19:08:56','updated_at' => '2020-08-13 19:08:56'),
            array('id' => '3','name' => 'Basic','price' => '30000','description' => 'Basic features','status' => 'active','data' => '{"students_limit":"200 and above"}','created_at' => '2020-08-13 19:10:41','updated_at' => '2020-08-13 19:10:41'),
            array('id' => '4','name' => 'Basic +','price' => '45000','description' => 'Extensive features','status' => 'active','data' => '{"students_limit":"0 - 99"}','created_at' => '2020-08-13 19:11:25','updated_at' => '2020-08-13 19:11:25'),
            array('id' => '5','name' => 'Basic +','price' => '50000','description' => 'Entails basic + features','status' => 'active','data' => '{"students_limit":"100 - 199"}','created_at' => '2020-08-13 19:12:02','updated_at' => '2020-08-13 19:12:02'),
            array('id' => '6','name' => 'Basic +','price' => '60000','description' => 'Entails extensive features','status' => 'active','data' => '{"students_limit":"200 and above"}','created_at' => '2020-08-13 19:12:35','updated_at' => '2020-08-13 19:12:35'),
            array('id' => '7','name' => 'Basic ++','price' => '75000','description' => 'Entails extended features','status' => 'active','data' => '{"students_limit":"0 - 99"}','created_at' => '2020-08-13 19:13:06','updated_at' => '2020-08-13 19:13:06'),
            array('id' => '8','name' => 'Basic ++','price' => '80000','description' => 'Extended features','status' => 'active','data' => '{"students_limit":"100 - 199"}','created_at' => '2020-08-13 19:13:28','updated_at' => '2020-08-13 19:13:28'),
            array('id' => '9','name' => 'Basic ++','price' => '90000','description' => 'Entails basic features','status' => 'active','data' => '{"students_limit":"200 and above"}','created_at' => '2020-08-13 19:13:51','updated_at' => '2020-08-13 19:13:51')
          );
    }
}
