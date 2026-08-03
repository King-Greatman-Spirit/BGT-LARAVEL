<?php

namespace Database\Seeders;

use App\Models\Cms\CaseStudy;
use App\Models\Project\Project;
use App\Models\Service\Service;
use Illuminate\Database\Seeder;

class CaseStudySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $project = Project::first();
        $service = Service::first();

        if (! $project) {
            return;
        }

        CaseStudy::updateOrCreate(
            ['slug' => 'pipeline-integrity-enhancement-delta'],
            [
                'project_id' => $project->id,
                'service_id' => $service?->id,
                'title' => 'Pipeline Integrity Enhancement in Niger Delta Operations',
                'cover_image' => null,
                'summary' => 'Comprehensive inline inspection and pigging operation delivered across 120km offshore pipeline infrastructure.',
                'content' => '<p>B.G. Technical Limited successfully completed a critical pipeline integrity and cleaning campaign for major offshore assets. The operation utilized specialized pigging tools engineered in-house to navigate complex bends while collecting precise wall-thickness diagnostics.</p><h3>Key Achievements</h3><ul><li>Identified and remediated 14 high-risk anomalies prior to operational disruption.</li><li>Reduced overall maintenance downtime by 35% using optimized operational sequence.</li><li>Zero lost-time injuries (LTI) maintained across all 45 field operating days.</li></ul>',
                'outcome' => '35% Downtime Reduction & Zero LTI',
                'is_published' => true,
            ]
        );
    }
}
