<?php


namespace Database\Seeders;

use Illuminate\Database\Seeder;

class TenantDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            TenantStateTableSeeder::class,
            TenantStateLgaTableSeeder::class,
            TenantSchoolSeeder::class,
            TenantSessionTableSeeder::class,
            TenantTermTableSeeder::class,
            TenantWeeksTableSeeder::class,
            TenantAdminSeeder::class,
            TenantStudyModeTableSeeder::class,
            TenantStudentPayCategory::class,
            TenantBursaryPaymentName::class,
            TenantPermissionSeeder::class,
            RatingCategorySeeder::class,
        ]);
    }
}
