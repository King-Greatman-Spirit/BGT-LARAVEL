<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class PartnersTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('partners')->delete();
        
        \DB::table('partners')->insert(array (
            0 => 
            array (
                'id' => 1,
                'name' => '3X Engineering',
                'slug' => '3x-engineering',
                'logo' => 'partners/3X_Engineering.jpg',
                'link' => 'https://www.3xengineering.com/',
                'description' => '3X ENGINEERING is a global     
  leading company in pipeline repair and maintenance using composite technology.',
                'created_at' => '2026-07-13 16:14:49',
                'updated_at' => '2026-07-13 16:14:49',
            ),
            1 => 
            array (
                'id' => 2,
                'name' => 'Coastal Chemical Co.',
                'slug' => 'coastal-chemical-co',
                'logo' => 'partners/Coastal_Chemical_Co..png',
                'link' => NULL,
                'description' => 'Coastal Chemical Co., LLC provides        
  chemical distribution and value-added services to the oil and gas industry.',
                'created_at' => '2026-07-13 16:14:49',
                'updated_at' => '2026-07-13 16:14:49',
            ),
            2 => 
            array (
                'id' => 3,
                'name' => 'EL-TOTUOMA International',
                'slug' => 'el-totuoma-international',
                'logo' => 'partners/EL-TOTUOMA_International.jpg',
                'link' => NULL,
                'description' => 'EL-TOTUOMA International     
  Services Limited is an indigenous company rendering engineering and oilfield services.',
                'created_at' => '2026-07-13 16:14:49',
                'updated_at' => '2026-07-13 16:14:49',
            ),
            3 => 
            array (
                'id' => 4,
                'name' => 'GD Engineering',
                'slug' => 'gd-engineering',
                'logo' => 'partners/GD_Engineering.jpg',
                'link' => NULL,
                'description' => 'GD Engineering is a market leader in the design and        
  manufacture of advanced pipeline pigging solutions.',
                'created_at' => '2026-07-13 16:14:49',
                'updated_at' => '2026-07-13 16:14:49',
            ),
            4 => 
            array (
                'id' => 5,
                'name' => 'Glapwell Contracting',
                'slug' => 'glapwell-contracting',
                'logo' => 'partners/GLAPWELL_Contracting.jpg',
                'link' => NULL,
                'description' => 'Glapwell Contracting provides            
  comprehensive specialized services to the oil, gas, and power industries.',
                'created_at' => '2026-07-13 16:14:49',
                'updated_at' => '2026-07-13 16:14:49',
            ),
            5 => 
            array (
                'id' => 6,
                'name' => 'NDT Global',
                'slug' => 'ndt-global',
                'logo' => 'partners/NDT_Global.jpg',
                'link' => 'https://www.ndt-global.com/',
                'description' => 'NDT Global is the leading provider of ultra-  
  high-tech diagnostic inspection solutions, advanced data analysis and integrity assessment services.',
                'created_at' => '2026-07-13 16:14:49',
                'updated_at' => '2026-07-13 16:14:49',
            ),
            6 => 
            array (
                'id' => 7,
                'name' => 'NNPC',
                'slug' => 'nnpc',
                'logo' => 'partners/Nigerian_National_Petroleum_Company_logo.png',
                'link' => 'https://nnpcgroup.com/',
                'description' => 'The Nigerian National Petroleum  
  Company Limited (NNPC) is the state oil corporation through which the federal government of Nigeria regulates and participates in the   
  country\'s petroleum industry.',
                'created_at' => '2026-07-13 16:14:49',
                'updated_at' => '2026-07-13 16:14:49',
            ),
            7 => 
            array (
                'id' => 8,
                'name' => 'Oando',
                'slug' => 'oando',
                'logo' => 'partners/Oando_logo.jpg',
                'link' => 'https://www.oandoplc.com/',
                'description' => 'Oando PLC is one of Africa\'s largest integrated energy   
  solutions providers.',
                'created_at' => '2026-07-13 16:14:49',
                'updated_at' => '2026-07-13 16:14:49',
            ),
            8 => 
            array (
                'id' => 9,
                'name' => 'PPMC',
                'slug' => 'ppmc',
                'logo' => 'partners/PPMC.jpg',
                'link' => NULL,
            'description' => 'Pipelines and Product Marketing Company (PPMC) is a subsidiary of NNPC operating         
  refineries and pipelines.',
            'created_at' => '2026-07-13 16:14:49',
            'updated_at' => '2026-07-13 16:14:49',
        ),
        9 => 
        array (
            'id' => 10,
            'name' => 'Pipeline Pigs & Accessories',
            'slug' => 'pipeline-pigs-accessories',
            'logo' => 'partners/Pipeline_Pigs__Accessories.png',
            'link' => NULL,
            'description' => 'Pipeline Pigs &        
  Accessories (PPA) designs, manufactures, and supplies pipeline pigging equipment and accessories.',
                'created_at' => '2026-07-13 16:14:49',
                'updated_at' => '2026-07-13 16:14:49',
            ),
            10 => 
            array (
                'id' => 11,
                'name' => 'Pure Technologies',
                'slug' => 'pure-technologies',
                'logo' => 'partners/Pure_Technologies.png',
                'link' => 'https://www.puretechltd.com/',
                'description' => 'Pure Technologies is a  
  world leader in the development and application of innovative technologies for inspection, monitoring and management of physical        
  infrastructure.',
                'created_at' => '2026-07-13 16:14:49',
                'updated_at' => '2026-07-13 16:14:49',
            ),
            11 => 
            array (
                'id' => 12,
                'name' => 'Quest Integrity',
                'slug' => 'quest-integrity',
                'logo' => 'partners/Quest_Integrity.png',
                'link' => 'https://www.questintegrity.com/',
                'description' => 'Quest Integrity is a global
  leader in the development and delivery of advanced inspection and engineering assessment services and software products.',
                'created_at' => '2026-07-13 16:14:49',
                'updated_at' => '2026-07-13 16:14:49',
            ),
            12 => 
            array (
                'id' => 13,
                'name' => 'RYDLYME',
                'slug' => 'rydlyme',
                'logo' => 'partners/RYDLYME.png',
                'link' => 'https://www.rydlyme.com/',
                'description' => 'RYDLYME is the world\'s leading biodegradable descaler    
  designed for the safe and efficient removal of mineral deposits.',
                'created_at' => '2026-07-13 16:14:49',
                'updated_at' => '2026-07-13 16:14:49',
            ),
            13 => 
            array (
                'id' => 14,
                'name' => 'Smith Flow Control',
                'slug' => 'smith-flow-control',
                'logo' => 'partners/SMITHFLOW_Control.jpg',
                'link' => 'https://www.smithflowcontrol.com/',
                'description' => 'Smith Flow       
  Control specializes in the design and manufacture of mechanical valve control equipment and valve interlocks.',
                'created_at' => '2026-07-13 16:14:49',
                'updated_at' => '2026-07-13 16:14:49',
            ),
            14 => 
            array (
                'id' => 15,
                'name' => 'Sonomatic',
                'slug' => 'sonomatic',
                'logo' => 'partners/SONOMATIC.jpg',
                'link' => 'https://sonomatic.com/',
                'description' => 'Sonomatic is a worldwide organization providing       
  advanced NDT inspection services and specialized engineering solutions.',
                'created_at' => '2026-07-13 16:14:49',
                'updated_at' => '2026-07-13 16:14:49',
            ),
            15 => 
            array (
                'id' => 16,
                'name' => 'Seplat Energy',
                'slug' => 'seplat-energy',
                'logo' => 'partners/Seplat_Energy.png',
                'link' => 'https://www.seplatenergy.com/',
                'description' => 'Seplat Energy is a leading Nigerian
  independent energy company listed on both the Nigerian Exchange and the London Stock Exchange.',
                'created_at' => '2026-07-13 16:14:49',
                'updated_at' => '2026-07-13 16:14:49',
            ),
            16 => 
            array (
                'id' => 17,
                'name' => 'Addax Petroleum',
                'slug' => 'addax-petroleum',
                'logo' => 'partners/addax.jpg',
                'link' => NULL,
                'description' => 'Addax Petroleum is an international oil and gas exploration and   
  production company with a strategic focus on Africa and the Middle East.',
                'created_at' => '2026-07-13 16:14:49',
                'updated_at' => '2026-07-13 16:14:49',
            ),
            17 => 
            array (
                'id' => 18,
                'name' => 'Agip',
                'slug' => 'agip',
                'logo' => 'partners/agip.png',
                'link' => NULL,
                'description' => 'Agip is a major player in upstream operations in Nigeria, part of the Eni group.',
                'created_at' => '2026-07-13 16:14:49',
                'updated_at' => '2026-07-13 16:14:49',
            ),
            18 => 
            array (
                'id' => 19,
                'name' => 'Baker Hughes',
                'slug' => 'baker-hughes',
                'logo' => 'partners/baker.jpg',
                'link' => 'https://www.bakerhughes.com/',
                'description' => 'Baker Hughes is an energy technology company  
  that provides solutions to energy and industrial customers worldwide.',
                'created_at' => '2026-07-13 16:14:49',
                'updated_at' => '2026-07-13 16:14:49',
            ),
            19 => 
            array (
                'id' => 20,
                'name' => 'Chevron',
                'slug' => 'chevron',
                'logo' => 'partners/chevron.jpg',
                'link' => 'https://www.chevron.com/',
                'description' => 'Chevron is one of the world\'s leading integrated energy  
  companies, involved in virtually every facet of the energy industry.',
                'created_at' => '2026-07-13 16:14:49',
                'updated_at' => '2026-07-13 16:14:49',
            ),
            20 => 
            array (
                'id' => 21,
                'name' => 'ExxonMobil',
                'slug' => 'exxonmobil',
                'logo' => 'partners/exon.jpg',
                'link' => 'https://corporate.exxonmobil.com/',
                'description' => 'ExxonMobil is one of the world\'s largest     
  publicly traded energy providers and chemical manufacturers.',
                'created_at' => '2026-07-13 16:14:49',
                'updated_at' => '2026-07-13 16:14:49',
            ),
            21 => 
            array (
                'id' => 22,
                'name' => 'Linalogue',
                'slug' => 'linalogue',
                'logo' => 'partners/linalogue-Photoroom.png',
                'link' => NULL,
                'description' => 'Linalogue is a specialized engineering and technical services   
  partner.',
                'created_at' => '2026-07-13 16:14:49',
                'updated_at' => '2026-07-13 16:14:49',
            ),
            22 => 
            array (
                'id' => 23,
                'name' => 'Nestoil',
                'slug' => 'nestoil',
                'logo' => 'partners/nestoil.jpeg',
                'link' => 'https://nestoilgroup.com/',
                'description' => 'Nestoil is Nigeria\'s largest indigenous Engineering,   
  Procurement, Construction and Commissioning (EPCC) company in the oil and gas sector.',
                    'created_at' => '2026-07-13 16:14:49',
                    'updated_at' => '2026-07-13 16:14:49',
                ),
                23 => 
                array (
                    'id' => 24,
                    'name' => 'Nigeria LNG',
                    'slug' => 'nigeria-lng',
                    'logo' => 'partners/nlg.png',
                    'link' => 'https://www.nigerialng.com/',
                'description' => 'Nigeria LNG Limited (NLNG) is a liquefied natural  
  gas-producing company and a major player in the global energy market.',
                'created_at' => '2026-07-13 16:14:49',
                'updated_at' => '2026-07-13 16:14:49',
            ),
            24 => 
            array (
                'id' => 25,
                'name' => 'NPDC',
                'slug' => 'npdc',
                'logo' => 'partners/npdc.png',
                'link' => NULL,
            'description' => 'The Nigerian Petroleum Development Company (NPDC) is a fully-owned subsidiary of NNPC    
  engaged in oil and gas exploration and production.',
            'created_at' => '2026-07-13 16:14:49',
            'updated_at' => '2026-07-13 16:14:49',
        ),
        25 => 
        array (
            'id' => 26,
            'name' => 'Oilserv',
            'slug' => 'oilserv',
            'logo' => 'partners/oil_serve.png',
            'link' => 'https://oilservltd-ng.com/',
            'description' => 'Oilserv is a leading provider of EPCIC (Engineering,  
  Procurement, Construction, Installation, and Commissioning) services in the pipeline and facilities sector.',
            'created_at' => '2026-07-13 16:14:49',
            'updated_at' => '2026-07-13 16:14:49',
        ),
        26 => 
        array (
            'id' => 27,
            'name' => 'PPAN',
            'slug' => 'ppan',
            'logo' => 'partners/ppan.jpeg',
            'link' => NULL,
        'description' => 'The Pipeline Professionals Association of Nigeria (PPAN) is a professional body         
  dedicated to pipeline operations.',
        'created_at' => '2026-07-13 16:14:49',
        'updated_at' => '2026-07-13 16:14:49',
    ),
    27 => 
    array (
        'id' => 28,
        'name' => 'Shell',
        'slug' => 'shell',
        'logo' => 'partners/shell.png',
        'link' => 'https://www.shell.com/',
        'description' => 'Shell is a global group of energy and petrochemical companies with
  a large footprint in Nigerian oil and gas operations.',
        'created_at' => '2026-07-13 16:14:49',
        'updated_at' => '2026-07-13 16:14:49',
    ),
));
        
        
    }
}