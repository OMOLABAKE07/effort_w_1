<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PaymentRevenueHeadSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $arrayName = array(
            array(
                'id' => 1,
                'name' => 'Data Update',
                'status' => 'active',
                'code' => 'REV_363162391514',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            array(
                'id' => 2,
                'name' => 'Placement',
                'status' => 'active',
                'code' => 'REV_822696143694',
                'created_at' => now(),
                'updated_at' => now()
            ),
            array(
                'id' => 3,
                'name' => 'BECE Result',
                'status' => 'active',
                'code' => 'REV_184745082686',
                'created_at' => now(),
                'updated_at' => now()
            ),
            array(
                'id' => 4,
                'name' => 'SMS Unit',
                'status' => 'active',
                'code' => 'REV668fabca6b547',
                'created_at' => now(),
                'updated_at' => now()
            ),
        );

        DB::table("payment_revenue_heads")->delete();
        DB::table("payment_revenue_heads")->insert($arrayName);
    }
}
