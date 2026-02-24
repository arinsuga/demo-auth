<?php

use Illuminate\Database\Seeder;

class RoleUserTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        /** Reset table */
        DB::table('role_user')->delete();

        /** Master Users */
        DB::table("role_user")->insert([ "id" => 1, "app_id" => 1, "role_id" => 1, "user_id" => 1, "created_at" => null, "updated_at" => null, ]); 

        /** Basic Users - Cost Control */
        // cct-super : sa
        DB::table("role_user")->insert([ "id" => 20, "app_id" => 2, "role_id" => 20, "user_id" => 2, "created_at" => null, "updated_at" => null, ]);
        // cct-admin: admin
        DB::table("role_user")->insert([ "id" => 21, "app_id" => 2, "role_id" => 21, "user_id" => 3, "created_at" => null, "updated_at" => null, ]);
        // cct-user: John
        DB::table("role_user")->insert([ "id" => 22, "app_id" => 2, "role_id" => 22, "user_id" => 4, "created_at" => null, "updated_at" => null, ]);
        // cct-guest: Lisa
        DB::table("role_user")->insert([ "id" => 23, "app_id" => 2, "role_id" => 23, "user_id" => 5, "created_at" => null, "updated_at" => null, ]);

        /** Basic Users - Checkpoint */
        // cct-super : sa
        DB::table("role_user")->insert([ "id" => 40, "app_id" => 3, "role_id" => 40, "user_id" => 2, "created_at" => null, "updated_at" => null, ]);
        // cct-admin: admin
        DB::table("role_user")->insert([ "id" => 41, "app_id" => 3, "role_id" => 41, "user_id" => 3, "created_at" => null, "updated_at" => null, ]);
        // cct-user: John
        DB::table("role_user")->insert([ "id" => 42, "app_id" => 3, "role_id" => 42, "user_id" => 4, "created_at" => null, "updated_at" => null, ]);
        // cct-guest: Lisa
        DB::table("role_user")->insert([ "id" => 43, "app_id" => 3, "role_id" => 43, "user_id" => 5, "created_at" => null, "updated_at" => null, ]);

    }
}
