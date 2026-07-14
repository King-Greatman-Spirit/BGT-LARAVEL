<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class FaqQuestionsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('faq_questions')->delete();
        
        \DB::table('faq_questions')->insert(array (
            0 => 
            array (
                'id' => 2,
                'category_id' => 1,
                'question' => 'test question',
                'answer' => 'test 123',
                'order' => 1,
                'created_at' => '2026-06-10 14:30:23',
                'updated_at' => '2026-06-10 14:30:23',
            ),
        ));
        
        
    }
}