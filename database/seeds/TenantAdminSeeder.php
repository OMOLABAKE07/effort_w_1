<?php

namespace Database\Seeders;

use App\Tenant\Staff;
use App\Tenant\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Auth;

class TenantAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $admin = array(
            array(
                'email' => tenant('admin_email'),
                'lname' => tenant('admin_lname'),
                'fname' => tenant('admin_fname'),
                'address' => tenant('address'),
                'image' => "https://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848",
                'lga_id' => tenant('lga_id'),
                'password' => bcrypt('12345'),
                'is_admin' => 2
            ),
            array(
                'email' => "wema@gmail.com",
                'lname' => 'Wema',
                'fname' => 'Bank',
                'address' => '54 Marina, Lagos Island Lagos State, Nigeria',
                'image' => "https://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848",
                'lga_id' => 571,
                'password' => bcrypt('!Crownbirth2#'),
                'is_admin' =>   1
            )
        );
        // if(Auth::user()->email != "crownbirth@gmail.com"){
        //     $admin[] = [
        //         'email' => Auth::user()->email,
        //         'lname' => Auth::user()->lname,
        //         'fname' => Auth::user()->org_name,
        //         'address' => Auth::user()->address,
        //         'image' => "hthttps://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848",
        //         'lga_id' => Auth::user()->lga_id,
        //         'password' => bcrypt('12345'),
        //         'is_admin' => 1
        //     ] ;
        // }

        foreach ($admin as $value) {
            $user = User::updateOrCreate($value);
            // $staff = new Staff();
            // $staff->user_id = $user->id;
            // $staff->save();
        }
    }
}
