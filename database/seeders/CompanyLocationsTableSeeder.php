<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CompanyLocationsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('company_locations')->delete();
        
        \DB::table('company_locations')->insert(array (
            0 => 
            array (
                'id' => 1,
                'name' => 'Head Office',
                'address' => '149 Trans Amadi Ind. Layout, Port Harcourt, Rivers, Nigeria',
                'phone' => '2349169989679, +234-803-316-7435, +234-803-548-0020, +234-807-701-7671, +234-903-900-0029, +234-803-548-0017, +234-916-998-9698, +234-806-250-2275, +234-707-701-7672.',
                'fax' => NULL,
                'postal_code' => '500272',
                'order' => 1,
                'created_at' => '2026-07-14 11:57:53',
                'updated_at' => '2026-07-14 11:57:53',
            ),
            1 => 
            array (
                'id' => 2,
                'name' => 'USA Office',
                'address' => '12808 West Airport Blvd Suite 250, Sugar Land, TX 77478, USA.',
                'phone' => '+1-281-240-1030',
                'fax' => '+1-281-935-8849',
                'postal_code' => NULL,
                'order' => 2,
                'created_at' => '2026-07-14 11:57:53',
                'updated_at' => '2026-07-14 11:57:53',
            ),
            2 => 
            array (
                'id' => 3,
                'name' => 'Lagos Office',
                'address' => '1 Femi Sule Street, Dideolu Estate, Behind Ark Towers, Off Ligali Ayorinde, Victoria Island, Lagos.',
                'phone' => '+234-803-548-0012, +234-803-548-0025.',
                'fax' => NULL,
                'postal_code' => NULL,
                'order' => 3,
                'created_at' => '2026-07-14 11:57:53',
                'updated_at' => '2026-07-14 11:57:53',
            ),
        ));
        
        
    }
}