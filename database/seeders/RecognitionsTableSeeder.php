<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class RecognitionsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('recognitions')->delete();
        
        \DB::table('recognitions')->insert(array (
            0 => 
            array (
                'id' => 1,
                'name' => 'HSE Company of the Year Award',
                'description' => 'Handing over the prestigious HSE Company of the Year award to the Chairman for our unwavering commitment to safety.',
                'image' => 'recognitions/HANDING_OVER_OF_THE_HSE_COMPANY_OF_THE_YEAR_AWARD_TO_THE_CHAIRMAN_B_1iU3hNe.jpeg',
                'created_at' => '2026-07-14 08:46:11',
                'updated_at' => '2026-07-14 08:46:11',
            ),
            1 => 
            array (
                'id' => 2,
                'name' => 'Excellence in Operations Award',
            'description' => 'The Head of Operations (HOO) receiving an award for excellence in field operations, pipeline integrity, and flawless project delivery.',
                'image' => 'recognitions/HOO_with_an_Award.jpeg',
                'created_at' => '2026-07-14 08:46:11',
                'updated_at' => '2026-07-14 08:46:11',
            ),
            2 => 
            array (
                'id' => 3,
                'name' => 'Outstanding Safety Leadership',
                'description' => 'Our HSE Manager proudly receiving recognition for outstanding safety leadership, maintaining a robust safety culture, and achieving zero  
  LTI milestones.',
                'image' => 'recognitions/HSE_Manager_with_an_Award.jpeg',
                'created_at' => '2026-07-14 08:46:11',
                'updated_at' => '2026-07-14 08:46:11',
            ),
            3 => 
            array (
                'id' => 4,
                'name' => 'Supply Chain & Admin Excellence',
                'description' => 'Our Procurement Manager and Admin Officer receiving an award for exceptional supply chain management and administrative efficiency.',
                'image' => 'recognitions/Procurement_mgr__Admin_Officer_receiving_an_Award.jpeg',
                'created_at' => '2026-07-14 08:46:11',
                'updated_at' => '2026-07-14 08:46:11',
            ),
            4 => 
            array (
                'id' => 5,
                'name' => 'Staff Appreciation and Dedication',
                'description' => 'Presentation of gift items to our dedicated staff members as a token of appreciation for their unwavering commitment to the company.',
                'image' => 'recognitions/Presentation_of_Gift_items_to_Staff.jpeg',
                'created_at' => '2026-07-14 08:46:11',
                'updated_at' => '2026-07-14 08:46:11',
            ),
            5 => 
            array (
                'id' => 6,
                'name' => 'Industry Innovation Award',
                'description' => 'BG Technical recognized for groundbreaking innovations in pipeline inspection technologies and in-line diagnostics at the annual industry 
  gala.',
                'image' => 'recognitions/20221104_121043.jpg',
                'created_at' => '2026-07-14 08:46:11',
                'updated_at' => '2026-07-14 08:46:11',
            ),
            6 => 
            array (
                'id' => 7,
                'name' => 'Local Content Development Recognition',
                'description' => 'Receiving the Local Content award for outstanding contribution to indigenous capacity building and technology transfer in the oil and gas 
  sector.',
                'image' => 'recognitions/20221104_121613.jpg',
                'created_at' => '2026-07-14 08:46:11',
                'updated_at' => '2026-07-14 08:46:11',
            ),
            7 => 
            array (
                'id' => 8,
                'name' => 'Pipeline Integrity Excellence',
                'description' => 'A proud moment for the team, receiving the Pipeline Integrity Excellence award in recognition of our world-class mechanical cleaning      
  solutions.',
                'image' => 'recognitions/20221104_122249.jpg',
                'created_at' => '2026-07-14 08:46:11',
                'updated_at' => '2026-07-14 08:46:11',
            ),
            8 => 
            array (
                'id' => 9,
            'name' => 'Corporate Social Responsibility (CSR)',
            'description' => 'Honored for our impactful Corporate Social Responsibility (CSR) initiatives, community engagement, and regional development programs.',
                'image' => 'recognitions/20221104_122644.jpg',
                'created_at' => '2026-07-14 08:46:11',
                'updated_at' => '2026-07-14 08:46:11',
            ),
            9 => 
            array (
                'id' => 10,
                'name' => 'Outstanding Service Delivery',
                'description' => 'Celebrating outstanding service delivery and operational excellence with our dedicated field service engineers and project management     
  team.',
                'image' => 'recognitions/WhatsApp_Image_2025-11-17_at_14.36.16.jpeg',
                'created_at' => '2026-07-14 08:46:11',
                'updated_at' => '2026-07-14 08:46:11',
            ),
            10 => 
            array (
                'id' => 11,
                'name' => 'NipeX Contractor of the Year',
                'description' => 'Awarded for exceptional client satisfaction and robust compliance during our major offshore pipeline commissioning campaigns.',
                'image' => 'recognitions/WhatsApp_Image_2025-11-17_at_14.36.16_1.jpeg',
                'created_at' => '2026-07-14 08:46:11',
                'updated_at' => '2026-07-14 08:46:11',
            ),
            11 => 
            array (
                'id' => 12,
                'name' => 'Safety Culture Champion',
                'description' => 'Recognized as the Safety Culture Champion for our strict adherence to HSE standards and flawless execution of critical operations.',
                'image' => 'recognitions/WhatsApp_Image_2025-11-17_at_14.36.17_1.jpeg',
                'created_at' => '2026-07-14 08:46:11',
                'updated_at' => '2026-07-14 08:46:11',
            ),
            12 => 
            array (
                'id' => 13,
                'name' => 'Executive Leadership Recognition',
                'description' => 'Executive leadership receiving a distinguished industry award for strategic growth, innovation, and long-term sector collaboration.',
                'image' => 'recognitions/WhatsApp_Image_2025-11-17_at_15.07.17.jpeg',
                'created_at' => '2026-07-14 08:46:11',
                'updated_at' => '2026-07-14 08:46:11',
            ),
            13 => 
            array (
                'id' => 14,
                'name' => 'Safety Excellence Award 2026',
                'description' => 'BG Technical Limited was honoured with a Safety Excellence Award in recognition of its outstanding commitment to safety. The award was presented to our Chairman, Engr. Geoff Onuoha, and reflects the dedication of our team in maintaining a strong culture of safety and operational excellence.',
                'image' => 'recognitions/6s76MpmdQETg8fgkuWLWjosJUA5DgLeM9cBI4JC4.jpg',
                'created_at' => '2026-07-16 11:54:20',
                'updated_at' => '2026-07-16 11:54:20',
            ),
        ));
        
        
    }
}