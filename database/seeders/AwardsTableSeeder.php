<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class AwardsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('awards')->delete();
        
        \DB::table('awards')->insert(array (
            0 => 
            array (
                'id' => 1,
                'name' => '2014 HSE Recognition Award',
                'description' => 'Awarded for outstanding HSE recognition in 2014.',
                'image' => 'awards/2014_HSE_Recognition_Award.jpg',
                'created_at' => '2026-07-13 15:56:03',
                'updated_at' => '2026-07-13 15:56:03',
            ),
            1 => 
            array (
                'id' => 2,
                'name' => '2018-2019 Safety Leadership Recognition Award',
                'description' => 'Awarded for exceptional safety leadership across 2018-2019.',
                'image' => 'awards/2018-2019_Safety_Leadership_Recognition_Award.jpg',
                'created_at' => '2026-07-13 15:56:03',
                'updated_at' => '2026-07-13 15:56:03',
            ),
            2 => 
            array (
                'id' => 3,
                'name' => '2025 Awards for Leadership and Health Implementation',
                'description' => 'Awarded for excellence in leadership and health implementation in 2025.',
                'image' => 'awards/2025_Awards_for_Leadership_etc__Health_Implementation.jpeg',
                'created_at' => '2026-07-13 15:56:03',
                'updated_at' => '2026-07-13 15:56:03',
            ),
            3 => 
            array (
                'id' => 4,
                'name' => 'HSE ALIVE Pipeline System Award',
                'description' => 'Recognizing the successful implementation of the HSE ALIVE Pipeline System.',
                'image' => 'awards/HSE_ALIVE_-_PIPELINE_SYSTEM.jpg',
                'created_at' => '2026-07-13 15:56:03',
                'updated_at' => '2026-07-13 15:56:03',
            ),
            4 => 
            array (
                'id' => 5,
                'name' => 'July 2019 Safety Performance Award',
                'description' => 'Awarded for exceptional safety performance in July 2019.',
                'image' => 'awards/July_2019_Safety_Performance_Award.jpg',
                'created_at' => '2026-07-13 15:56:03',
                'updated_at' => '2026-07-13 15:56:03',
            ),
            5 => 
            array (
                'id' => 6,
                'name' => 'June 2014 HSE Milestone Achievement',
                'description' => 'Recognizing a major HSE milestone achieved in June 2014.',
                'image' => 'awards/June_2014_HSE_MILESTONE_ACHIEVEMENT.jpg',
                'created_at' => '2026-07-13 15:56:03',
                'updated_at' => '2026-07-13 15:56:03',
            ),
            6 => 
            array (
                'id' => 7,
            'name' => 'June 2023 Award for Wellness Care (Leadership Category)',
                'description' => 'Awarded for leadership in wellness care in June 2023.',
                'image' => 'awards/June_2023_Award_for_Wellness_Care__Leadership_Category.jpg',
                'created_at' => '2026-07-13 15:56:03',
                'updated_at' => '2026-07-13 15:56:03',
            ),
            7 => 
            array (
                'id' => 8,
                'name' => 'Nov 2022 Business Delivery Award',
                'description' => 'Awarded for exceptional business delivery in Nov 2022.',
                'image' => 'awards/Nov_2022_Business_Delivery_Award.jpg',
                'created_at' => '2026-07-13 15:56:03',
                'updated_at' => '2026-07-13 15:56:03',
            ),
            8 => 
            array (
                'id' => 9,
                'name' => 'Nov 2022 Business Delivery Award Nominee Certificate',
                'description' => 'Nominee certificate for the Nov 2022 Business Delivery Award.',
                'image' => 'awards/Nov_2022_Business_Delivery_Award_Nominee_Certificate.jpg',
                'created_at' => '2026-07-13 15:56:03',
                'updated_at' => '2026-07-13 15:56:03',
            ),
            9 => 
            array (
                'id' => 10,
                'name' => 'Nov 2022 Enterprise First Award Nominee Certificate',
                'description' => 'Nominee certificate for the Nov 2022 Enterprise First Award.',
                'image' => 'awards/Nov_2022_Enterprise_First_Award_Nominee_Certificate.jpg',
                'created_at' => '2026-07-13 15:56:03',
                'updated_at' => '2026-07-13 15:56:03',
            ),
            10 => 
            array (
                'id' => 11,
                'name' => 'Nov 2022 HSE Company of the Year',
                'description' => 'Awarded the title of HSE Company of the Year in Nov 2022.',
                'image' => 'awards/Nov_2022_HSE_COMPANY_OF_THE_YEAR.jpg',
                'created_at' => '2026-07-13 15:56:03',
                'updated_at' => '2026-07-13 15:56:03',
            ),
            11 => 
            array (
                'id' => 12,
                'name' => 'Nov 2022 HSE Compliance Award',
                'description' => 'Awarded for outstanding HSE compliance in Nov 2022.',
                'image' => 'awards/Nov_2022_HSE_COMPLIANCE_AWARD.jpg',
                'created_at' => '2026-07-13 15:56:03',
                'updated_at' => '2026-07-13 15:56:03',
            ),
            12 => 
            array (
                'id' => 13,
                'name' => 'Nov 2022 HSE Company of the Year Award',
                'description' => 'Awarded the title of HSE Company of the Year Award in Nov 2022.',
                'image' => 'awards/Nov_2022_HSE_Company_of_the_Year_Award.jpg',
                'created_at' => '2026-07-13 15:56:03',
                'updated_at' => '2026-07-13 15:56:03',
            ),
            13 => 
            array (
                'id' => 14,
                'name' => 'Nov 2022 HSE Compliance Award Nominee Certificate',
                'description' => 'Nominee certificate for the Nov 2022 HSE Compliance Award.',
                'image' => 'awards/Nov_2022_HSE_Compliance_Award_Nominee_Certificate.jpg',
                'created_at' => '2026-07-13 15:56:03',
                'updated_at' => '2026-07-13 15:56:03',
            ),
            14 => 
            array (
                'id' => 15,
                'name' => 'Nov 2022 Safety Leadership Award Nominee Certificate',
                'description' => 'Nominee certificate for the Nov 2022 Safety Leadership Award.',
                'image' => 'awards/Nov_2022_Safety_Leadership_Award_Nominee_Certificate.jpg',
                'created_at' => '2026-07-13 15:56:03',
                'updated_at' => '2026-07-13 15:56:03',
            ),
            15 => 
            array (
                'id' => 16,
                'name' => 'Nov 2025 CEO Goal Zero Leadership Award',
                'description' => 'Awarded the CEO Goal Zero Leadership Award in Nov 2025.',
                'image' => 'awards/Nov_2025_CEO_GOAL_ZERO_LEADERSHIP_AWARD.jpeg',
                'created_at' => '2026-07-13 15:56:03',
                'updated_at' => '2026-07-13 15:56:03',
            ),
            16 => 
            array (
                'id' => 17,
                'name' => '2026 Resonance Recognision award of Speaking Up, Competence, Ethics & Compliance',
                'description' => 'Resonance Recognision award of Speaking Up, Competence, Ethics & Compliance',
                'image' => 'awards/grtyeoZ4HQNf5sUfM1xFbehHa6vaFccsfhzEthrg.jpg',
                'created_at' => '2026-08-04 08:42:59',
                'updated_at' => '2026-08-04 08:45:25',
            ),
        ));
        
        
    }
}