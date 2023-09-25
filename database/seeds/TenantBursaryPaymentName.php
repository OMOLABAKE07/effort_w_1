<?php

use App\Tenant\Bursary\BursaryInstalment;
use App\Tenant\Bursary\BursaryPaymentName;
use Illuminate\Database\Seeder;

class TenantBursaryPaymentName extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->seedData();   
    }

    private function seedData(){

        /***************************
         * create list of core modules and its permission
         */
       
        $paymentnames = [          
           
            [
                'name' => 'Acceptance Fee',
                'code' => 'acceptance_fee',
                'applicable_to_prospective' => 'YES',
                'is_sys' => 'YES',
                'pay_option' => 'COMPULSORY',           
                'status' => 'active',               
            ], 
            [
                'name' => 'Application Fee',
                'code' => 'application_fee',
                'applicable_to_prospective' => 'YES',
                'is_sys' => 'YES',
                'pay_option' => 'COMPULSORY',           
                'status' => 'active',               
            ],
            [
                'name' => 'School Fee',
                'code' => 'school_fee',
                'is_sys' => 'YES',
                'pay_option' => 'COMPULSORY',           
                'status' => 'active',               
            ],            
                   
        ];

        foreach ($paymentnames as $key => $payname) {
            BursaryPaymentName::firstOrCreate($payname);
        }

        BursaryInstalment::updateOrCreate([
            'inst1' => 100,
            'inst2' => 0,
            'code' => '100',
            'is_sys' => 'YES',
            'status' => 'active',
        ]);

    }     
}
