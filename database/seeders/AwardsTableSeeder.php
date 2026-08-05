<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class AwardsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('awards')->delete();
        
        \DB::table('awards')->insert(array (
            0 => 
            array (
                'id' => 1,
                'name' => '2014 HSE Recognition Award',
                'description' => 'Presented in recognition of B.G. Technical\'s outstanding dedication to safety, health, and environmental preservation in oilfield operations during 2014. This award marks our compliance with industry safety standards and our commitment to maintaining a zero-incident work environment.',
                'image' => 'awards/2014_HSE_Recognition_Award.jpg',
                'created_at' => '2026-07-13 15:56:03',
                'updated_at' => '2026-07-13 15:56:03',
            ),
            1 => 
            array (
                'id' => 2,
                'name' => '2018-2019 Safety Leadership Recognition Award',
                'description' => 'Honoring exceptional leadership in implementing safety protocols and promoting a proactive safety culture across all offshore and onshore project sites. This award highlights our success in guiding team members and subcontractors to adopt exemplary safety behaviors over the 2018-2019 period.',
                'image' => 'awards/2018-2019_Safety_Leadership_Recognition_Award.jpg',
                'created_at' => '2026-07-13 15:56:03',
                'updated_at' => '2026-07-13 15:56:03',
            ),
            2 => 
            array (
                'id' => 3,
                'name' => '2025 Awards for Leadership and Health Implementation',
                'description' => 'Recognizing excellence in corporate health management and leadership in implementing wellness programs across major operational divisions in 2025. The accolade celebrates our holistic approach to employee health, ranging from field-level occupational health standards to mental wellness initiatives.',
                'image' => 'awards/2025_Awards_for_Leadership_etc__Health_Implementation.jpeg',
                'created_at' => '2026-07-13 15:56:03',
                'updated_at' => '2026-07-13 15:56:03',
            ),
            3 => 
            array (
                'id' => 4,
                'name' => 'HSE ALIVE Pipeline System Award',
                'description' => 'Awarded for the successful and safe implementation of the HSE ALIVE Pipeline System, demonstrating our technical capability and process safety controls. This honor highlights our ability to deliver complex pipeline projects while maintaining active real-time safety monitoring and risk mitigation systems.',
                'image' => 'awards/HSE_ALIVE_-_PIPELINE_SYSTEM.jpg',
                'created_at' => '2026-07-13 15:56:03',
                'updated_at' => '2026-07-13 15:56:03',
            ),
            4 => 
            array (
                'id' => 5,
                'name' => 'July 2019 Safety Performance Award',
                'description' => 'Acknowledging the exceptional safety record and operational performance achieved by our project teams during high-intensity field operations in July 2019. It showcases our adherence to rigorous tool-box meetings, risk assessments, and zero-compromise attitude toward field hazards.',
                'image' => 'awards/July_2019_Safety_Performance_Award.jpg',
                'created_at' => '2026-07-13 15:56:03',
                'updated_at' => '2026-07-13 15:56:03',
            ),
            5 => 
            array (
                'id' => 6,
                'name' => 'June 2014 HSE Milestone Achievement',
                'description' => 'Celebrating a significant milestone of injury-free and incident-free working hours achieved by B.G. Technical field operations in June 2014. This milestone underscores our collective discipline and the efficacy of our preventative safety management systems.',
                'image' => 'awards/June_2014_HSE_MILESTONE_ACHIEVEMENT.jpg',
                'created_at' => '2026-07-13 15:56:03',
                'updated_at' => '2026-07-13 15:56:03',
            ),
            6 => 
            array (
                'id' => 7,
            'name' => 'June 2023 Award for Wellness Care (Leadership Category)',
                'description' => 'Presented to B.G. Technical for pioneering efforts and outstanding leadership in wellness care. This category highlights our executive management\'s drive to integrate advanced physical and mental wellness care into standard operational routines, improving overall quality of life for our workforce.',
                'image' => 'awards/June_2023_Award_for_Wellness_Care__Leadership_Category.jpg',
                'created_at' => '2026-07-13 15:56:03',
                'updated_at' => '2026-07-13 15:56:03',
            ),
            7 => 
            array (
                'id' => 8,
                'name' => 'Nov 2022 Business Delivery Award',
                'description' => 'Recognizing our outstanding efficiency, commercial transparency, and reliable execution of business commitments in November 2022. This award marks our ability to sustain high-performance supply chain and project operations under challenging market environments.',
                'image' => 'awards/Nov_2022_Business_Delivery_Award.jpg',
                'created_at' => '2026-07-13 15:56:03',
                'updated_at' => '2026-07-13 15:56:03',
            ),
            8 => 
            array (
                'id' => 9,
                'name' => 'Nov 2022 Business Delivery Award Nominee Certificate',
                'description' => 'Official nomination certificate recognizing B.G. Technical\'s top-tier standing and potential for the Business Delivery Award in November 2022. This nomination reflects our continuous focus on operational value and customer satisfaction throughout the downstream and upstream sectors.',
                'image' => 'awards/Nov_2022_Business_Delivery_Award_Nominee_Certificate.jpg',
                'created_at' => '2026-07-13 15:56:03',
                'updated_at' => '2026-07-13 15:56:03',
            ),
            9 => 
            array (
                'id' => 10,
                'name' => 'Nov 2022 Enterprise First Award Nominee Certificate',
                'description' => 'Nomination certificate recognizing B.G. Technical\'s alignment with "Enterprise First" principles, prioritizing business scalability, corporate synergy, and industrial collaboration. It acknowledges our role as a major catalyst for indigenous capacity development in Nigeria.',
                'image' => 'awards/Nov_2022_Enterprise_First_Award_Nominee_Certificate.jpg',
                'created_at' => '2026-07-13 15:56:03',
                'updated_at' => '2026-07-13 15:56:03',
            ),
            10 => 
            array (
                'id' => 11,
                'name' => 'Nov 2022 HSE Company of the Year',
                'description' => 'Highly prestigious industry award naming B.G. Technical as the overall HSE Company of the Year in November 2022. The honor acknowledges our top-ranking performance, zero recordable incidents, and pioneering safety technologies implemented across all major drilling and pipeline operations.',
                'image' => 'awards/Nov_2022_HSE_COMPANY_OF_THE_YEAR.jpg',
                'created_at' => '2026-07-13 15:56:03',
                'updated_at' => '2026-07-13 15:56:03',
            ),
            11 => 
            array (
                'id' => 12,
                'name' => 'Nov 2022 HSE Compliance Award',
                'description' => 'Awarded for strict adherence to regulatory standards, environmental policies, and safety directives in November 2022. The award certifies B.G. Technical\'s compliance status under audit evaluations, confirming our dedication to corporate responsibility.',
                'image' => 'awards/Nov_2022_HSE_COMPLIANCE_AWARD.jpg',
                'created_at' => '2026-07-13 15:56:03',
                'updated_at' => '2026-07-13 15:56:03',
            ),
            12 => 
            array (
                'id' => 13,
                'name' => 'Nov 2022 HSE Company of the Year Award',
                'description' => 'A secondary recognition celebrating B.G. Technical as a champion of HSE practices. This award acknowledges our long-standing efforts in raising the bar for safety training, hazard identification, and eco-friendly oilfield operations within the local energy sector.',
                'image' => 'awards/Nov_2022_HSE_Company_of_the_Year_Award.jpg',
                'created_at' => '2026-07-13 15:56:03',
                'updated_at' => '2026-07-13 15:56:03',
            ),
            13 => 
            array (
                'id' => 14,
                'name' => 'Nov 2022 HSE Compliance Award Nominee Certificate',
                'description' => 'Nominee certificate for the November 2022 HSE Compliance Award, certifying that B.G. Technical was evaluated among top-tier oilfield service providers for compliance with local and international safety regulations. It highlights our strict quality assurance and management processes.',
                'image' => 'awards/Nov_2022_HSE_Compliance_Award_Nominee_Certificate.jpg',
                'created_at' => '2026-07-13 15:56:03',
                'updated_at' => '2026-07-13 15:56:03',
            ),
            14 => 
            array (
                'id' => 15,
                'name' => 'Nov 2022 Safety Leadership Award Nominee Certificate',
                'description' => 'Nominee certificate documenting our organization\'s outstanding safety management systems and proactive hazard controls during November 2022. It acknowledges our supervisors and managers who champion the safety-first philosophy on every single work shift.',
                'image' => 'awards/Nov_2022_Safety_Leadership_Award_Nominee_Certificate.jpg',
                'created_at' => '2026-07-13 15:56:03',
                'updated_at' => '2026-07-13 15:56:03',
            ),
            15 => 
            array (
                'id' => 16,
                'name' => 'Nov 2025 CEO Goal Zero Leadership Award',
                'description' => 'Awarded directly by the Chief Executive to recognize our company\'s leadership in driving the "Goal Zero" initiative—aiming for zero injuries, zero fatalities, and zero environmental spills. This achievement represents a milestone of total focus on pre-task safety planning and collaborative site safety audits.',
                'image' => 'awards/Nov_2025_CEO_GOAL_ZERO_LEADERSHIP_AWARD.jpeg',
                'created_at' => '2026-07-13 15:56:03',
                'updated_at' => '2026-07-13 15:56:03',
            ),
            16 => 
            array (
                'id' => 17,
                'name' => '2026 Renaissance Recognision award of Speaking Up, Competence, Ethics & Compliance',
                'description' => 'Presented by Renaissance Energy in 2026 to celebrate B.G. Technical\'s commitment to ethical transparency, speaking up against unsafe practices, competence execution, and compliance. This award honors our open corporate culture and our absolute compliance with ethics and code of conduct expectations.',
                'image' => 'awards/grtyeoZ4HQNf5sUfM1xFbehHa6vaFccsfhzEthrg.jpg',
                'created_at' => '2026-08-04 08:42:59',
                'updated_at' => '2026-08-04 08:45:25',
            ),
        ));
        
        
    }
}