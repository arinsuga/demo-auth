<?php

use Illuminate\Database\Seeder;

class AppUserTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        //Reset table
        DB::table('app_user')->delete();

        /** Master Application Users */
        DB::table("app_user")->insert([ "id" => 1, "app_id" => 1, "user_id" => 1, "created_at" => null, "updated_at" => null ]); 
        
        /** Basic Users - cost control */
        DB::table("app_user")->insert([ "id" => 20, "app_id" => 2, "user_id" => 2, "created_at" => null, "updated_at" => null ]); 
        DB::table("app_user")->insert([ "id" => 21, "app_id" => 2, "user_id" => 3, "created_at" => null, "updated_at" => null ]); 
        DB::table("app_user")->insert([ "id" => 22, "app_id" => 2, "user_id" => 4, "created_at" => null, "updated_at" => null ]); 
        DB::table("app_user")->insert([ "id" => 23, "app_id" => 2, "user_id" => 5, "created_at" => null, "updated_at" => null ]); 
        /** Basic Users - checkpoint */
        DB::table("app_user")->insert([ "id" => 40, "app_id" => 3, "user_id" => 2, "created_at" => null, "updated_at" => null ]); 
        DB::table("app_user")->insert([ "id" => 41, "app_id" => 3, "user_id" => 3, "created_at" => null, "updated_at" => null ]); 
        DB::table("app_user")->insert([ "id" => 42, "app_id" => 3, "user_id" => 4, "created_at" => null, "updated_at" => null ]); 
        DB::table("app_user")->insert([ "id" => 43, "app_id" => 3, "user_id" => 5, "created_at" => null, "updated_at" => null ]); 
        
    }
}
