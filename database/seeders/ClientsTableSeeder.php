<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ClientsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('clients')->delete();
        
        \DB::table('clients')->insert(array (
            0 => 
            array (
                'id' => 55,
                'name' => '3X Engineering',
                'slug' => '3x-engineering',
                'logo' => 'clients/3X_Engineering.jpg',
                'description' => '3X ENGINEERING is a global leading company in pipeline repair and 
  maintenance using composite technology.',
                'created_at' => '2026-07-13 15:33:35',
                'updated_at' => '2026-07-13 15:33:35',
            ),
            1 => 
            array (
                'id' => 56,
                'name' => 'Agip',
                'slug' => 'agip',
                'logo' => 'clients/Agip.png',
                'description' => 'Agip is an Italian automotive gasoline, diesel, LPG, lubricants, fuel oil, and bitumen retailer,
  and a major player in upstream operations in Nigeria.',
                'created_at' => '2026-07-13 15:33:35',
                'updated_at' => '2026-07-13 15:33:35',
            ),
            2 => 
            array (
                'id' => 57,
                'name' => 'Coastal Chemical Co.',
                'slug' => 'coastal-chemical-co',
                'logo' => 'clients/Coastal_Chemical_Co..png',
                'description' => 'Coastal Chemical Co., LLC provides chemical      
  distribution and value-added services to the oil and gas industry.',
                'created_at' => '2026-07-13 15:33:35',
                'updated_at' => '2026-07-13 15:33:35',
            ),
            3 => 
            array (
                'id' => 58,
                'name' => 'EL-TOTUOMA International',
                'slug' => 'el-totuoma-international',
                'logo' => 'clients/EL-TOTUOMA_International.jpg',
                'description' => 'EL-TOTUOMA International Services   
  Limited is an indigenous company rendering engineering and oilfield services.',
                'created_at' => '2026-07-13 15:33:35',
                'updated_at' => '2026-07-13 15:33:35',
            ),
            4 => 
            array (
                'id' => 59,
                'name' => 'GD Engineering',
                'slug' => 'gd-engineering',
                'logo' => 'clients/GD_Engineering.jpg',
                'description' => 'GD Engineering is a market leader in the design and manufacture of
  advanced pipeline pigging solutions.',
                'created_at' => '2026-07-13 15:33:35',
                'updated_at' => '2026-07-13 15:33:35',
            ),
            5 => 
            array (
                'id' => 60,
                'name' => 'Glapwell Contracting',
                'slug' => 'glapwell-contracting',
                'logo' => 'clients/GLAPWELL_Contracting.jpg',
                'description' => 'Glapwell Contracting provides comprehensive     
  specialized services to the oil, gas, and power industries.',
                'created_at' => '2026-07-13 15:33:35',
                'updated_at' => '2026-07-13 15:33:35',
            ),
            6 => 
            array (
                'id' => 61,
                'name' => 'NDT Global',
                'slug' => 'ndt-global',
                'logo' => 'clients/NDT_Global.jpg',
                'description' => 'NDT Global is the leading provider of ultra-high-tech diagnostic inspection   
  solutions, advanced data analysis and integrity assessment services.',
                'created_at' => '2026-07-13 15:33:35',
                'updated_at' => '2026-07-13 15:33:35',
            ),
            7 => 
            array (
                'id' => 62,
                'name' => 'Oando',
                'slug' => 'oando',
                'logo' => 'clients/Oando_logo.jpg',
                'description' => 'Oando PLC is one of Africa\'s largest integrated energy solutions providers.',
                'created_at' => '2026-07-13 15:33:35',
                'updated_at' => '2026-07-13 15:33:35',
            ),
            8 => 
            array (
                'id' => 63,
                'name' => 'Pipeline Pigs & Accessories',
                'slug' => 'pipeline-pigs-accessories',
                'logo' => 'clients/Pipeline_Pigs__Accessories.png',
                'description' => 'Pipeline Pigs & Accessories   
  (PPA) designs, manufactures, and supplies pipeline pigging equipment and accessories.',
                    'created_at' => '2026-07-13 15:33:35',
                    'updated_at' => '2026-07-13 15:33:35',
                ),
                9 => 
                array (
                    'id' => 64,
                    'name' => 'Pure Technologies',
                    'slug' => 'pure-technologies',
                    'logo' => 'clients/Pure_Technologies.png',
                    'description' => 'Pure Technologies is a world leader in the development   
  and application of innovative technologies for inspection, monitoring and management of physical infrastructure.',
                    'created_at' => '2026-07-13 15:33:35',
                    'updated_at' => '2026-07-13 15:33:35',
                ),
                10 => 
                array (
                    'id' => 65,
                    'name' => 'Quest Integrity',
                    'slug' => 'quest-integrity',
                    'logo' => 'clients/Quest_Integrity.png',
                    'description' => 'Quest Integrity is a global leader in the development and      
  delivery of advanced inspection and engineering assessment services and software products.',
                    'created_at' => '2026-07-13 15:33:35',
                    'updated_at' => '2026-07-13 15:33:35',
                ),
                11 => 
                array (
                    'id' => 66,
                    'name' => 'Renaissance Africa Energy',
                    'slug' => 'renaissance-africa-energy',
                    'logo' => 'clients/RENAISSANCE-AFRICA-ENERGY-LOGO-update.png',
                    'description' => 'Renaissance Africa   
  Energy is an independent energy company focused on unlocking Africa\'s vast energy potential.',
                    'created_at' => '2026-07-13 15:33:35',
                    'updated_at' => '2026-07-13 15:33:35',
                ),
                12 => 
                array (
                    'id' => 67,
                    'name' => 'RYDLYME',
                    'slug' => 'rydlyme',
                    'logo' => 'clients/RYDLYME.png',
                    'description' => 'RYDLYME is the world\'s leading biodegradable descaler designed for the safe and       
  efficient removal of mineral deposits.',
                    'created_at' => '2026-07-13 15:33:35',
                    'updated_at' => '2026-07-13 15:33:35',
                ),
                13 => 
                array (
                    'id' => 68,
                    'name' => 'Smith Flow Control',
                    'slug' => 'smith-flow-control',
                    'logo' => 'clients/SMITHFLOW_Control.jpg',
                    'description' => 'Smith Flow Control specializes in the design and       
  manufacture of mechanical valve control equipment and valve interlocks.',
                    'created_at' => '2026-07-13 15:33:35',
                    'updated_at' => '2026-07-13 15:33:35',
                ),
                14 => 
                array (
                    'id' => 69,
                    'name' => 'Sonomatic',
                    'slug' => 'sonomatic',
                    'logo' => 'clients/SONOMATIC.jpg',
                    'description' => 'Sonomatic is a worldwide organization providing advanced NDT inspection services 
  and specialized engineering solutions.',
                    'created_at' => '2026-07-13 15:33:35',
                    'updated_at' => '2026-07-13 15:33:35',
                ),
                15 => 
                array (
                    'id' => 70,
                    'name' => 'TotalEnergies',
                    'slug' => 'totalenergies',
                    'logo' => 'clients/TotalEnergies_logo.svg.png',
                    'description' => 'TotalEnergies is a broad energy company that produces and   
  markets energies on a global scale: oil and biofuels, natural gas and green gases, renewables and electricity.',
                    'created_at' => '2026-07-13 15:33:35',
                    'updated_at' => '2026-07-13 15:33:35',
                ),
                16 => 
                array (
                    'id' => 71,
                    'name' => 'Addax Petroleum',
                    'slug' => 'addax-petroleum',
                    'logo' => 'clients/addax.jpg',
                    'description' => 'Addax Petroleum is an international oil and gas exploration and          
  production company with a strategic focus on Africa and the Middle East.',
                    'created_at' => '2026-07-13 15:33:35',
                    'updated_at' => '2026-07-13 15:33:35',
                ),
                17 => 
                array (
                    'id' => 72,
                    'name' => 'Baker Hughes',
                    'slug' => 'baker-hughes',
                    'logo' => 'clients/baker.jpg',
                    'description' => 'Baker Hughes is an energy technology company that provides solutions to energy 
  and industrial customers worldwide.',
                    'created_at' => '2026-07-13 15:33:35',
                    'updated_at' => '2026-07-13 15:33:35',
                ),
                18 => 
                array (
                    'id' => 73,
                    'name' => 'Chevron',
                    'slug' => 'chevron',
                    'logo' => 'clients/chevron.jpg',
                    'description' => 'Chevron is one of the world\'s leading integrated energy companies, involved in        
  virtually every facet of the energy industry.',
                    'created_at' => '2026-07-13 15:33:35',
                    'updated_at' => '2026-07-13 15:33:35',
                ),
                19 => 
                array (
                    'id' => 74,
                    'name' => 'ExxonMobil',
                    'slug' => 'exxonmobil',
                    'logo' => 'clients/exon.jpg',
                    'description' => 'ExxonMobil is one of the world\'s largest publicly traded energy providers and      
  chemical manufacturers.',
                    'created_at' => '2026-07-13 15:33:35',
                    'updated_at' => '2026-07-13 15:33:35',
                ),
                20 => 
                array (
                    'id' => 75,
                    'name' => 'Nestoil',
                    'slug' => 'nestoil',
                    'logo' => 'clients/nestoil.jpeg',
                    'description' => 'Nestoil is Nigeria\'s largest indigenous Engineering, Procurement, Construction and   
  Commissioning (EPCC) company in the oil and gas sector.',
                        'created_at' => '2026-07-13 15:33:35',
                        'updated_at' => '2026-07-13 15:33:35',
                    ),
                    21 => 
                    array (
                        'id' => 76,
                        'name' => 'Nigeria LNG',
                        'slug' => 'nigeria-lng',
                        'logo' => 'clients/nlg.png',
                    'description' => 'Nigeria LNG Limited (NLNG) is a liquefied natural gas-producing company and a major
  player in the global energy market.',
                    'created_at' => '2026-07-13 15:33:35',
                    'updated_at' => '2026-07-13 15:33:35',
                ),
                22 => 
                array (
                    'id' => 77,
                    'name' => 'NNPC',
                    'slug' => 'nnpc',
                    'logo' => 'clients/nnpc_lo.png',
                'description' => 'The Nigerian National Petroleum Company Limited (NNPC) is the state oil corporation through  
  which the federal government of Nigeria regulates and participates in the country\'s petroleum industry.',
                'created_at' => '2026-07-13 15:33:35',
                'updated_at' => '2026-07-13 15:33:35',
            ),
            23 => 
            array (
                'id' => 78,
                'name' => 'NPDC',
                'slug' => 'npdc',
                'logo' => 'clients/npdc.jpg',
            'description' => 'The Nigerian Petroleum Development Company (NPDC) is a fully-owned subsidiary of NNPC engaged in
  oil and gas exploration and production.',
            'created_at' => '2026-07-13 15:33:35',
            'updated_at' => '2026-07-13 15:33:35',
        ),
        24 => 
        array (
            'id' => 79,
            'name' => 'Oilserv',
            'slug' => 'oilserv',
            'logo' => 'clients/oilserve.jpeg',
            'description' => 'Oilserv is a leading provider of EPCIC (Engineering, Procurement, Construction,      
  Installation, and Commissioning) services in the pipeline and facilities sector.',
            'created_at' => '2026-07-13 15:33:35',
            'updated_at' => '2026-07-13 15:33:35',
        ),
    ));
        
        
    }
}