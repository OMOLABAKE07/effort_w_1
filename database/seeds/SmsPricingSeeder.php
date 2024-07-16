<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SmsPricingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('sms_pricings')->insert($this->getPricing());
    }

    private function getPricing()
    {
        return $pricing = array(
            array('id' => null, 'units' => 500, 'amount' => 1500, 'maximum_messages' => 500),
            array('id' => null, 'units' => 1000, 'amount' => 3000, 'maximum_messages' => 1000),
            array('id' => null, 'units' => 2000, 'amount' => 6000, 'maximum_messages' => 2000),
            array('id' => null, 'units' => 2500, 'amount' => 7500, 'maximum_messages' => 2500),
            array('id' => null, 'units' => 3000, 'amount' => 9000, 'maximum_messages' => 3000)
        );
    }

}
