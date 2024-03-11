<?php

use App\Module;
use App\Package;
use App\Permission;
use App\Plan;
use Illuminate\Database\Seeder;

class OgseraModuleSeeder extends Seeder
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

    private function seedData()
    {

        /***************************
         * create list of modules and its permission
         */
        $modules = [
            [
                'mod_name' => 'Request LIN',
                'permissions' => [
                    ['name' => 'ogsera.admin.learnerid.generate', 'description' => 'View and generate Learner IDs for school students', 'roles' => ['admin']],
                ],
                'mod_links' => json_encode(['link' => 'ogsera.learners.index', 'permission' => 'ogsera.admin.learnerid.generate']),
                'mod_description' => 'Request LIN for learners',
                'is_sidebar' => 'YES',
                'mod_icon' => 'pe-7s-keypad',
                'children' => [],
            ],
            [
                'mod_name' => 'Sync Registration to OGSERA',
                'permissions' => [
                    ['name' => 'ogsera.admin.registration.sync', 'description' => 'View and sync student registrations to OGSERA', 'roles' => ['admin']],
                ],
                'mod_links' => json_encode(['link' => 'ogsera.registration.sync', 'permission' => 'ogsera.admin.registration.sync']),
                'mod_description' => 'Sync registered students from EduTAMS Basic to EduTAMS Essential via API',
                'is_sidebar' => 'YES',
                'mod_icon' => 'pe-7s-keypad',
                'children' => [],
            ],
            [
                'mod_name' => 'Sync Staff to OGSERA',
                'permissions' => [
                    ['name' => 'ogsera.admin.staff.sync', 'description' => 'View and sync staff records to OGSERA', 'roles' => ['admin']],
                ],
                'mod_links' => json_encode(['link' => 'ogsera.staff.index', 'permission' => 'ogsera.admin.registration.sync']),
                'mod_description' => 'Push Staff records to OGSERA',
                'is_sidebar' => 'YES',
                'mod_icon' => 'pe-7s-keypad',
                'children' => [],
            ],
            [
                'mod_name' => 'Learners Placement',
                'permissions' => [
                    ['name' => 'ogsera.admin.placement.placelearner', 'description' => 'View and Place Learner to Ogun state public schools', 'roles' => ['admin']],
                ],
                'mod_links' => json_encode(['link' => 'ogsera.placement.index', 'permission' => 'ogsera.admin.placement.placelearner']),
                'mod_description' => 'Placement to Ogun state public schools',
                'is_sidebar' => 'YES',
                'mod_icon' => 'pe-7s-keypad',
                'children' => [],
            ],
            [
                'mod_name' => 'BECE Result',
                'permissions' => [
                    ['name' => 'ogsera.bece.result.fetch', 'description' => 'Fetch and view BECE Results for school', 'roles' => ['admin']],
                ],
                'mod_links' => json_encode(['link' => 'ogsera.bece.result.index', 'permission' => 'ogsera.bece.result.fetch']),
                'mod_description' => 'BECE Result Module',
                'is_sidebar' => 'YES',
                'mod_icon' => 'pe-7s-note',
                'children' => [],
            ],
            [
                'mod_name' => 'Subject Mapping',
                'permissions' => [
                    ['name' => 'ogsera.admin.subjects.mapping', 'description' => 'Map Moest subjects ID to corresponding OGSERA subjects ID', 'roles' => ['admin']],
                ],
                'mod_links' => json_encode(['link' => 'ogsera.subject_mapping', 'permission' => 'ogsera.admin.subjects.mapping']),
                'mod_description' => 'Map Moest subjects ID to corresponding OGSERA subjects ID',
                'is_sidebar' => 'YES',
                'mod_icon' => 'pe-7s-keypad',
                'children' => [],
            ],
            [
                'mod_name' => 'Data Update',
                'permissions' => [
                    ['name' => 'ogsera.data.update', 'description' => 'Change of boidata and class module', 'roles' => ['admin']],
                ],
                'mod_links' => json_encode(['link' => 'ogsera.data_update.index', 'permission' => 'ogsera.data_update.index']),
                'mod_description' => 'Change of boidata and class module',
                'is_sidebar' => 'YES',
                'mod_icon' => 'pe-7s-keypad',
                'children' => [],
            ],
            [
                'mod_name' => 'Student Transfer',
                'permissions' => [
                    ['name' => 'ogsera.student_transfer', 'description' => 'Student Intra School Transfer ', 'roles' => ['admin']],
                ],
                'mod_links' => json_encode(['link' => 'ogsera.student_transfer', 'permission' => 'ogsera.student_transfer']),
                'mod_description' => 'Student Intra School Transfer',
                'is_sidebar' => 'YES',
                'mod_icon' => 'pe-7s-paper-plane',
                'children' => [],
            ],
        ];

        /*********************
         * Insert into package and module database
         */

        $package = Package::firstOrCreate([
            'pac_name' => 'OGSERA',
            'pac_code' => 'ogsera',
            'pac_icon' => 'pe-7s-keypad',
            'pac_description' => 'Connect and synchronize student data to OGSERA platform',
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
