<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CompanyDetailsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('company_details')->delete();
        
        \DB::table('company_details')->insert(array (
            0 => 
            array (
                'id' => 1,
                'company_name' => 'BG-Technical',
                'website_address' => 'https://bg-technical.com',
                'email' => 'info@bg-technical.com',
                'phone_number' => '+234 800 000 0000',
                'logo' => NULL,
                'vision' => 'Our vision is to lead with technical excellence.',
                'social_links' => '[]',
                'created_at' => '2026-06-08 09:26:39',
                'updated_at' => '2026-06-08 09:26:39',
                'address' => NULL,
                'postal_code' => NULL,
            ),
        ));
        
        
    }
}