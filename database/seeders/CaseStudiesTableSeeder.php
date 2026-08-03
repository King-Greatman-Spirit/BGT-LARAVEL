<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CaseStudiesTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('case_studies')->delete();
        
        \DB::table('case_studies')->insert(array (
            0 => 
            array (
                'id' => 1,
                'project_id' => 1,
                'service_id' => 1,
                'title' => 'Pipeline Integrity Enhancement in Niger Delta Operations',
                'slug' => 'pipeline-integrity-enhancement-delta',
                'cover_image' => NULL,
                'summary' => 'Comprehensive inline inspection and pigging operation delivered across 120km offshore pipeline infrastructure.',
            'content' => '<p>B.G. Technical Limited successfully completed a critical pipeline integrity and cleaning campaign for major offshore assets. The operation utilized specialized pigging tools engineered in-house to navigate complex bends while collecting precise wall-thickness diagnostics.</p><h3>Key Achievements</h3><ul><li>Identified and remediated 14 high-risk anomalies prior to operational disruption.</li><li>Reduced overall maintenance downtime by 35% using optimized operational sequence.</li><li>Zero lost-time injuries (LTI) maintained across all 45 field operating days.</li></ul><blockquote>This campaign set a new benchmark for safe, efficient pipeline integrity delivery in the region.</blockquote><p>The team coordinated closely with client operations to ensure uninterrupted production while executing the remediation program.</p>',
                'outcome' => '35% Downtime Reduction & Zero LTI',
                'is_published' => 1,
                'created_at' => '2026-08-03 11:05:36',
                'updated_at' => '2026-08-03 11:05:36',
            ),
            1 => 
            array (
                'id' => 2,
                'project_id' => 2,
                'service_id' => 2,
                'title' => 'Offshore Pipeline Rehabilitation Project',
                'slug' => 'offshore-pipeline-rehabilitation-project',
                'cover_image' => 'case-studies/two.jpg',
                'summary' => 'Restored 45km of aged offshore export pipeline, returning a critical trunk line to full design throughput after two decades of service.',
            'content' => '<p>B.G. Technical Limited was engaged to rehabilitate an aged offshore export pipeline that had been operating well below design capacity due to corrosion, coating breakdown and accumulated deposits. The asset is a strategic export artery, and any prolonged shutdown carried significant production consequences for the operator.</p><h3>Project Scope</h3><ul><li>Inspection of 45km of offshore pipeline using advanced inline inspection (ILI) tooling.</li><li>Subsea coating repair and anode replacement at 14 identified locations.</li><li>Hydrostatic testing and reinstatement of the line to certified service.</li></ul><h3>Execution & Methodology</h3><p>Our integrated inspection and construction teams executed the campaign in phases, keeping the line online for as long as possible. Pre-commissioning data was captured with intelligent pigging runs, and repairs were prioritised by severity to avoid unnecessary exposure.</p><h3>Results</h3><p>The pipeline was returned to 100% design throughput, with a projected remaining asset life of over 40 years. The operator avoided a full line replacement estimated at several times the cost of rehabilitation.</p>',
                'outcome' => '120% Throughput Restoration & 40-Year Asset Life Extension',
                'is_published' => 1,
                'created_at' => '2026-08-03 11:01:14',
                'updated_at' => '2026-08-03 11:01:14',
            ),
            2 => 
            array (
                'id' => 3,
                'project_id' => 3,
                'service_id' => 4,
                'title' => 'Industrial Facility Expansion',
                'slug' => 'industrial-facility-expansion',
                'cover_image' => 'case-studies/three.jpg',
                'summary' => 'Expanded an operating industrial facility to double processing capacity while maintaining uninterrupted production during construction.',
                'content' => '<p>A growing operator required its industrial facility to double processing capacity to meet rising demand. The challenge was to expand within a live operating environment without a single day of unplanned downtime.</p><h3>Project Scope</h3><ul><li>Design and construction of two additional processing trains.</li><li>Upgrade of utility systems, including cooling water and compressed air.</li><li>Full facility chemical cleaning and commissioning of the new trains.</li></ul><h3>Execution & Methodology</h3><p>Construction was sequenced around live operations, with tie-ins performed during carefully planned windows. Our chemical cleaning and facility preparation services ensured the new trains were delivered clean, leak-free and ready for hydrocarbon service.</p><h3>Results</h3><p>Processing capacity was doubled with zero unplanned shutdowns during the 14-month programme. The facility now operates well within safety and environmental limits.</p>',
                'outcome' => '100% Capacity Increase Without Production Shutdown',
                'is_published' => 1,
                'created_at' => '2026-08-03 11:01:14',
                'updated_at' => '2026-08-03 11:01:14',
            ),
            3 => 
            array (
                'id' => 4,
                'project_id' => 4,
                'service_id' => 6,
                'title' => 'Gas Processing Plant Upgrade',
                'slug' => 'gas-processing-plant-upgrade',
                'cover_image' => 'case-studies/four.jpg',
                'summary' => 'Upgraded gas processing trains to raise recovery efficiency by 18% and materially reduce flaring across the plant.',
                'content' => '<p>The operator sought to modernise a mature gas processing plant, improving recovery efficiency while aligning with stricter flaring and emission regulations.</p><h3>Project Scope</h3><ul><li>Retrofit of dehydration and compression systems on two processing trains.</li><li>Installation of enhanced metering and control instrumentation.</li><li>Optimisation of separation and liquid recovery stages.</li></ul><h3>Execution & Methodology</h3><p>Our production enhancement specialists performed detailed process simulations before executing the retrofit. Equipment replacement was staged to keep a portion of the plant online at all times.</p><h3>Results</h3><p>Recovery efficiency rose by 18%, and flaring was reduced by 65%. The upgraded plant now meets current emission requirements and provides a strong return on the operator\'s investment.</p>',
                'outcome' => '18% Efficiency Gain & 65% Flare Reduction',
                'is_published' => 1,
                'created_at' => '2026-08-03 11:01:14',
                'updated_at' => '2026-08-03 11:01:14',
            ),
            4 => 
            array (
                'id' => 5,
                'project_id' => 5,
                'service_id' => 2,
                'title' => 'Tank Farm Construction & Commissioning',
                'slug' => 'tank-farm-construction-and-commissioning',
                'cover_image' => 'case-studies/five.jpg',
                'summary' => 'Delivered a new 60,000m³ storage tank farm with automated transfer systems, commissioned safely and ahead of schedule.',
                'content' => '<p>B.G. Technical Limited constructed a complete storage tank farm to expand the operator\'s terminal capacity. The project covered civil works, tank fabrication, piping and full commissioning.</p><h3>Project Scope</h3><ul><li>Construction of four storage tanks with a combined 60,000m³ capacity.</li><li>Installation of automated loading and transfer systems.</li><li>Fire-fighting, bunding and environmental protection infrastructure.</li></ul><h3>Execution & Methodology</h3><p>Tank construction followed strict API and industry standards, with rigorous welding inspection and testing throughout. Commissioning was executed in a coordinated sequence to deliver the facility ready for immediate service.</p><h3>Results</h3><p>The tank farm was delivered ahead of schedule with zero lost-time injuries. The operator gained 60,000m³ of additional storage capacity and improved terminal flexibility.</p>',
                'outcome' => '60,000m³ New Storage & Ahead-of-Schedule Delivery',
                'is_published' => 1,
                'created_at' => '2026-08-03 11:01:14',
                'updated_at' => '2026-08-03 11:01:14',
            ),
            5 => 
            array (
                'id' => 6,
                'project_id' => 6,
                'service_id' => 8,
                'title' => 'Preventive Maintenance for Oil & Gas Equipment',
                'slug' => 'preventive-maintenance-oil-gas-equipment',
                'cover_image' => 'case-studies/six.jpg',
                'summary' => 'Implemented a structured preventive maintenance programme that reduced unplanned downtime by 40% across wellhead and process equipment.',
            'content' => '<p>Unplanned equipment failures were causing costly interruptions across a portfolio of producing facilities. The operator engaged B.G. Technical Limited to establish a disciplined preventive maintenance (PM) programme.</p><h3>Project Scope</h3><ul><li>Asset register and criticality assessment for wellhead and process equipment.</li><li>Scheduled PM routines for valves, wellheads, actuators and safety systems.</li><li>Condition monitoring and replacement of ageing components.</li></ul><h3>Execution & Methodology</h3><p>Our teams deployed regionally based maintenance crews with dedicated tooling and spare parts, aligned to the operator\'s production plans. Every intervention was documented to build a reliable maintenance history.</p><h3>Results</h3><p>Unplanned downtime fell by 40% within the first year, and major equipment achieved measurable life extension. The operator now runs a predictive-led maintenance strategy built on the data captured.</p>',
                'outcome' => '40% Less Unplanned Downtime & Extended Equipment Life',
                'is_published' => 1,
                'created_at' => '2026-08-03 11:01:14',
                'updated_at' => '2026-08-03 11:01:14',
            ),
            6 => 
            array (
                'id' => 7,
                'project_id' => 7,
                'service_id' => 6,
                'title' => 'Flow Station Modernization',
                'slug' => 'flow-station-modernization',
                'cover_image' => 'case-studies/seven.jpg',
                'summary' => 'Modernized an ageing flow station to improve separation efficiency and metering accuracy while extending safe operating life.',
                'content' => '<p>An ageing flow station was underperforming on separation efficiency and lacked modern metering and control systems. B.G. Technical Limited was engaged to modernize the facility without a full shutdown.</p><h3>Project Scope</h3><ul><li>Upgrade of separator vessels and process instrumentation.</li><li>Installation of modern fiscal metering and SCADA integration.</li><li>Replacement of corroded piping and structural steelwork.</li></ul><h3>Execution & Methodology</h3><p>Works were executed in carefully planned phases to keep production flowing. New instrumentation was commissioned against stringent accuracy standards before final handover.</p><h3>Results</h3><p>Separation efficiency improved by 15% and the station was granted an additional 20 years of safe operating life with full regulatory compliance.</p>',
                'outcome' => '+15% Separation Efficiency & 20-Year Life Extension',
                'is_published' => 1,
                'created_at' => '2026-08-03 11:06:41',
                'updated_at' => '2026-08-03 11:06:41',
            ),
            7 => 
            array (
                'id' => 8,
                'project_id' => 8,
                'service_id' => 7,
                'title' => 'Wireline Well Services Campaign',
                'slug' => 'wireline-well-services-campaign',
                'cover_image' => 'case-studies/one.jpg',
                'summary' => 'Delivered a multi-well wireline intervention campaign covering slickline and e-line services with zero safety incidents.',
                'content' => '<p>An operator required a complete wireline intervention campaign across a mature producing field. B.G. Technical Limited mobilised dedicated slickline and e-line crews to deliver the programme.</p><h3>Project Scope</h3><ul><li>Slickline services including gauge runs, shifting sleeves and tubing checks.</li><li>E-line operations for perforation, production logging and plug setting.</li><li>24/7 coverage with wellsite supervision and reporting.</li></ul><h3>Execution & Methodology</h3><p>Rigorous job planning and HSE briefings preceded every intervention. Operations were sequenced with the operator\'s production team to minimise deferred production.</p><h3>Results</h3><p>Over 40 wells were serviced with zero lost-time injuries, restoring production on every intervened well and confirming the value of a structured campaign approach.</p>',
                'outcome' => '40 Wells Serviced & Zero LTI',
                'is_published' => 1,
                'created_at' => '2026-08-03 11:06:41',
                'updated_at' => '2026-08-03 11:06:41',
            ),
            8 => 
            array (
                'id' => 9,
                'project_id' => 9,
                'service_id' => 5,
                'title' => 'Pig Manufacturing & Supply Program',
                'slug' => 'pig-manufacturing-and-supply-program',
                'cover_image' => 'case-studies/two.jpg',
                'summary' => 'Engineered and supplied custom pipeline pigs for cleaning and inspection operations across a national pipeline network.',
                'content' => '<p>B.G. Technical Limited was engaged to manufacture and supply a range of pipeline pigs for cleaning, gauging and batching operations across a national pipeline network.</p><h3>Project Scope</h3><ul><li>Design and manufacture of bi-directional, foam and steel-bodied pigs.</li><li>Material selection matched to pipeline fluids and operating pressures.</li><li>Quality assurance, documentation and on-time delivery.</li></ul><h3>Execution & Methodology</h3><p>Each pig was engineered against pipeline dimensions and flow conditions, then manufactured in-house under a controlled quality programme with full material traceability.</p><h3>Results</h3><p>More than 250 pigs were delivered on schedule, 100% to specification, supporting improved pipeline throughput and reduced maintenance downtime across the network.</p>',
                'outcome' => '250+ Pigs Delivered & 100% On-Spec',
                'is_published' => 1,
                'created_at' => '2026-08-03 11:06:41',
                'updated_at' => '2026-08-03 11:06:41',
            ),
            9 => 
            array (
                'id' => 10,
                'project_id' => 10,
                'service_id' => 4,
                'title' => 'Chemical Cleaning & Facility Turnaround',
                'slug' => 'chemical-cleaning-facility-turnaround',
                'cover_image' => 'case-studies/three.jpg',
                'summary' => 'Executed a complete facility turnaround with chemical cleaning and de-scaling, delivered safely within the planned shutdown window.',
                'content' => '<p>A planned facility turnaround required extensive chemical cleaning, de-scaling and re-commissioning of process equipment. The operator needed certainty on schedule and safety.</p><h3>Project Scope</h3><ul><li>Chemical cleaning of vessels, heat exchangers and pipelines.</li><li>De-scaling and degassing of process equipment prior to inspection.</li><li>Re-commissioning and hydrostatic testing on completion.</li></ul><h3>Execution & Methodology</h3><p>Cleaning chemistries were selected and tested for compatibility with equipment materials. Waste handling and disposal followed strict environmental procedures.</p><h3>Results</h3><p>The turnaround was completed three days ahead of schedule with zero lost-time injuries, allowing the operator to restart production early and recover planned output.</p>',
                'outcome' => 'Completed 3 Days Early, Zero LTI',
                'is_published' => 1,
                'created_at' => '2026-08-03 11:06:41',
                'updated_at' => '2026-08-03 11:06:41',
            ),
        ));
        
        
    }
}