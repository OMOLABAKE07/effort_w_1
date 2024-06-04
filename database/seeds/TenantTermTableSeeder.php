<?php

namespace Database\Seeders;

use App\Term;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TenantTermTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('terms')->insert(Term::all()->toArray());
    }
}
