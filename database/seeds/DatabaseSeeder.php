<?php

use Database\Seeders\SchemeOfWorkSeeder;
use Illuminate\Database\Seeder;


class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            StateTableSeeder::class,
            StateLgaTableSeeder::class,
            PlanSeeder::class,
            LandlordSessionTableSeeder::class,
            LandlordTermTableSeeder::class,
            LandlordSuperAgentSeeder::class,
            SubjectTableSeeder::class,
            ModuleSeeder::class,
            SchemeOfWorkSeeder::class
        ]);
    }
}
