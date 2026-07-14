<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class UsersTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('users')->delete();
        
        \DB::table('users')->insert(array (
            0 => 
            array (
                'id' => 1,
                'email' => 'admin@bg-technical.com',
                'username' => '',
                'email_verified_at' => NULL,
                'password' => '$2y$12$IV4dG5TywJVQVz9BXbgnV.cAGus8DCgUHDxfPV1y2FwjhBJ0hrok.',
                'first_name' => '',
                'last_name' => '',
                'phone_number' => NULL,
                'image' => NULL,
                'is_admin' => 0,
                'is_staff' => 0,
                'is_active' => 1,
                'remember_token' => NULL,
                'created_at' => '2026-06-05 10:14:11',
                'updated_at' => '2026-06-05 10:14:11',
            ),
            1 => 
            array (
                'id' => 2,
                'email' => 'ikechukwubendy8@gmail.com',
                'username' => '=adimin234',
                'email_verified_at' => NULL,
                'password' => '$2y$12$zcRzjOjUi4jcDmx..K26l.qlYMJGDk4rWUo9v7JSU.bGuFWQLFz2q',
                'first_name' => 'Paul',
                'last_name' => 'Bendy',
                'phone_number' => '+2348080602373',
                'image' => NULL,
                'is_admin' => 1,
                'is_staff' => 0,
                'is_active' => 1,
                'remember_token' => NULL,
                'created_at' => '2026-06-08 09:25:22',
                'updated_at' => '2026-06-08 09:25:22',
            ),
            2 => 
            array (
                'id' => 3,
                'email' => 'ikechukwubendy4@gmail.com',
                'username' => 'ikechukwubendy4',
                'email_verified_at' => NULL,
                'password' => '$2y$12$v9fuIfznsbKMId32LH5HSOTVZbncuT7O4/Ed1sPxDdswgru5MLZ1C',
                'first_name' => 'Paul',
                'last_name' => 'Bendy',
                'phone_number' => '+2348080602373',
                'image' => NULL,
                'is_admin' => 1,
                'is_staff' => 0,
                'is_active' => 1,
                'remember_token' => NULL,
                'created_at' => '2026-06-08 13:10:22',
                'updated_at' => '2026-06-08 13:10:22',
            ),
        ));
        
        
    }
}