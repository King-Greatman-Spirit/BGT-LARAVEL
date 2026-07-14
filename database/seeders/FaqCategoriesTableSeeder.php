<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class FaqCategoriesTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('faq_categories')->delete();
        
        \DB::table('faq_categories')->insert(array (
            0 => 
            array (
                'id' => 1,
                'name' => 'test',
                'slug' => 'test',
                'created_at' => '2026-06-10 13:57:03',
                'updated_at' => '2026-06-10 13:57:03',
            ),
        ));
        
        
    }
}