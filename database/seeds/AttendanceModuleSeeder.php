<?php

namespace Database\Seeders;

use App\Module;
use App\ModuleChild;
use App\Package;
use App\Permission;
use App\Plan;
use Illuminate\Database\Seeder;

class AttendanceModuleSeeder extends Seeder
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
                'mod_name' => 'Take Attendance',
                'permissions' => [
                    ['name' => 'attendance.takeattendance', 'description' => 'Take attendance of students in selected class', 'roles' => ['admin','classteacher']],
                    ['name' => 'attendance.config', 'description' => 'Configure Attendance', 'roles' => ['admin']],
                    ['name' => 'attendance.view.admin.features', 'description' => 'View Admin related features such as all classes, all programmes and all subjects for attendance', 'roles' => ['admin']],
                ],
                'mod_links' => json_encode(['link' => 'app.attendance.take-attendance', 'permission' => 'attendance.takeattendance']),
                'mod_description' => 'Take attendance of students in selected class',
                'is_sidebar' => 'YES',
                'mod_icon' => 'pe-7s-check',
                'children' => [],
            ],
            [
                'mod_name' => 'Attendance Report',
                'permissions' => [
                    ['name' => 'attendance.report.view', 'description' => 'view attendance report', 'roles' => ['admin','classteacher']],
                    ['name' => 'attendance.report.broad-chart', 'description' => 'view broad-chart attendance report for all classes', 'roles' => ['admin']],
                ],
                'mod_links' => json_encode(['link' => 'app.attendance.attendance-report', 'permission' => 'attendance.report.view']),
                'mod_description' => 'View attendance report',
                'is_sidebar' => 'YES',
                'mod_icon' => 'pe-7s-graph1',
                'children' => [],
            ],
            [
                'mod_name' => 'Affective & Psychomotor Domains',
                'permissions' => [
                    ['name' => 'attendance.mark-affectives-and-psychomotor', 'description' => 'Mark Result Affctive an Psychomotor domain', 'roles' => ['admin','classteacher']],
                ],
                'mod_links' => json_encode(['link' => 'result.admin.mark_affective_and_psychomotor', 'permission' => 'attendance.mark-affectives-and-psychomotor']),
                'mod_description' => 'Mark result affectives and psychomotor domains',
                'is_sidebar' => 'YES',
                'mod_icon' => 'pe-7s-graph1',
                'children' => [],
            ],
        ];

        /*********************
         * Insert into package and module database
        */

        $package = Package::firstOrCreate([
            'pac_name' => 'Attendance',
            'pac_code' => 'attendance',
            'pac_icon' => 'pe-7s-check',
            'pac_description' => 'attendance package',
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
