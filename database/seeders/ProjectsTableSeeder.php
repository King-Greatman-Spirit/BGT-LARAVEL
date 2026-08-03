<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ProjectsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('projects')->delete();
        
        \DB::table('projects')->insert(array (
            0 => 
            array (
                'id' => 1,
                'client_id' => 55,
                'city_id' => 1,
                'title' => 'Niger Delta Pipeline Integrity Campaign',
                'slug' => 'niger-delta-pipeline-integrity-campaign',
                'description' => 'Comprehensive pipeline integrity and cleaning campaign delivered for major offshore assets.',
                'location' => 'Port Harcourt, Rivers State, Nigeria',
                'completion_date' => '2025-11-15',
                'created_at' => '2026-08-03 11:05:36',
                'updated_at' => '2026-08-03 11:05:36',
            ),
            1 => 
            array (
                'id' => 2,
                'client_id' => 75,
                'city_id' => 1,
                'title' => 'Offshore Pipeline Rehabilitation Project',
                'slug' => 'offshore-pipeline-rehabilitation-project',
                'description' => 'Rehabilitation of aged offshore export pipelines to restore full operational integrity and extend asset life.',
                'location' => 'Escravos, Delta State, Nigeria',
                'completion_date' => '2025-09-30',
                'created_at' => '2026-08-03 11:01:14',
                'updated_at' => '2026-08-03 11:01:14',
            ),
            2 => 
            array (
                'id' => 3,
                'client_id' => 62,
                'city_id' => 1,
                'title' => 'Industrial Facility Expansion',
                'slug' => 'industrial-facility-expansion',
                'description' => 'Expansion of an industrial processing facility to double throughput capacity while meeting modern HSE standards.',
                'location' => 'Ikeja, Lagos State, Nigeria',
                'completion_date' => '2025-06-18',
                'created_at' => '2026-08-03 11:01:14',
                'updated_at' => '2026-08-03 11:01:14',
            ),
            3 => 
            array (
                'id' => 4,
                'client_id' => 76,
                'city_id' => 1,
                'title' => 'Gas Processing Plant Upgrade',
                'slug' => 'gas-processing-plant-upgrade',
                'description' => 'Upgrade of gas processing trains to improve recovery efficiency and reduce flaring across the facility.',
                'location' => 'Bonny, Rivers State, Nigeria',
                'completion_date' => '2025-12-05',
                'created_at' => '2026-08-03 11:01:14',
                'updated_at' => '2026-08-03 11:01:14',
            ),
            4 => 
            array (
                'id' => 5,
                'client_id' => 73,
                'city_id' => 1,
                'title' => 'Tank Farm Construction & Commissioning',
                'slug' => 'tank-farm-construction-and-commissioning',
                'description' => 'Construction and commissioning of a new storage tank farm with fully automated transfer and safety systems.',
                'location' => 'Apapa, Lagos State, Nigeria',
                'completion_date' => '2025-08-22',
                'created_at' => '2026-08-03 11:01:14',
                'updated_at' => '2026-08-03 11:01:14',
            ),
            5 => 
            array (
                'id' => 6,
                'client_id' => 56,
                'city_id' => 1,
                'title' => 'Preventive Maintenance for Oil & Gas Equipment',
                'slug' => 'preventive-maintenance-oil-gas-equipment',
                'description' => 'Scheduled preventive maintenance programme for wellhead and process equipment across multiple facilities.',
                'location' => 'Egbema, Imo State, Nigeria',
                'completion_date' => '2025-10-10',
                'created_at' => '2026-08-03 11:01:14',
                'updated_at' => '2026-08-03 11:01:14',
            ),
            6 => 
            array (
                'id' => 7,
                'client_id' => 78,
                'city_id' => 1,
                'title' => 'Flow Station Modernization',
                'slug' => 'flow-station-modernization',
                'description' => 'Modernization of an ageing flow station to improve separation efficiency, metering accuracy and operational safety.',
                'location' => 'Ughelli, Delta State, Nigeria',
                'completion_date' => '2025-07-28',
                'created_at' => '2026-08-03 11:06:41',
                'updated_at' => '2026-08-03 11:06:41',
            ),
            7 => 
            array (
                'id' => 8,
                'client_id' => 72,
                'city_id' => 1,
                'title' => 'Wireline Well Services Campaign',
                'slug' => 'wireline-well-services-campaign',
                'description' => 'Multi-well wireline intervention campaign delivering slickline and e-line services across a producing field.',
                'location' => 'Port Harcourt, Rivers State, Nigeria',
                'completion_date' => '2025-11-02',
                'created_at' => '2026-08-03 11:06:41',
                'updated_at' => '2026-08-03 11:06:41',
            ),
            8 => 
            array (
                'id' => 9,
                'client_id' => 77,
                'city_id' => 1,
                'title' => 'Pig Manufacturing & Supply Program',
                'slug' => 'pig-manufacturing-and-supply-program',
                'description' => 'Engineering, manufacture and supply of custom pipeline pigs for cleaning and inspection across a national pipeline network.',
                'location' => 'Port Harcourt, Rivers State, Nigeria',
                'completion_date' => '2025-04-19',
                'created_at' => '2026-08-03 11:06:41',
                'updated_at' => '2026-08-03 11:06:41',
            ),
            9 => 
            array (
                'id' => 10,
                'client_id' => 70,
                'city_id' => 1,
                'title' => 'Chemical Cleaning & Facility Turnaround',
                'slug' => 'chemical-cleaning-facility-turnaround',
                'description' => 'Full facility turnaround including chemical cleaning, de-scaling and re-commissioning of process equipment.',
                'location' => 'Port Harcourt, Rivers State, Nigeria',
                'completion_date' => '2025-05-30',
                'created_at' => '2026-08-03 11:06:41',
                'updated_at' => '2026-08-03 11:06:41',
            ),
        ));
        
        
    }
}