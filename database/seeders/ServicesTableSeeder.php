<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ServicesTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('services')->delete();
        
        \DB::table('services')->insert(array (
            0 => 
            array (
                'id' => 1,
                'name' => 'Pipeline and Process Services',
                'slug' => 'pipeline-process-services',
                'description' => 'Our comprehensive Pipeline & Process Services include a range of specialized  
  solutions for pre-commissioning, maintenance, and decommissioning.',
                'image' => 'services/pps.jpg',
                'created_at' => '2026-07-13 20:26:25',
                'updated_at' => '2026-07-13 20:26:25',
            ),
            1 => 
            array (
                'id' => 2,
                'name' => 'Pipeline Construction',
                'slug' => 'pipeline-construction',
                'description' => 'Our range of Pipeline Construction Services includes modification, pigging barrels, and 
  general construction.',
                'image' => 'services/AZzJxBnl5K7Np6eFrboGqN3C5f7UN16WNQ94qLHt.jpg',
                'created_at' => '2026-07-13 20:26:25',
                'updated_at' => '2026-08-04 13:17:52',
            ),
            2 => 
            array (
                'id' => 3,
                'name' => 'Inline Inspection',
                'slug' => 'inline-inspection',
                'description' => 'Our inline Inspection Services include geometry, MFL, and UT tools to accurately assess pipeline
  integrity.',
                'image' => 'services/1.jpg',
                'created_at' => '2026-07-13 20:26:25',
                'updated_at' => '2026-07-13 20:26:25',
            ),
            3 => 
            array (
                'id' => 4,
                'name' => 'Upstream Chemical & Facility Cleaning',
                'slug' => 'upstream-chemical-facility-cleaning',
                'description' => 'Our range of products and services include treating       
  chemicals and specialized tank cleaning.',
                'image' => 'services/1v4fNkEJEmWsTiaRLWGlExpemwkKDfIvxPVSenmw.jpg',
                'created_at' => '2026-07-13 20:26:25',
                'updated_at' => '2026-08-04 13:21:52',
            ),
            4 => 
            array (
                'id' => 5,
                'name' => 'Pigs Manufacture',
                'slug' => 'pigs-manufacture',
                'description' => 'Developments and exchange of ideas in the industry. Our range of Pigs includes foam, cup, and     
  specialized pigs.',
                'image' => 'services/QwdwFEdWIrX0KlvpfJPj5LwO3rcbe0SZdikuqGtQ.jpg',
                'created_at' => '2026-07-13 20:26:25',
                'updated_at' => '2026-08-04 13:22:40',
            ),
            5 => 
            array (
                'id' => 6,
                'name' => 'Production Enhancement',
                'slug' => 'production-enhancement',
                'description' => 'Our range of Well Services includes stimulation, gravel packing, well kill, and high  
  pressure pumping.',
                'image' => 'services/Qg7xvO0VIISu8XcJ22ZedTV9YpSl4aZVrf3hsPWX.jpg',
                'created_at' => '2026-07-13 20:26:25',
                'updated_at' => '2026-08-04 13:23:50',
            ),
            6 => 
            array (
                'id' => 7,
                'name' => 'Wireline Services',
                'slug' => 'wireline-services',
                'description' => 'Our range of Wireline Services include open/cased hole logging, perforations, and pipe recovery.
  ',
                'image' => 'services/14.jpg',
                'created_at' => '2026-07-13 20:26:25',
                'updated_at' => '2026-07-13 20:26:25',
            ),
            7 => 
            array (
                'id' => 8,
                'name' => 'Wellhead & Facility Protection',
                'slug' => 'wellhead-facility-protection',
                'description' => 'Comprehensive wellhead protection covering ATL, SureGuards, SASCADA, V- 
  Protector, and Interlocks.',
                'image' => 'services/main_E5b5s8U.jpg',
                'created_at' => '2026-07-13 20:26:25',
                'updated_at' => '2026-07-13 20:26:25',
            ),
        ));
        
        
    }
}