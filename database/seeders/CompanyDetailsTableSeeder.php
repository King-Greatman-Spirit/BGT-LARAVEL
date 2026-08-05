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
                'company_name' => 'BG Technical',
                'website_address' => 'https://bgtechnical.com',
                'email' => 'bgtsales@bgtechnical.com',
                'phone_number' => '+234(0)91-699-89679',
                'logo' => NULL,
                'vision' => '<p>Our vision is to lead with technical excellence.</p>',
                'social_links' => '[{"url": "https://www.linkedin.com/company/b-g-tech/", "platform": "LinkedIn"}]',
                'created_at' => '2026-06-08 09:26:39',
                'updated_at' => '2026-08-05 08:03:04',
                'address' => NULL,
                'postal_code' => NULL,
            ),
        ));
        
        
    }
}