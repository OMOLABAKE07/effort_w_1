<?php

namespace Database\Seeders;

use App\Session;
use App\Tenant\Session as TenantSession;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TenantSessionTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $tenant_session = tenant('session_id');

        $app_session = Session::select('id', 'sesname', 'status')->where('id', '>=', $tenant_session)->get();

        DB::table('sessions')->insert($app_session->toArray());
        //TenantSession::create($app_session);
        //set current session as the active session
        TenantSession::where('id', '<>', $tenant_session)->update(['status' => 'inactive']);
        TenantSession::where('id', $tenant_session)->update(['status' => 'active']);
    }
}
