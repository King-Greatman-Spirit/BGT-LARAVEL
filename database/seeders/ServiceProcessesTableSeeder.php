<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ServiceProcessesTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('service_processes')->delete();
        
        \DB::table('service_processes')->insert(array (
            0 => 
            array (
                'id' => 2,
                'service_id' => 1,
                'first_name' => 'Pipeline',
                'last_name' => 'Commissioning',
                'description' => 'Pipeline Commissioning services to ensure safe and efficient start-up.',
                'image' => 'service_processes/1.jpg',
                'order' => 1,
                'created_at' => '2026-07-13 20:26:25',
                'updated_at' => '2026-07-13 20:26:25',
            ),
            1 => 
            array (
                'id' => 3,
                'service_id' => 1,
                'first_name' => 'Pipeline',
                'last_name' => 'Pigging',
                'description' => 'Pipeline Pigging services for maintenance and cleaning.',
                'image' => 'service_processes/2.jpg',
                'order' => 2,
                'created_at' => '2026-07-13 20:26:25',
                'updated_at' => '2026-07-13 20:26:25',
            ),
            2 => 
            array (
                'id' => 4,
                'service_id' => 1,
                'first_name' => 'Pipeline',
                'last_name' => 'Cleaning',
                'description' => 'Pipeline Cleaning to remove debris and scale.',
                'image' => 'service_processes/3.jpg',
                'order' => 3,
                'created_at' => '2026-07-13 20:26:25',
                'updated_at' => '2026-07-13 20:26:25',
            ),
            3 => 
            array (
                'id' => 5,
                'service_id' => 1,
                'first_name' => 'Profile',
                'last_name' => 'Survey',
                'description' => 'Profile Survey to accurately map the pipeline.',
                'image' => 'service_processes/4.jpeg',
                'order' => 4,
                'created_at' => '2026-07-13 20:26:25',
                'updated_at' => '2026-07-13 20:26:25',
            ),
            4 => 
            array (
                'id' => 6,
                'service_id' => 1,
                'first_name' => 'Pipeline',
                'last_name' => 'Hydro testing',
                'description' => 'Hydro testing to confirm structural integrity and detect leaks.',
                'image' => 'service_processes/5.jpg',
                'order' => 5,
                'created_at' => '2026-07-13 20:26:25',
                'updated_at' => '2026-07-13 20:26:25',
            ),
            5 => 
            array (
                'id' => 7,
                'service_id' => 1,
                'first_name' => 'Nitrogen',
                'last_name' => 'Generation',
                'description' => 'Nitrogen Generation for purging and drying operations.',
                'image' => 'service_processes/6.jpg',
                'order' => 6,
                'created_at' => '2026-07-13 20:26:25',
                'updated_at' => '2026-07-13 20:26:25',
            ),
            6 => 
            array (
                'id' => 8,
                'service_id' => 1,
                'first_name' => 'Leak',
                'last_name' => 'Detection',
                'description' => 'Leak Detection services to identify and locate pipeline breaches.',
                'image' => 'service_processes/7.jpg',
                'order' => 7,
                'created_at' => '2026-07-13 20:26:25',
                'updated_at' => '2026-07-13 20:26:25',
            ),
            7 => 
            array (
                'id' => 9,
                'service_id' => 2,
                'first_name' => 'Pipeline',
                'last_name' => 'Modification',
                'description' => 'Pipeline Modification to adapt and improve existing systems.',
                'image' => 'service_processes/8.jpg',
                'order' => 1,
                'created_at' => '2026-07-13 20:26:25',
                'updated_at' => '2026-07-13 20:26:25',
            ),
            8 => 
            array (
                'id' => 10,
                'service_id' => 2,
                'first_name' => 'Pigging',
                'last_name' => 'Barrels',
                'description' => 'Design and installation of Pigging Barrels.',
                'image' => 'service_processes/9.jpg',
                'order' => 2,
                'created_at' => '2026-07-13 20:26:25',
                'updated_at' => '2026-07-13 20:26:25',
            ),
            9 => 
            array (
                'id' => 11,
                'service_id' => 2,
                'first_name' => 'Pipeline',
                'last_name' => 'Construction',
                'description' => 'Comprehensive Pipeline Construction services.',
                'image' => 'service_processes/11.jpg',
                'order' => 3,
                'created_at' => '2026-07-13 20:26:25',
                'updated_at' => '2026-07-13 20:26:25',
            ),
            10 => 
            array (
                'id' => 12,
                'service_id' => 3,
                'first_name' => 'Geometry',
                'last_name' => 'Inspection',
                'description' => 'Geometry Inspection to identify physical deformations.',
                'image' => 'service_processes/13.jpg',
                'order' => 1,
                'created_at' => '2026-07-13 20:26:25',
                'updated_at' => '2026-07-13 20:26:25',
            ),
            11 => 
            array (
                'id' => 13,
                'service_id' => 3,
                'first_name' => 'MFL',
                'last_name' => 'Inspection',
                'description' => 'MFL Inspection using Magnetic Flux Leakage for corrosion detection.',
                'image' => 'service_processes/mfl.jpg',
                'order' => 2,
                'created_at' => '2026-07-13 20:26:25',
                'updated_at' => '2026-07-13 20:26:25',
            ),
            12 => 
            array (
                'id' => 14,
                'service_id' => 3,
                'first_name' => 'Ultrasonic',
            'last_name' => 'Testing (UT)',
            'description' => 'Ultrasonic Testing (UT) Tools for precise thickness measurements.',
                'image' => 'service_processes/1_3qRXJjN.jpg',
                'order' => 3,
                'created_at' => '2026-07-13 20:26:25',
                'updated_at' => '2026-07-13 20:26:25',
            ),
            13 => 
            array (
                'id' => 15,
                'service_id' => 4,
                'first_name' => 'Oilfield',
                'last_name' => 'Chemicals',
                'description' => 'Specialized Oilfield Chemicals for upstream operations.',
                'image' => 'service_processes/2_6C4O3bV.jpg',
                'order' => 1,
                'created_at' => '2026-07-13 20:26:25',
                'updated_at' => '2026-07-13 20:26:25',
            ),
            14 => 
            array (
                'id' => 16,
                'service_id' => 4,
                'first_name' => 'Production',
                'last_name' => 'Treating',
                'description' => 'Production Treating Chemicals for optimizing flow and stability.',
                'image' => 'service_processes/3_1rD4wvS.jpg',
                'order' => 2,
                'created_at' => '2026-07-13 20:26:25',
                'updated_at' => '2026-07-13 20:26:25',
            ),
            15 => 
            array (
                'id' => 17,
                'service_id' => 4,
                'first_name' => 'Gas',
                'last_name' => 'Treating',
                'description' => 'Gas Treating Chemicals for purifying natural gas streams.',
                'image' => 'service_processes/4_3Q10CrK.jpg',
                'order' => 3,
                'created_at' => '2026-07-13 20:26:25',
                'updated_at' => '2026-07-13 20:26:25',
            ),
            16 => 
            array (
                'id' => 18,
                'service_id' => 4,
                'first_name' => 'Chemical',
                'last_name' => 'De-waxing',
                'description' => 'Chemical De-waxing, De-scaling and De-sanding services.',
                'image' => 'service_processes/5_1i15e0V.jpg',
                'order' => 4,
                'created_at' => '2026-07-13 20:26:25',
                'updated_at' => '2026-07-13 20:26:25',
            ),
            17 => 
            array (
                'id' => 19,
                'service_id' => 4,
                'first_name' => 'Tank',
                'last_name' => 'Cleaning',
                'description' => 'Comprehensive Tank Cleaning services for industrial facilities.',
                'image' => 'service_processes/6_ABLuwFL.jpg',
                'order' => 5,
                'created_at' => '2026-07-13 20:26:25',
                'updated_at' => '2026-07-13 20:26:25',
            ),
            18 => 
            array (
                'id' => 20,
                'service_id' => 5,
                'first_name' => 'Foam',
                'last_name' => 'Pigs',
                'description' => 'High-quality Foam Pigs for versatile pipeline cleaning and swabbing.',
                'image' => 'service_processes/MD_Coated_Foam_Pigs.jpg',
                'order' => 1,
                'created_at' => '2026-07-13 20:26:25',
                'updated_at' => '2026-07-13 20:26:25',
            ),
            19 => 
            array (
                'id' => 21,
                'service_id' => 5,
                'first_name' => 'Cup &',
                'last_name' => 'Bi-directional',
                'description' => 'Cup Pigs & Bi-directional Pigs for aggressive cleaning and sealing.',
                'image' => 'service_processes/10IN_SOLID_CAST_PIG_CHEVRON.png',
                'order' => 2,
                'created_at' => '2026-07-13 20:26:25',
                'updated_at' => '2026-07-13 20:26:25',
            ),
            20 => 
            array (
                'id' => 22,
                'service_id' => 5,
                'first_name' => 'Specialized',
                'last_name' => 'Pigs',
                'description' => 'Specialized Pigs for Difficult or Unpigged Pipelines.',
                'image' => 'service_processes/vp.jpg',
                'order' => 3,
                'created_at' => '2026-07-13 20:26:25',
                'updated_at' => '2026-07-13 20:26:25',
            ),
            21 => 
            array (
                'id' => 23,
                'service_id' => 6,
                'first_name' => 'Gravel',
                'last_name' => 'Packing',
                'description' => 'Gravel Packing and Frack packing for sand control.',
                'image' => 'service_processes/sufe.jpg',
                'order' => 1,
                'created_at' => '2026-07-13 20:26:25',
                'updated_at' => '2026-07-13 20:26:25',
            ),
            22 => 
            array (
                'id' => 24,
                'service_id' => 6,
                'first_name' => 'Well',
                'last_name' => 'Stimulation',
                'description' => 'Well Stimulation services to enhance production rates.',
                'image' => 'service_processes/1_6tIGBqu.jpg',
                'order' => 2,
                'created_at' => '2026-07-13 20:26:25',
                'updated_at' => '2026-07-13 20:26:25',
            ),
            23 => 
            array (
                'id' => 25,
                'service_id' => 6,
                'first_name' => 'Well',
                'last_name' => 'Kill',
                'description' => 'Well Kill operations for safe well control.',
                'image' => 'service_processes/2_3M8ifF3.jpg',
                'order' => 3,
                'created_at' => '2026-07-13 20:26:25',
                'updated_at' => '2026-07-13 20:26:25',
            ),
            24 => 
            array (
                'id' => 26,
                'service_id' => 6,
                'first_name' => 'High Pressure',
                'last_name' => 'Pumping',
                'description' => 'High Pressure Pumping services for various well interventions.',
                'image' => 'service_processes/3_8cdhU1z.jpg',
                'order' => 4,
                'created_at' => '2026-07-13 20:26:25',
                'updated_at' => '2026-07-13 20:26:25',
            ),
            25 => 
            array (
                'id' => 27,
                'service_id' => 7,
                'first_name' => 'Open Hole',
                'last_name' => 'Logging',
                'description' => 'Open Hole Logging Services to evaluate formation properties.',
                'image' => 'service_processes/4_5eCFPRT.jpg',
                'order' => 1,
                'created_at' => '2026-07-13 20:26:25',
                'updated_at' => '2026-07-13 20:26:25',
            ),
            26 => 
            array (
                'id' => 28,
                'service_id' => 7,
                'first_name' => 'Cased Hole',
                'last_name' => 'Logging',
                'description' => 'Cased Hole Logging Services for well integrity and production monitoring.',
                'image' => 'service_processes/5_JOKtf7c.jpg',
                'order' => 2,
                'created_at' => '2026-07-13 20:26:25',
                'updated_at' => '2026-07-13 20:26:25',
            ),
            27 => 
            array (
                'id' => 29,
                'service_id' => 7,
                'first_name' => 'Perforations',
                'last_name' => '',
                'description' => 'Precision Perforations to establish communication between wellbore and reservoir.',
                'image' => 'service_processes/6_T3i23aF.jpg',
                'order' => 3,
                'created_at' => '2026-07-13 20:26:25',
                'updated_at' => '2026-07-13 20:26:25',
            ),
            28 => 
            array (
                'id' => 30,
                'service_id' => 7,
                'first_name' => 'Pipe',
                'last_name' => 'Recovery',
                'description' => 'Pipe Recovery Services for safely retrieving stuck pipe.',
                'image' => 'service_processes/7_1dscezW.jpg',
                'order' => 4,
                'created_at' => '2026-07-13 20:26:25',
                'updated_at' => '2026-07-13 20:26:25',
            ),
            29 => 
            array (
                'id' => 31,
                'service_id' => 8,
                'first_name' => 'Anti-Tamper',
            'last_name' => 'Locks (ATL)',
            'description' => 'Anti-Tamper Locks (ATL) to secure critical valves and equipment.',
                'image' => 'service_processes/atl.jpg',
                'order' => 1,
                'created_at' => '2026-07-13 20:26:25',
                'updated_at' => '2026-07-13 20:26:25',
            ),
            30 => 
            array (
                'id' => 32,
                'service_id' => 8,
                'first_name' => 'SureGuards',
                'last_name' => '',
                'description' => 'SureGuards for advanced physical protection.',
                'image' => 'service_processes/interlock.jpg',
                'order' => 2,
                'created_at' => '2026-07-13 20:26:25',
                'updated_at' => '2026-07-13 20:26:25',
            ),
            31 => 
            array (
                'id' => 33,
                'service_id' => 8,
                'first_name' => 'SASCADA',
                'last_name' => 'Monitoring',
                'description' => 'SASCADA Remote Monitoring for real-time facility oversight.',
                'image' => 'service_processes/sascada.jpg',
                'order' => 3,
                'created_at' => '2026-07-13 20:26:25',
                'updated_at' => '2026-07-13 20:26:25',
            ),
            32 => 
            array (
                'id' => 34,
                'service_id' => 8,
                'first_name' => 'V-Protector',
                'last_name' => '',
                'description' => 'V-Protector systems for robust valve security.',
                'image' => 'service_processes/vp_EerA9bw.jpg',
                'order' => 4,
                'created_at' => '2026-07-13 20:26:25',
                'updated_at' => '2026-07-13 20:26:25',
            ),
            33 => 
            array (
                'id' => 35,
                'service_id' => 8,
                'first_name' => 'Interlocks',
                'last_name' => '',
                'description' => 'Mechanical Interlocks to ensure correct operational sequences.',
                'image' => 'service_processes/interlock_27bB36F.jpg',
                'order' => 5,
                'created_at' => '2026-07-13 20:26:25',
                'updated_at' => '2026-07-13 20:26:25',
            ),
        ));
        
        
    }
}