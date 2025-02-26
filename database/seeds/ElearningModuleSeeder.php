<?php

namespace Database\Seeders;

use App\Module;
use App\Package;
use App\Permission;
use App\Plan;
use Illuminate\Database\Seeder;

class ElearningModuleSeeder extends Seeder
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
                'mod_name' => 'Lesson Note',
                'permissions' => [
                    ['name' => 'elearning.view', 'description' => 'view e-learning class page', 'roles' => ['admin','student','subject_teacher']],
                    ['name' => 'elearning.add.content', 'description' => 'add content to e-learning', 'roles' => ['subject_teacher']],
                    ['name' => 'elearning.manage.content', 'description' => 'manage e-learning content', 'roles' => ['subject_teacher']],
                    ['name' => 'elearning.join.class', 'description' => 'join classroom', 'roles' => ['admin','student','subject_teacher']],
                    ['name' => 'elearning.rate', 'description' => 'rate classroom', 'roles' => ['student']],
                    ['name' => 'elearning.approve', 'description' => 'approve lesson note', 'roles' => ['admin']],
                    ['name' => 'elearning.settings', 'description' => 'e-learning settings', 'roles' => ['admin']],
                    ['name' => 'elearning.view.admin.features', 'description' => 'View Admin related features such as all classes, all programmes and all subjects for e-learning', 'roles' => ['admin']],
                ],
                'mod_links' => json_encode(['link' => 'learning.index', 'permission' => 'elearning.view']),
                'mod_description' => 'Manage Classroom',
                'is_sidebar' => 'YES',
                'mod_icon' => 'pe-7s-display1',
                'children' => [],
            ],
        ];

            /*********************
         * Insert into package and module database
         */

        $package = Package::updateOrCreate([
            'pac_name' => 'E-Learning',
            'pac_code' => 'elearning',
            'pac_icon' => 'pe-7s-display1',
            'pac_description' => 'E-learning package',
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
