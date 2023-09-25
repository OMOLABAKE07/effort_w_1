<?php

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
                'image' => "https://res.cloudinary.com/crownbirthltd/image/upload/v1597424758/psitywq3w0z4wzpojmp8.png",
                'lga_id' => tenant('lga_id'),
                'password' => bcrypt('12345'),
                'is_admin' => 2
            ),
            array(
                'email' => "crownbirth@gmail.com",
                'lname' => 'Crownbirth',
                'fname' => 'Limited',
                'address' => 'Igbomokun Ijebu-ife',
                'image' => "https://res.cloudinary.com/crownbirthltd/image/upload/v1597424758/psitywq3w0z4wzpojmp8.png",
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
        //         'image' => "https://res.cloudinary.com/crownbirthltd/image/upload/v1597424758/psitywq3w0z4wzpojmp8.png",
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
