<?php

use App\Module;
use App\Package;
use App\Permission;
use App\Plan;
use Illuminate\Database\Seeder;

class PhetModuleSeeder extends Seeder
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
         * create list of modules and its permission
         */
        $modules = [

            [
                'mod_name' => 'Simulation Lab',
                'permissions' => [
                    ['name' => 'phet.client.simulation.view', 'description' => 'View phet simulation lab', 'roles' => ['user']],
                ],
                'mod_links' => json_encode(['link' => 'phet.client.simulation.index', 'permission' => 'phet.client.simulation.view']),
                'mod_description' => 'Simulated environment to demonstrate practical exercises and teach major topics in the STEM subject',
                'is_sidebar' => 'YES',
                'mod_icon' => 'pe-7s-keypad',
                'children' => [],
            ],
        ];

        /*********************
         * Insert into package and module database
        */

        $package = Package::firstOrCreate([
            'pac_name' => 'PHET',
            'pac_code' => 'phet',
            'pac_icon' => 'pe-7s-keypad',
            'pac_description' => 'Simulated environment to demonstrate practical exercises and teach major topics in the STEM subject',
            'pac_status' => 'active',
        ]);

        foreach ($modules as $modkey => $module) {
            $moduleCreated = Module::firstOrCreate([
                 'mod_name' => $module['mod_name'],
                 'mod_links' => $module['mod_links'],
                 'mod_description' => $module['mod_description'],
                 'is_sidebar' => $module['is_sidebar'],
                 'mod_icon' => $module['mod_icon']
             ]);

            if (count($module['children']) > 0) {
                foreach ($module['children'] as $childkey => $modchild) {
                    $moduleChildCreated = Module::firstOrCreate([
                        'parent_id' => $moduleCreated->id,
                        'mod_name' => $modchild['mod_name'],
                        'mod_description' => $modchild['mod_description'],
                        'mod_links' => $modchild['mod_links'],
                        'is_sidebar' => $modchild['is_sidebar'],
                        'mod_icon' => $modchild['mod_icon']
                        ]);

                    ///////add data to package_module table
                    $package->modules()->syncWithoutDetaching([$moduleChildCreated->id]);

                    $plan = Plan::find(5);
                    $plan->modules()->syncWithoutDetaching([$moduleChildCreated->id]);
                }
            }

            ///////add data to package_module table
            $package->modules()->syncWithoutDetaching([$moduleCreated->id]);

            $plan = Plan::find(5);
            $plan->modules()->syncWithoutDetaching([$moduleCreated->id]);

            /*********************
             * Insert into permission database
            */

            foreach ($module['permissions'] as $key => $perm) {
                $permission = Permission::firstOrNew([
                    'name' => $perm['name'],
                    'module_id' => $moduleCreated->id,
                ]);
                $permission->description = $perm['description'];
                $permission->roles = json_encode($perm['roles']);
                $permission->save();
            }

        }



    }
}
