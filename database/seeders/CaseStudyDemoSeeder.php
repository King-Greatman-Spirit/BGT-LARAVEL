<?php

namespace Database\Seeders;

use App\Models\Cms\CaseStudy;
use App\Models\Project\Project;
use App\Models\Service\Service;
use Illuminate\Database\Seeder;

/**
 * Demo placeholder Case Studies.
 *
 * These entries are demonstration data only and can be safely replaced by real
 * Case Studies. To replace one, either edit the corresponding entry below or
 * the record directly in the database. No code changes are required.
 */
class CaseStudyDemoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $serviceByName = Service::pluck('id', 'name');

        $city = \App\Models\Geography\City::where('name', 'Port Harcourt')->first();
        if (! $city) {
            $country = \App\Models\Geography\Country::firstOrCreate(
                ['name' => 'Nigeria'],
                ['name' => 'Nigeria', 'iso_code' => 'NG']
            );
            $state = \App\Models\Geography\State::firstOrCreate(
                ['name' => 'Rivers'],
                ['country_id' => $country->id, 'name' => 'Rivers']
            );
            $city = \App\Models\Geography\City::firstOrCreate(
                ['name' => 'Port Harcourt'],
                ['state_id' => $state->id, 'name' => 'Port Harcourt']
            );
        }
        $cityId = $city->id;

        $projects = [
            [
                'slug' => 'offshore-pipeline-rehabilitation-project',
                'title' => 'Offshore Pipeline Rehabilitation Project',
                'client' => 'Nestoil',
                'location' => 'Escravos, Delta State, Nigeria',
                'completion_date' => '2025-09-30',
                'description' => 'Rehabilitation of aged offshore export pipelines to restore full operational integrity and extend asset life.',
            ],
            [
                'slug' => 'industrial-facility-expansion',
                'title' => 'Industrial Facility Expansion',
                'client' => 'Oando',
                'location' => 'Ikeja, Lagos State, Nigeria',
                'completion_date' => '2025-06-18',
                'description' => 'Expansion of an industrial processing facility to double throughput capacity while meeting modern HSE standards.',
            ],
            [
                'slug' => 'gas-processing-plant-upgrade',
                'title' => 'Gas Processing Plant Upgrade',
                'client' => 'Nigeria LNG',
                'location' => 'Bonny, Rivers State, Nigeria',
                'completion_date' => '2025-12-05',
                'description' => 'Upgrade of gas processing trains to improve recovery efficiency and reduce flaring across the facility.',
            ],
            [
                'slug' => 'tank-farm-construction-and-commissioning',
                'title' => 'Tank Farm Construction & Commissioning',
                'client' => 'Chevron',
                'location' => 'Apapa, Lagos State, Nigeria',
                'completion_date' => '2025-08-22',
                'description' => 'Construction and commissioning of a new storage tank farm with fully automated transfer and safety systems.',
            ],
            [
                'slug' => 'preventive-maintenance-oil-gas-equipment',
                'title' => 'Preventive Maintenance for Oil & Gas Equipment',
                'client' => 'Agip',
                'location' => 'Egbema, Imo State, Nigeria',
                'completion_date' => '2025-10-10',
                'description' => 'Scheduled preventive maintenance programme for wellhead and process equipment across multiple facilities.',
            ],
            [
                'slug' => 'flow-station-modernization',
                'title' => 'Flow Station Modernization',
                'client' => 'NPDC',
                'location' => 'Ughelli, Delta State, Nigeria',
                'completion_date' => '2025-07-28',
                'description' => 'Modernization of an ageing flow station to improve separation efficiency, metering accuracy and operational safety.',
            ],
            [
                'slug' => 'wireline-well-services-campaign',
                'title' => 'Wireline Well Services Campaign',
                'client' => 'Baker Hughes',
                'location' => 'Port Harcourt, Rivers State, Nigeria',
                'completion_date' => '2025-11-02',
                'description' => 'Multi-well wireline intervention campaign delivering slickline and e-line services across a producing field.',
            ],
            [
                'slug' => 'pig-manufacturing-and-supply-program',
                'title' => 'Pig Manufacturing & Supply Program',
                'client' => 'NNPC',
                'location' => 'Port Harcourt, Rivers State, Nigeria',
                'completion_date' => '2025-04-19',
                'description' => 'Engineering, manufacture and supply of custom pipeline pigs for cleaning and inspection across a national pipeline network.',
            ],
            [
                'slug' => 'chemical-cleaning-facility-turnaround',
                'title' => 'Chemical Cleaning & Facility Turnaround',
                'client' => 'TotalEnergies',
                'location' => 'Port Harcourt, Rivers State, Nigeria',
                'completion_date' => '2025-05-30',
                'description' => 'Full facility turnaround including chemical cleaning, de-scaling and re-commissioning of process equipment.',
            ],
        ];

        $projectIds = [];
        foreach ($projects as $project) {
            $existing = Project::where('slug', $project['slug'])->first();

            if (! $existing) {
                $existing = Project::create([
                    'client_id' => $this->clientIdByName($project['client']),
                    'city_id' => $cityId,
                    'title' => $project['title'],
                    'slug' => $project['slug'],
                    'description' => $project['description'],
                    'location' => $project['location'],
                    'completion_date' => $project['completion_date'],
                ]);
            }

            $projectIds[$project['slug']] = $existing->id;
        }

        $caseStudies = [
            [
                'slug' => 'offshore-pipeline-rehabilitation-project',
                'title' => 'Offshore Pipeline Rehabilitation Project',
                'service' => 'Pipeline Construction',
                'cover_image' => 'case-studies/two.jpg',
                'summary' => 'Restored 45km of aged offshore export pipeline, returning a critical trunk line to full design throughput after two decades of service.',
                'outcome' => '120% Throughput Restoration & 40-Year Asset Life Extension',
                'content' => '<p>B.G. Technical Limited was engaged to rehabilitate an aged offshore export pipeline that had been operating well below design capacity due to corrosion, coating breakdown and accumulated deposits. The asset is a strategic export artery, and any prolonged shutdown carried significant production consequences for the operator.</p><h3>Project Scope</h3><ul><li>Inspection of 45km of offshore pipeline using advanced inline inspection (ILI) tooling.</li><li>Subsea coating repair and anode replacement at 14 identified locations.</li><li>Hydrostatic testing and reinstatement of the line to certified service.</li></ul><h3>Execution & Methodology</h3><p>Our integrated inspection and construction teams executed the campaign in phases, keeping the line online for as long as possible. Pre-commissioning data was captured with intelligent pigging runs, and repairs were prioritised by severity to avoid unnecessary exposure.</p><h3>Results</h3><p>The pipeline was returned to 100% design throughput, with a projected remaining asset life of over 40 years. The operator avoided a full line replacement estimated at several times the cost of rehabilitation.</p>',
            ],
            [
                'slug' => 'industrial-facility-expansion',
                'title' => 'Industrial Facility Expansion',
                'service' => 'Upstream Chemical & Facility Cleaning',
                'cover_image' => 'case-studies/three.jpg',
                'summary' => 'Expanded an operating industrial facility to double processing capacity while maintaining uninterrupted production during construction.',
                'outcome' => '100% Capacity Increase Without Production Shutdown',
                'content' => '<p>A growing operator required its industrial facility to double processing capacity to meet rising demand. The challenge was to expand within a live operating environment without a single day of unplanned downtime.</p><h3>Project Scope</h3><ul><li>Design and construction of two additional processing trains.</li><li>Upgrade of utility systems, including cooling water and compressed air.</li><li>Full facility chemical cleaning and commissioning of the new trains.</li></ul><h3>Execution & Methodology</h3><p>Construction was sequenced around live operations, with tie-ins performed during carefully planned windows. Our chemical cleaning and facility preparation services ensured the new trains were delivered clean, leak-free and ready for hydrocarbon service.</p><h3>Results</h3><p>Processing capacity was doubled with zero unplanned shutdowns during the 14-month programme. The facility now operates well within safety and environmental limits.</p>',
            ],
            [
                'slug' => 'gas-processing-plant-upgrade',
                'title' => 'Gas Processing Plant Upgrade',
                'service' => 'Production Enhancement',
                'cover_image' => 'case-studies/four.jpg',
                'summary' => 'Upgraded gas processing trains to raise recovery efficiency by 18% and materially reduce flaring across the plant.',
                'outcome' => '18% Efficiency Gain & 65% Flare Reduction',
                'content' => '<p>The operator sought to modernise a mature gas processing plant, improving recovery efficiency while aligning with stricter flaring and emission regulations.</p><h3>Project Scope</h3><ul><li>Retrofit of dehydration and compression systems on two processing trains.</li><li>Installation of enhanced metering and control instrumentation.</li><li>Optimisation of separation and liquid recovery stages.</li></ul><h3>Execution & Methodology</h3><p>Our production enhancement specialists performed detailed process simulations before executing the retrofit. Equipment replacement was staged to keep a portion of the plant online at all times.</p><h3>Results</h3><p>Recovery efficiency rose by 18%, and flaring was reduced by 65%. The upgraded plant now meets current emission requirements and provides a strong return on the operator\'s investment.</p>',
            ],
            [
                'slug' => 'tank-farm-construction-and-commissioning',
                'title' => 'Tank Farm Construction & Commissioning',
                'service' => 'Pipeline Construction',
                'cover_image' => 'case-studies/five.jpg',
                'summary' => 'Delivered a new 60,000m³ storage tank farm with automated transfer systems, commissioned safely and ahead of schedule.',
                'outcome' => '60,000m³ New Storage & Ahead-of-Schedule Delivery',
                'content' => '<p>B.G. Technical Limited constructed a complete storage tank farm to expand the operator\'s terminal capacity. The project covered civil works, tank fabrication, piping and full commissioning.</p><h3>Project Scope</h3><ul><li>Construction of four storage tanks with a combined 60,000m³ capacity.</li><li>Installation of automated loading and transfer systems.</li><li>Fire-fighting, bunding and environmental protection infrastructure.</li></ul><h3>Execution & Methodology</h3><p>Tank construction followed strict API and industry standards, with rigorous welding inspection and testing throughout. Commissioning was executed in a coordinated sequence to deliver the facility ready for immediate service.</p><h3>Results</h3><p>The tank farm was delivered ahead of schedule with zero lost-time injuries. The operator gained 60,000m³ of additional storage capacity and improved terminal flexibility.</p>',
            ],
            [
                'slug' => 'preventive-maintenance-oil-gas-equipment',
                'title' => 'Preventive Maintenance for Oil & Gas Equipment',
                'service' => 'Wellhead & Facility Protection',
                'cover_image' => 'case-studies/six.jpg',
                'summary' => 'Implemented a structured preventive maintenance programme that reduced unplanned downtime by 40% across wellhead and process equipment.',
                'outcome' => '40% Less Unplanned Downtime & Extended Equipment Life',
                'content' => '<p>Unplanned equipment failures were causing costly interruptions across a portfolio of producing facilities. The operator engaged B.G. Technical Limited to establish a disciplined preventive maintenance (PM) programme.</p><h3>Project Scope</h3><ul><li>Asset register and criticality assessment for wellhead and process equipment.</li><li>Scheduled PM routines for valves, wellheads, actuators and safety systems.</li><li>Condition monitoring and replacement of ageing components.</li></ul><h3>Execution & Methodology</h3><p>Our teams deployed regionally based maintenance crews with dedicated tooling and spare parts, aligned to the operator\'s production plans. Every intervention was documented to build a reliable maintenance history.</p><h3>Results</h3><p>Unplanned downtime fell by 40% within the first year, and major equipment achieved measurable life extension. The operator now runs a predictive-led maintenance strategy built on the data captured.</p>',
            ],
            [
                'slug' => 'flow-station-modernization',
                'title' => 'Flow Station Modernization',
                'service' => 'Production Enhancement',
                'cover_image' => 'case-studies/seven.jpg',
                'summary' => 'Modernized an ageing flow station to improve separation efficiency and metering accuracy while extending safe operating life.',
                'outcome' => '+15% Separation Efficiency & 20-Year Life Extension',
                'content' => '<p>An ageing flow station was underperforming on separation efficiency and lacked modern metering and control systems. B.G. Technical Limited was engaged to modernize the facility without a full shutdown.</p><h3>Project Scope</h3><ul><li>Upgrade of separator vessels and process instrumentation.</li><li>Installation of modern fiscal metering and SCADA integration.</li><li>Replacement of corroded piping and structural steelwork.</li></ul><h3>Execution & Methodology</h3><p>Works were executed in carefully planned phases to keep production flowing. New instrumentation was commissioned against stringent accuracy standards before final handover.</p><h3>Results</h3><p>Separation efficiency improved by 15% and the station was granted an additional 20 years of safe operating life with full regulatory compliance.</p>',
            ],
            [
                'slug' => 'wireline-well-services-campaign',
                'title' => 'Wireline Well Services Campaign',
                'service' => 'Wireline Services',
                'cover_image' => 'case-studies/one.jpg',
                'summary' => 'Delivered a multi-well wireline intervention campaign covering slickline and e-line services with zero safety incidents.',
                'outcome' => '40 Wells Serviced & Zero LTI',
                'content' => '<p>An operator required a complete wireline intervention campaign across a mature producing field. B.G. Technical Limited mobilised dedicated slickline and e-line crews to deliver the programme.</p><h3>Project Scope</h3><ul><li>Slickline services including gauge runs, shifting sleeves and tubing checks.</li><li>E-line operations for perforation, production logging and plug setting.</li><li>24/7 coverage with wellsite supervision and reporting.</li></ul><h3>Execution & Methodology</h3><p>Rigorous job planning and HSE briefings preceded every intervention. Operations were sequenced with the operator\'s production team to minimise deferred production.</p><h3>Results</h3><p>Over 40 wells were serviced with zero lost-time injuries, restoring production on every intervened well and confirming the value of a structured campaign approach.</p>',
            ],
            [
                'slug' => 'pig-manufacturing-and-supply-program',
                'title' => 'Pig Manufacturing & Supply Program',
                'service' => 'Pigs Manufacture',
                'cover_image' => 'case-studies/two.jpg',
                'summary' => 'Engineered and supplied custom pipeline pigs for cleaning and inspection operations across a national pipeline network.',
                'outcome' => '250+ Pigs Delivered & 100% On-Spec',
                'content' => '<p>B.G. Technical Limited was engaged to manufacture and supply a range of pipeline pigs for cleaning, gauging and batching operations across a national pipeline network.</p><h3>Project Scope</h3><ul><li>Design and manufacture of bi-directional, foam and steel-bodied pigs.</li><li>Material selection matched to pipeline fluids and operating pressures.</li><li>Quality assurance, documentation and on-time delivery.</li></ul><h3>Execution & Methodology</h3><p>Each pig was engineered against pipeline dimensions and flow conditions, then manufactured in-house under a controlled quality programme with full material traceability.</p><h3>Results</h3><p>More than 250 pigs were delivered on schedule, 100% to specification, supporting improved pipeline throughput and reduced maintenance downtime across the network.</p>',
            ],
            [
                'slug' => 'chemical-cleaning-facility-turnaround',
                'title' => 'Chemical Cleaning & Facility Turnaround',
                'service' => 'Upstream Chemical & Facility Cleaning',
                'cover_image' => 'case-studies/three.jpg',
                'summary' => 'Executed a complete facility turnaround with chemical cleaning and de-scaling, delivered safely within the planned shutdown window.',
                'outcome' => 'Completed 3 Days Early, Zero LTI',
                'content' => '<p>A planned facility turnaround required extensive chemical cleaning, de-scaling and re-commissioning of process equipment. The operator needed certainty on schedule and safety.</p><h3>Project Scope</h3><ul><li>Chemical cleaning of vessels, heat exchangers and pipelines.</li><li>De-scaling and degassing of process equipment prior to inspection.</li><li>Re-commissioning and hydrostatic testing on completion.</li></ul><h3>Execution & Methodology</h3><p>Cleaning chemistries were selected and tested for compatibility with equipment materials. Waste handling and disposal followed strict environmental procedures.</p><h3>Results</h3><p>The turnaround was completed three days ahead of schedule with zero lost-time injuries, allowing the operator to restart production early and recover planned output.</p>',
            ],
        ];

        foreach ($caseStudies as $caseStudy) {
            CaseStudy::updateOrCreate(
                ['slug' => $caseStudy['slug']],
                [
                    'project_id' => $projectIds[$caseStudy['slug']],
                    'service_id' => $serviceByName[$caseStudy['service']] ?? null,
                    'title' => $caseStudy['title'],
                    'cover_image' => $caseStudy['cover_image'],
                    'summary' => $caseStudy['summary'],
                    'content' => $caseStudy['content'],
                    'outcome' => $caseStudy['outcome'],
                    'is_published' => true,
                ]
            );
        }
    }

    private function clientIdByName(string $name): int
    {
        $client = \App\Models\Project\Client::where('name', $name)->first();

        return $client?->id ?? \App\Models\Project\Client::first()?->id ?? 1;
    }
}
