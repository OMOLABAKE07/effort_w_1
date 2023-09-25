<?php

use App\Module;
use App\Package;
use App\Plan;
use Illuminate\Database\Seeder;
use App\Permission as AppPermission;

class HomeworkModuleSeeder extends Seeder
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
                'mod_name' => 'Setup',
                'permissions' => [
                    ['name' => 'homework.admin.setup', 'description' => 'does all homework setup', 'roles' => ['admin']],
                ],
                'mod_links' => json_encode(['link' => 'homework.admin.settings', 'permission' => 'homework.admin.setup']),
                'mod_description' => 'Manage all homework setup',
                'is_sidebar' => 'YES',
                'mod_icon' => 'pe-7s-tools',       
                'children' => [],
            ],
            [
                'mod_name' => 'Question Bank',
                'permissions' => [
                    ['name' => 'homework.admin.view.bank', 'description' => 'View homework bank page', 'roles' => ['admin','subject_teacher','classteacher']],
                    ['name' => 'homework.admin.create.bank', 'description' => 'Create homework page', 'roles' => ['admin','subject_teacher','classteacher']],
                    ['name' => 'homework.admin.update.bank', 'description' => 'Update homework page', 'roles' => ['admin','subject_teacher','classteacher']],
                ],
                'mod_links' => json_encode(['link' => 'homework.admin.bank', 'permission' => 'homework.admin.view.bank']),
                'mod_description' => 'Manage homework Question Bank',
                'is_sidebar' => 'YES',
                'mod_icon' => 'pe-7s-culture',       
                'children' => [],
            ],
            [
                'mod_name' => 'My Homework',
                'permissions' => [
                    ['name' => 'homework.admin.start.homework', 'description' => 'Start homework', 'roles' => ['admin','subject_teacher','classteacher','student','staff','bursar','prospective']],
                    ['name' => 'homework.admin.view.list', 'description' => 'View homework list', 'roles' => ['admin','subject_teacher','admin','subject_teacher','classteacher','student','staff','bursar','prospective']],
                    
                ],
                'mod_links' => json_encode(['link' => 'homework.homework-list', 'permission' => 'homework.admin.view.list']),
                'mod_description' => 'Manage homework List',
                'is_sidebar' => 'YES',
                'mod_icon' => 'pe-7s-note2',       
                'children' => [],
            ],   
            
        ];
        /*********************
        * Insert into package and module database
        */

        $package = Package::updateOrCreate([
            'pac_name' => 'Homework',
            'pac_code' => 'homework',
            'pac_icon' => 'pe-7s-note',
            'pac_description' => 'my homework package',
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

            // foreach ($module['permissions'] as $key => $perm) {
            //     AppPermission::updateOrCreate([
            //         'name' => $perm['name'],
            //         'description' => $perm['description'],
            //         'roles' => json_encode($perm['roles']),
            //         'module_id' => $moduleCreated->id,
            //     ]);              
            // }

            foreach ($module['permissions'] as $key => $perm) {
                $permission = AppPermission::firstOrNew([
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
