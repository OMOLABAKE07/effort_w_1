<?php

namespace Database\Seeders;

use App\WhatsappPricing;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WhatsAppPricingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {;

        $pricings = array(
            array('id' => 1, 'units' => 500, 'amount' => 1500, 'maximum_messages' => 500),
            array('id' => 2, 'units' => 1000, 'amount' => 3000, 'maximum_messages' => 1000),
            array('id' => 3, 'units' => 2000, 'amount' => 6000, 'maximum_messages' => 2000),
            array('id' => 4, 'units' => 2500, 'amount' => 7500, 'maximum_messages' => 2500),
            array('id' => 5, 'units' => 3000, 'amount' => 9000, 'maximum_messages' => 3000)
        );


        foreach ($pricings as $pricing) {
            WhatsappPricing::updateOrCreate([
                'id' => $pricing['id']
            ], $pricing);
        }
    }
}
