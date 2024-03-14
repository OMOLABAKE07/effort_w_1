<?php

use App\Agent;
use Illuminate\Database\Seeder;

class LandlordSuperAgentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Agent::updateOrCreate(
            [
                'org_name' => "Crownbirth Limited",
                'org_title' => "Crownbirth",
                'name' => "Crownbirth Limited",
                'email' => "crownbirth@gmail.com",
                'phone' => "08058684616",
                'image' => "https://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848",
                'address' => "10, C.O, prince Adenubi",
                'password' => bcrypt('12345'),
                'status' => "active",
                'permissions' => json_encode(array("add_agent", "edit_agent", "add_tenant", "edit_tenant", "add_module", "add_package", "add_plan", "add_session", "add_terms", "add_gateway")),
                'access_level' => "1",
                'lga_id' => 573,
                'commission' => 100,
                'color' => json_encode(['bodycolor' => 'default', 'headcolor' => 'default', 'sidecolor' => 'default'])
            ]
        );
    }
}
