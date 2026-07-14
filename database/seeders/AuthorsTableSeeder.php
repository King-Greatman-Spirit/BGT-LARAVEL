<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class AuthorsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('authors')->delete();
        
        \DB::table('authors')->insert(array (
            0 => 
            array (
                'id' => 1,
                'name' => 'Paul Bendy',
                'bio' => 'Bendy Paul Ikechukwu Intern',
                'image' => NULL,
                'user_id' => NULL,
                'created_at' => '2026-07-13 20:50:26',
                'updated_at' => '2026-07-13 20:50:26',
            ),
        ));
        
        
    }
}