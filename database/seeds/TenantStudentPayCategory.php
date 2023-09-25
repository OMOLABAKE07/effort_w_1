<?php

use App\Tenant\Bursary\BursaryPaymentCategory;
use Illuminate\Database\Seeder;

class TenantStudentPayCategory extends Seeder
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
       
        $categories = [          
           
            [
                'name' => 'Returning Student Category',
                'code' => 'returning',
                'is_sys' => 'YES',
                'description' => 'Payment category for returning students.',           
                'status' => 'active',               
            ],
            [
                'name' => 'New Student Category',
                'code' => 'new',
                'is_sys' => 'YES',
                'description' => 'Payment category for new (newly admitted) students.',           
                'status' => 'active',               
            ], 
                   
        ];

        foreach ($categories as $key => $cat) {
            BursaryPaymentCategory::updateOrCreate($cat);
        }

    }                                 

}
