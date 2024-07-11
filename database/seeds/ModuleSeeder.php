<?php

use Database\Seeders\NewBursaryModuleSeeder;
use Database\Seeders\WemaLoanApplicationSeeder;
use Illuminate\Database\Seeder;


class ModuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            DashboardModuleSeeder::class,
            CoreModuleSeeder::class,
            // BursaryModuleSeeder::class, 
            AdmissionModuleSeeder::class,
            LiveClassModuleSeeder::class,
            ForumModuleSeeder::class,
            AttendanceModuleSeeder::class,
            EResourcesModuleSeeder::class,
            MessagingSeeder::class,
            MyWardSeeder::class,
            ResultModuleSeeder::class,
            QuizModuleSeeder::class,
            HomeworkModuleSeeder::class,
            NewBursaryModuleSeeder::class,
            WemaLoanApplicationSeeder::class
        ]);
    }
}
