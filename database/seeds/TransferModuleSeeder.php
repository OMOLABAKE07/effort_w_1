<?php

use App\Module;
use App\Package;
use App\Permission as AppPermission;
use App\Plan;
use Illuminate\Database\Seeder;
class TransferModuleSeeder extends Seeder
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

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function seedData ()
    {
        /***************************
        * create list of modules and its permission
        */
        $modules = [                      
             
            [
                'mod_name' => 'Student Transfer',
                'permissions' => [
                    ['name' => 'transfer.student', 'description' => 'transfer a student', 'roles' => ['student']],
                ],
                'mod_links' => json_encode(['link' => 'transfer.student.index', 'permission' => 'transfer.student']),
                'mod_description' => 'student transfer',
                'is_sidebar' => 'YES',
                'mod_icon' => 'pe-7s-tools',       
                'children' => [],
            ],
            [
                'mod_name' => 'Incomming Transfers',
                'permissions' => [
                    ['name' => 'transfer.admin.incoming', 'description' => 'Manage Students who wants to transfer into a school', 'roles' => ['admin']]
                    
                ],
                'mod_links' => json_encode(['link' => 'transfer.admin.from.index', 'permission' => 'transfer.admin.incoming']),
                'mod_description' => 'Manage Students who wants to transfer out of the school',
                'is_sidebar' => 'YES',
                'mod_icon' => 'pe-7s-cloud-upload',       
                'children' => [],
            ],      
            [
                'mod_name' => 'Outgoing Trasnfers',
                'permissions' => [
                    ['name' => 'transfer.admin.outgoing', 'description' => 'Manage all students that are going out of the school', 'roles' => ['admin']],
                ],
                'mod_links' => json_encode(['link' => 'transfer.admin.index', 'permission' => 'transfer.admin.outgoing']),
                'mod_description' => 'Manage Result Consideration',
                'is_sidebar' => 'YES',
                'mod_icon' => 'pe-7s-shuffle',       
                'children' => [],
            ],
        ];
        /*********************
        * Insert into package and module database
        */

        $package = Package::updateOrCreate([
            'pac_name' => 'Transfer',
            'pac_code' => 'transfer',
            'pac_icon' => 'pe-7s-note2',
            'pac_description' => 'my transfer package',
            'pac_status' => 'active',            
        ]);

        foreach ($modules as $modkey => $module) {
            $moduleCreated = Module::updateOrCreate([
                 'mod_name' => $module['mod_name'],
                 'mod_links' => $module['mod_links'],
                 'mod_description' => $module['mod_description'],
                 'is_sidebar' => $module['is_sidebar'],
                 'mod_icon' => $module['mod_icon']
             ]);
 
            if (count($module['children']) > 0) {
                foreach ($module['children'] as $childkey => $modchild) {
                    $moduleChildCreated = Module::updateOrCreate([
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
                AppPermission::updateOrCreate([
                    'name' => $perm['name'],
                    'description' => $perm['description'],
                    'roles' => json_encode($perm['roles']),
                    'module_id' => $moduleCreated->id,
                ]);              
            }

        } 
    }
}
