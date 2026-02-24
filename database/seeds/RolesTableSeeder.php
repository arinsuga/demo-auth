<?php

use Illuminate\Database\Seeder;

class RolesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        //Reset table
        DB::table('roles')->delete();
        
        // Master Roles
        DB::table("roles")->insert([ "id" => 1, "app_id" => 1, "code" => "mstrole", "name" => "Master Role", "description" => "Full Control For All Apps" ]); 

        // Cost Control Roles
        DB::table("roles")->insert([ "id" => 20, "app_id" => 2, "code" => "cct-super", "name" => "Cost Control Super Admin", "description" => "Full Control Access" ]); 
        DB::table("roles")->insert([ "id" => 21, "app_id" => 2, "code" => "cct-admin", "name" => "Cost Control Admin", "description" => "Admin Access" ]); 
        DB::table("roles")->insert([ "id" => 22, "app_id" => 2, "code" => "cct-user", "name" => "Cost Control User", "description" => "User Access" ]);
        DB::table("roles")->insert([ "id" => 23, "app_id" => 2, "code" => "cct-guest", "name" => "Cost Control Guest", "description" => "Guest Access" ]);

        // Checkpoint Roles
        DB::table("roles")->insert([ "id" => 40, "app_id" => 3, "code" => "cpt-super", "name" => "Checkpoint Super Admin", "description" => "Full Control Access" ]); 
        DB::table("roles")->insert([ "id" => 41, "app_id" => 3, "code" => "cpt-admin", "name" => "Checkpoint Admin", "description" => "Admin Access" ]); 
        DB::table("roles")->insert([ "id" => 42, "app_id" => 3, "code" => "cpt-user", "name" => "Checkpoint User", "description" => "User Access" ]); 
        DB::table("roles")->insert([ "id" => 43, "app_id" => 3, "code" => "cpt-guest", "name" => "Checkpoint Guest", "description" => "Guest Access" ]); 

    }
}
