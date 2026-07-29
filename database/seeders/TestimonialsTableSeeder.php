<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class TestimonialsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('testimonials')->delete();
        
        \DB::table('testimonials')->insert(array (
            0 => 
            array (
                'id' => 1,
                'project_id' => NULL,
                'name' => 'Renaissance',
                'position' => 'Nigeria',
                'content' => 'BGT\'s expertise in pipeline integrity and pigging operations has significantly reduced our downtime and improved safety at our offshore facilities.',
                'image' => 'testimonials/RENAISSANCE-AFRICA-ENERGY-LOGO-update-Photoroom.png',
                'created_at' => '2026-07-14 12:05:28',
                'updated_at' => '2026-07-14 12:05:28',
            ),
            1 => 
            array (
                'id' => 2,
                'project_id' => NULL,
                'name' => 'Chevron',
                'position' => 'Nigeria',
                'content' => 'A trusted partner with high operational standards, BGT\'s responsive maintenance support kept our production on target during critical phases.',
                'image' => 'testimonials/chevron.jpg',
                'created_at' => '2026-07-14 12:05:29',
                'updated_at' => '2026-07-14 12:05:29',
            ),
            2 => 
            array (
                'id' => 3,
                'project_id' => NULL,
                'name' => 'TotalEnergies',
                'position' => 'Nigeria',
                'content' => 'Their technical proficiency and local manufacturing capabilities make BGT indispensable to our project success.',
                'image' => 'testimonials/TotalEnergies_logo.svg-Photoroom.png',
                'created_at' => '2026-07-14 12:05:29',
                'updated_at' => '2026-07-14 12:05:29',
            ),
            3 => 
            array (
                'id' => 4,
                'project_id' => NULL,
                'name' => 'Addax',
                'position' => 'Nigeria',
                'content' => 'BGT\'s commitment to quality and compliance helped us exceed environmental and safety requirements on multiple projects.',
                'image' => 'testimonials/addax.jpg',
                'created_at' => '2026-07-14 12:05:29',
                'updated_at' => '2026-07-14 12:05:29',
            ),
            4 => 
            array (
                'id' => 5,
                'project_id' => NULL,
                'name' => 'Oando PLC',
                'position' => 'Nigeria',
                'content' => 'Professionalism and reliability have been consistent in all our engagements with BGT.',
                'image' => 'testimonials/Oando_logo.jpg',
                'created_at' => '2026-07-14 12:05:30',
                'updated_at' => '2026-07-14 12:05:30',
            ),
            5 => 
            array (
                'id' => 6,
                'project_id' => NULL,
                'name' => 'Agip Oil',
                'position' => 'Nigeria',
                'content' => 'BGT\'s local manufacturing and rapid mobilisation capabilities have transformed our field turnaround timelines, delivering measurable improvements in uptime and contractor coordination.',
                'image' => 'testimonials/Agip.png',
                'created_at' => '2026-07-14 12:05:30',
                'updated_at' => '2026-07-14 12:05:30',
            ),
            6 => 
            array (
                'id' => 7,
                'project_id' => NULL,
                'name' => 'ExxonMobil',
                'position' => 'Nigeria',
                'content' => 'BGT\'s inline inspection and pigging expertise gives us greater confidence in pipeline integrity — their technical rigour and operational discipline reduce inspection windows and accelerate safe returns to service.',
                'image' => 'testimonials/exon.jpg',
                'created_at' => '2026-07-14 12:05:30',
                'updated_at' => '2026-07-14 12:05:30',
            ),
            7 => 
            array (
                'id' => 8,
                'project_id' => NULL,
                'name' => 'Baker Hughes',
                'position' => 'Nigeria',
                'content' => 'BGT\'s collaborative approach and adherence to global safety standards make them a dependable partner on complex integrity and maintenance campaigns.',
                'image' => 'testimonials/baker.jpg',
                'created_at' => '2026-07-14 12:05:30',
                'updated_at' => '2026-07-14 12:05:30',
            ),
            8 => 
            array (
                'id' => 9,
                'project_id' => NULL,
                'name' => 'Nestoil Limited',
                'position' => 'Nigeria',
                'content' => 'BGT delivered tailored pigging and repair solutions under difficult site constraints — their local knowledge and responsiveness proved critical to keeping our project on schedule.',
                'image' => 'testimonials/nestoil.jpeg',
                'created_at' => '2026-07-14 12:05:30',
                'updated_at' => '2026-07-14 12:05:30',
            ),
            9 => 
            array (
                'id' => 10,
                'project_id' => NULL,
                'name' => 'NLNG',
                'position' => 'Nigeria',
                'content' => 'BGT\'s integrated pipeline services and quality assurance processes have strengthened our compliance controls and reduced unplanned interruptions to gas delivery.',
                'image' => 'testimonials/nlg.png',
                'created_at' => '2026-07-14 12:05:30',
                'updated_at' => '2026-07-14 12:05:30',
            ),
            10 => 
            array (
                'id' => 11,
                'project_id' => NULL,
                'name' => 'NNPC',
                'position' => 'Nigeria',
                'content' => 'Working with BGT, we\'ve seen improved supply-chain responsiveness and a clear commitment to Nigerian content — a partner that understands both technical and regulatory demands.',
                'image' => 'testimonials/nnpc.png',
                'created_at' => '2026-07-14 12:05:30',
                'updated_at' => '2026-07-14 12:05:30',
            ),
            11 => 
            array (
                'id' => 12,
                'project_id' => NULL,
                'name' => 'NPDC',
                'position' => 'Nigeria',
                'content' => 'BGT\'s pragmatic engineering and maintenance delivery helped us de-risk operations and shorten mobilization times across multiple onshore campaigns.',
                'image' => 'testimonials/npdc.jpg',
                'created_at' => '2026-07-14 12:05:30',
                'updated_at' => '2026-07-14 12:05:30',
            ),
            12 => 
            array (
                'id' => 13,
                'project_id' => NULL,
                'name' => 'Oilserv Limited',
                'position' => 'Nigeria',
                'content' => 'BGT\'s engineering competence and project execution discipline consistently meet our expectations on turnkey pipeline works and maintenance contracts.',
                'image' => 'testimonials/oilserve.jpeg',
                'created_at' => '2026-07-14 12:05:31',
                'updated_at' => '2026-07-14 12:05:31',
            ),
            13 => 
            array (
                'id' => 14,
                'project_id' => NULL,
                'name' => '3X Engineering',
                'position' => 'Nigeria',
                'content' => 'BGT pairs innovative composite and mechanical repair techniques with on-the-ground experience — an ideal collaborator for fast, permanent repairs.',
                'image' => 'testimonials/3X_Engineering.jpg',
                'created_at' => '2026-07-14 12:05:31',
                'updated_at' => '2026-07-14 12:05:31',
            ),
            14 => 
            array (
                'id' => 15,
                'project_id' => NULL,
                'name' => 'Coastal Chemical',
                'position' => 'Nigeria',
                'content' => 'BGT\'s integration of chemical treatment programs with operational schedules improved asset performance while keeping safety and environmental controls front and centre.',
                'image' => 'testimonials/Coastal_Chemical_Co..png',
                'created_at' => '2026-07-14 12:05:31',
                'updated_at' => '2026-07-14 12:05:31',
            ),
            15 => 
            array (
                'id' => 16,
                'project_id' => NULL,
                'name' => 'EL-TOTUOMA',
                'position' => 'Nigeria',
                'content' => 'BGT\'s turnkey support and field expertise significantly boosted our project delivery confidence, even under compressed timelines.',
                'image' => 'testimonials/EL-TOTUOMA_International.jpg',
                'created_at' => '2026-07-14 12:05:31',
                'updated_at' => '2026-07-14 12:05:31',
            ),
            16 => 
            array (
                'id' => 17,
                'project_id' => NULL,
                'name' => 'GD Engineering',
                'position' => 'Nigeria',
                'content' => 'BGT\'s technical competence in pigging and flow-assurance solutions complements our systems engineering — delivering consistent, low-risk execution.',
                'image' => 'testimonials/GD_Engineering.jpg',
                'created_at' => '2026-07-14 12:05:31',
                'updated_at' => '2026-07-14 12:05:31',
            ),
            17 => 
            array (
                'id' => 18,
                'project_id' => NULL,
                'name' => 'GLAPWELL',
                'position' => 'Nigeria',
                'content' => 'BGT\'s disciplined project management and local fabrication capabilities make them a go-to partner for complex brownfield works.',
                'image' => 'testimonials/GLAPWELL_Contracting.jpg',
                'created_at' => '2026-07-14 12:05:31',
                'updated_at' => '2026-07-14 12:05:31',
            ),
            18 => 
            array (
                'id' => 19,
                'project_id' => NULL,
                'name' => 'NDT Global',
                'position' => 'Nigeria',
                'content' => 'BGT\'s field teams enable high-resolution inline inspection programmes to run efficiently — their operational knowledge ensures we get reliable data every time.',
                'image' => 'testimonials/NDT_Global.jpg',
                'created_at' => '2026-07-14 12:05:31',
                'updated_at' => '2026-07-14 12:05:31',
            ),
            19 => 
            array (
                'id' => 20,
                'project_id' => NULL,
                'name' => 'Pure Technologies',
                'position' => 'Nigeria',
                'content' => 'When deployed with BGT\'s local teams, our monitoring solutions have translated into actionable integrity strategies and measurable reductions in maintenance downtime.',
                'image' => 'testimonials/XwUqfZNtbq31sC9IUgK3rRznnXmiTcwuFDyL8KEc.png',
                'created_at' => '2026-07-14 12:05:31',
                'updated_at' => '2026-07-16 14:21:35',
            ),
            20 => 
            array (
                'id' => 21,
                'project_id' => NULL,
                'name' => 'Quest Integrity',
                'position' => 'Nigeria',
                'content' => 'BGT\'s operational execution and adherence to inspection protocols maximise the value of our advanced inspection tools in challenging environments.',
                'image' => 'testimonials/Quest_Integrity.png',
                'created_at' => '2026-07-14 12:05:31',
                'updated_at' => '2026-07-14 12:05:31',
            ),
            21 => 
            array (
                'id' => 22,
                'project_id' => NULL,
                'name' => 'RYDLYME',
                'position' => 'Nigeria',
                'content' => 'BGT\'s application of biodegradable descaling chemistries has improved cleaning cycles and reduced turnaround durations without compromising safety.',
                'image' => 'testimonials/RYDLYME_PuYqbIV.png',
                'created_at' => '2026-07-14 12:05:32',
                'updated_at' => '2026-07-14 12:05:32',
            ),
            22 => 
            array (
                'id' => 23,
                'project_id' => NULL,
                'name' => 'SMITH Flow',
                'position' => 'Nigeria',
                'content' => 'In partnership with BGT, our valve and flow-control solutions have been delivered with meticulous testing and documentation — improving operational reliability.',
                'image' => 'testimonials/SMITHFLOW_Control.jpg',
                'created_at' => '2026-07-14 12:05:32',
                'updated_at' => '2026-07-14 12:05:32',
            ),
            23 => 
            array (
                'id' => 24,
                'project_id' => NULL,
                'name' => 'SONOMATIC',
                'position' => 'Nigeria',
                'content' => 'BGT\'s collaboration in advanced NDT campaigns has reinforced integrity assurance across critical subsea and onshore assets.',
                'image' => 'testimonials/SONOMATIC.jpg',
                'created_at' => '2026-07-14 12:05:32',
                'updated_at' => '2026-07-14 12:05:32',
            ),
        ));
        
        
    }
}