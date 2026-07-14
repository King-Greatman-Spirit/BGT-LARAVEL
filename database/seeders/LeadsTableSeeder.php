<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class LeadsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('leads')->delete();
        
        \DB::table('leads')->insert(array (
            0 => 
            array (
                'id' => 1,
                'full_name' => 'Kamsiyochukwu Adaobi Ogbuefi',
                'email' => 'ogbuefikamsy@gmail.com',
                'phone_number' => '08103587678',
                'company_name' => 'NextTrend Capital',
                'job_title' => 'Manager',
                'service_requested' => NULL,
                'channel' => NULL,
                'message' => '123456778888',
                'status' => 'New',
                'created_at' => '2026-07-14 07:58:26',
                'updated_at' => '2026-07-14 07:58:26',
            ),
            1 => 
            array (
                'id' => 2,
                'full_name' => 'Paul Bendy',
                'email' => 'ikechukwubendy8@gmail.com',
                'phone_number' => '08080602373',
                'company_name' => 'Oil and Gas Information and Media Services Limited',
                'job_title' => 'data analyst',
                'service_requested' => NULL,
                'channel' => NULL,
                'message' => '1234567890

Other details: 12345678',
                'status' => 'New',
                'created_at' => '2026-07-14 12:18:59',
                'updated_at' => '2026-07-14 12:18:59',
            ),
        ));
        
        
    }
}