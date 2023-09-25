<?php

namespace App\Http\Controllers\App\ALC;

use App\Http\Controllers\Controller;
use App\Permission as AppPermission;
use App\Tenant;
use App\Tenant\Permission;
use App\Tenant\Role;
use App\Tenant\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role as ModelsRole;

class RoleController extends Controller
{
    /*****************
     * Function to get all roles
     */
    public function getRoles()
    {

        $subschool_id = Cookie::get('current_sub_school');
        $roles = Role::where('sub_school_id', $subschool_id)->get();

        return $roles;
    }

    /*************************************
     * function to list permissions assigned to rroles
     */
    public function getRolePermissions($id)
    {
        $permissions = Permission::whereHas('roles', function (Builder $query) use ($id) {
            $query->where('role_id', $id);
        })->get();

        return $permissions;
    }

    /*************************************
     * function to list permissions assigned to rroles
     */
    public function getAttachedRole($id)
    {
        $permissions = Permission::with(['roles' => function ($query) use ($id) {
            $query->where('role_id', $id);
        }])->get();

        return $permissions;
    }

    /**************************************
     * function to save attached permission to role
     */
    public function saveAttachedRole(Request $request, $id)
    {

        //////find selected role
        $role = Role::find($id);

        /////declare empty array variable
        $postData = [];

        //////decode post data
        $datas = $request->all();

        /////loop through permission to get true status
        foreach ($datas as $key => $data) {

            $role->revokePermissionTo($data['name']);
            if ($data['status'] == true) {
                $role->givePermissionTo($data['name']);
                array_push($postData, $data['name']);
            }
        }

        ///////delete all relationship in the pivot table
        //  $role->permissions()->detach();

        /////add the new rationship data to the pivot table
        //  $role->permissions()->attach($postData);

        ////return true
        return true;
    }

    public function createRole(Request $request)
    {

        $request->validate([
            'name' => 'required',
            'description' => 'required',
        ]);

        Role::create([
            'name' => $request->input('name'),
            'display_name' => $request->input('display_name'),
            'description' => $request->input('description'),
            'sub_school_id' => Cookie::get('current_sub_school'),
        ]);

        activity()
            ->withProperties([
                'Name' => $request->input('name'),
                'Display Name' => $request->input('display_name'),
                'Description' => $request->input('description'),
            ])
            ->log('Created a new role');

        return true;
    }

    /*******************************
     * function to search user
     */
    public function searchUser(Request $request)
    {

        $searchData = $request->input('search');
        $users = User::where('lname', 'like', "%$searchData%")
            ->whereNull('is_admin')
            ->orWhere('fname', 'like', "%$searchData%")
            ->orWhere('user_id', 'like', "%$searchData%")
            ->orWhere('phone', 'like', "%$searchData%")
            ->orWhere('email', 'like', "%$searchData%")
            ->orWhere('mname', 'like', "%$searchData%")->with('roles')->take(10)->get();

        return $users;
    }

    /*************************************
     * function to list permissions assigned to user
     */
    public function getUserPermissions($id)
    {
        $permissions = Permission::whereHas('users', function (Builder $query) use ($id) {
            $query->where('model_id', $id);
        })->get();

        return $permissions;
    }

    /*************************************
     * function to list permissions assigned to user
     */
    public function getAttachedUser($id)
    {
        $permissions = Permission::with(['users' => function ($query) use ($id) {
            $query->where('model_id', $id);
        }])->get();

        return $permissions;
    }



    /**************************************
     * function to save attached permission to user
     */
    public function saveAttachedUser(Request $request, $id)
    {

        //////find selected role
        $user = User::find($id);

        /////declare empty array variable
        $postData = [];

        //////decode post data
        $datas = $request->all();

        /////loop through permission to get true status
        foreach ($datas as $key => $data) {

            if ($data['status'] == true) {
                array_push($postData, $data['name']);
            }
        }

        ///////delete all relationship in the pivot table
        // $user->permissions()->detach();

        /////add the new rationship data to the pivot table
        // $user->permissions()->attach($postData);
        $user->syncPermissions($postData);

        ////return true
        return true;
    }


    /*****************
     * Function to get all user roles
     */
    public function getUserRoles($id)
    {

        $subschool_id = Cookie::get('current_sub_school');
        $roles = Role::where('sub_school_id', $subschool_id)->with(['users' => function ($query) use ($id) {
            $query->where('model_id', $id);
        }])->get();

        return $roles;
    }

    /**************************************
     * function to save attached role to user
     */
    public function saveRoleAttachedUser(Request $request, $id)
    {

        //////find selected role
        $user = User::find($id);

        /////declare empty array variable
        $postData = [];

        //////decode post data
        $datas = $request->all();

        /////loop through permission to get true status
        foreach ($datas as $key => $data) {

            if ($data['status'] == true) {
                array_push($postData, $data['id']);
            }
        }

        $subschid = Cookie::get('current_sub_school');
        $roles = ModelsRole::where('sub_school_id', $subschid)->get();

        foreach ($roles as $key => $r) {
            ///////delete all relationship in the pivot table
            $user->roles()->wherePivot('role_id', $r->id)->detach();
        }

        /////add the new rationship data to the pivot table
        $user->roles()->attach($postData);
        // $user->syncRoles($postData);

        ////return true
        return true;
    }


    public function clearPermissionCache()
    {
        // $tenant = Tenant::all(); //get all schools under that agent
        $count = 0;
        Tenant::chunk(500, function($tenant) use($count) {
            foreach ($tenant as  $t) { ///loop through all the schoools
                Artisan::call("cache:forget spatie.permission.cache.tenant.$t->id");
                $count++;
            }
        });

        return $count . " School permission cache cleard ";
    }

    public function defaultRolePerm(){

        $subschool_id = Cookie::get('current_sub_school');

        $role = DB::table('roles')->where('sub_school_id', $subschool_id)->where('is_sys', 'yes')->get();

        foreach ($role as $key => $r) {

            $permisions = AppPermission::whereJsonContains('roles', $r->name)->get();

            foreach ($permisions as $key => $perm) {
                $role = Role::find($r->id);
                $role->givePermissionTo($perm['name']);
            }
        }

        return true;
    }

}
