<?php

namespace Database\Seeders;

use App\Module;
use App\Permission as AppPermission;
use App\Tenant\Permission;
use Illuminate\Database\Seeder;

class TenantPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $permissions = AppPermission::with(['module' => function ($query) {

            $query->whereHas('packages', function ($query) {
                $query->where('pac_name', 'core');
            });
        }])->get();

        foreach ($permissions as $key => $perm) {
            $permission = Permission::firstOrNew([
                'name' => $perm->name,
                'guard_name' => 'web',
                'module_id' => $perm->module_id,
            ]);
            $permission->description = $perm->description;
            $permission->save();

            // Permission::updateOrCreate([
            //     'name' => $perm->name, 
            //     'description' => $perm->description, 
            //     'module_id' => $perm->module_id, 
            //     'guard_name' => 'web']);
        }
    }
}
