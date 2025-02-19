<?php

namespace Database\Seeders;

use App\Module;
use App\Package;
use App\Plan;
use Illuminate\Database\Seeder;
use App\Permission as AppPermission;

class QuizModuleSeeder extends Seeder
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
                'mod_name' => 'Setup',
                'permissions' => [
                    ['name' => 'quiz.admin.setup', 'description' => 'does all quiz setup', 'roles' => ['admin']],
                ],
                'mod_links' => json_encode(['link' => 'quiz.admin.settings', 'permission' => 'quiz.admin.setup']),
                'mod_description' => 'Manage all quiz setup',
                'is_sidebar' => 'YES',
                'mod_icon' => 'pe-7s-tools',
                'children' => [],
            ],
            [
                'mod_name' => 'Quiz Bank',
                'permissions' => [
                    ['name' => 'quiz.admin.view.library', 'description' => 'View quiz Library page', 'roles' => ['admin', 'subject_teacher', 'classteacher']],
                    ['name' => 'quiz.admin.create.library', 'description' => 'Create quiz page', 'roles' => ['admin', 'subject_teacher', 'classteacher']],
                    ['name' => 'quiz.admin.update.library', 'description' => 'Update quiz page', 'roles' => ['admin', 'subject_teacher', 'classteacher']],
                    ['name' => 'quiz.view.admin.features', 'description' => 'View Admin related features such as all classes, all programmes and all subjects for quiz', 'roles' => ['admin']],

                ],
                'mod_links' => json_encode(['link' => 'quiz.admin.library', 'permission' => 'quiz.admin.view.library']),
                'mod_description' => 'Manage quiz Library',
                'is_sidebar' => 'YES',
                'mod_icon' => 'pe-7s-culture',
                'children' => [],
            ],
            [
                'mod_name' => 'My Quiz',
                'permissions' => [
                    ['name' => 'quiz.admin.start.quiz', 'description' => 'Start quiz', 'roles' => ['admin', 'subject_teacher', 'classteacher', 'student', 'staff', 'bursar', 'prospective']],
                    ['name' => 'quiz.admin.view.list', 'description' => 'View quiz list', 'roles' => ['admin', 'subject_teacher', 'admin', 'subject_teacher', 'classteacher', 'student', 'staff', 'bursar', 'prospective']],

                ],
                'mod_links' => json_encode(['link' => 'quiz.admin.quiz-list', 'permission' => 'quiz.admin.view.list']),
                'mod_description' => 'Manage quiz List',
                'is_sidebar' => 'YES',
                'mod_icon' => 'pe-7s-note2',
                'children' => [],
            ],
            [
                'mod_name' => 'Quiz Report',
                'permissions' => [
                    ['name' => 'quiz.admin.view.report', 'description' => 'View quiz report page', 'roles' => ['admin', 'subject_teacher', 'classteacher', 'student', 'staff', 'bursar', 'prospective']],
                ],
                'mod_links' => json_encode(['link' => 'quiz.admin.report', 'permission' => 'quiz.admin.view.report']),
                'mod_description' => 'Manage quiz Report',
                'is_sidebar' => 'NO',
                'mod_icon' => 'pe-7s-shuffle',
                'children' => [],
            ],

        ];
        /*********************
         * Insert into package and module database
         */

        $package = Package::updateOrCreate([
            'pac_name' => 'Quiz',
            'pac_code' => 'quiz',
            'pac_icon' => 'pe-7s-note',
            'pac_description' => 'my quiz package',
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
