<?php

namespace Database\Seeders;

use App\Tenant\School;
use Illuminate\Database\Seeder;

class TenantSchoolSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // create admin users for tenant(School)
        School::updateOrCreate(
            ['sch_name' => tenant('tenant_name')],
            [
                'sch_title' => tenant('tenant_short_name'),
                'sch_email' => tenant('admin_email'),
                'sch_phone' => tenant('admin_phone'),
                'sch_address' => tenant('address'),
                'lga_id' => tenant('lga_id'),
            ]
        );
    }
}
