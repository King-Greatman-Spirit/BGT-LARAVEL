<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class FaqQuestionsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('faq_questions')->delete();
        
        \DB::table('faq_questions')->insert(array (
            0 => 
            array (
                'id' => 1,
                'category_id' => 1,
                'question' => 'Who is B.G. Technical Limited (BGT)?',
                'answer' => 'B.G. Technical Limited (BGT) is a leading oil services company established in 1988, providing comprehensive pipeline, well, and facility services to exploration and production companies across Nigeria and beyond.',
                'order' => 1,
                'created_at' => '2026-06-10 14:30:23',
                'updated_at' => '2026-06-10 14:30:23',
            ),
            1 => 
            array (
                'id' => 2,
                'category_id' => 1,
                'question' => 'Which industries does BGT serve?',
                'answer' => 'We serve the oil and gas industry, working with major exploration and production companies as well as independent operators across the upstream and midstream sectors.',
                'order' => 2,
                'created_at' => '2026-06-10 14:30:23',
                'updated_at' => '2026-06-10 14:30:23',
            ),
            2 => 
            array (
                'id' => 3,
                'category_id' => 1,
                'question' => 'What regions does BGT operate in?',
                'answer' => 'Our operations are based in Nigeria, and we deliver projects across the Niger Delta and other producing basins. We also work with international clients on regional assignments.',
                'order' => 3,
                'created_at' => '2026-06-10 14:30:23',
                'updated_at' => '2026-06-10 14:30:23',
            ),
            3 => 
            array (
                'id' => 4,
                'category_id' => 1,
                'question' => 'How can I request a service or a quotation?',
                'answer' => 'You can reach us through the contact form on our website, call our office, or email info@bg-technical.com. Our team will respond with the right technical contact for your requirement.',
                'order' => 4,
                'created_at' => '2026-06-10 14:30:23',
                'updated_at' => '2026-06-10 14:30:23',
            ),
            4 => 
            array (
                'id' => 5,
                'category_id' => 1,
                'question' => 'Is BGT committed to health, safety and the environment?',
                'answer' => 'Yes. BGT operates in line with international quality, health, safety, and environment (QHSE) standards and is committed to safety-first delivery across every project.',
                'order' => 5,
                'created_at' => '2026-06-10 14:30:23',
                'updated_at' => '2026-06-10 14:30:23',
            ),
            5 => 
            array (
                'id' => 6,
                'category_id' => 1,
                'question' => 'How do I keep up with BGT news and achievements?',
                'answer' => 'Visit our Media and Gallery page to see our latest awards, recognitions, and site activities, or follow our blog for industry insights.',
                'order' => 6,
                'created_at' => '2026-06-10 14:30:23',
                'updated_at' => '2026-06-10 14:30:23',
            ),
            6 => 
            array (
                'id' => 7,
                'category_id' => 2,
                'question' => 'What is pipeline pre-commissioning and why is it important?',
                'answer' => 'Pre-commissioning covers cleaning, gauging, flooding, and hydrostatic testing that prepare a new or modified pipeline for safe operation. It verifies integrity before hydrocarbons are introduced.',
                'order' => 1,
                'created_at' => '2026-06-10 14:30:23',
                'updated_at' => '2026-06-10 14:30:23',
            ),
            7 => 
            array (
                'id' => 8,
                'category_id' => 2,
                'question' => 'How does inline inspection protect my pipeline?',
                'answer' => 'Inline inspection uses geometry, MFL, and UT tools to detect deformations, metal loss, and other anomalies so you can plan repairs before they become failures, extending the life of your asset.',
                'order' => 2,
                'created_at' => '2026-06-10 14:30:23',
                'updated_at' => '2026-06-10 14:30:23',
            ),
            8 => 
            array (
                'id' => 9,
                'category_id' => 2,
                'question' => 'Do you manufacture pipeline pigs?',
                'answer' => 'Yes. Our Pigs Manufacture range includes foam, cup, and specialized pigs, built to your pipeline size and application, supporting cleaning and inspection operations.',
                'order' => 3,
                'created_at' => '2026-06-10 14:30:23',
                'updated_at' => '2026-06-10 14:30:23',
            ),
            9 => 
            array (
                'id' => 10,
                'category_id' => 2,
                'question' => 'What do your wireline services include?',
                'answer' => 'Our wireline services include open and cased-hole logging, perforation, and pipe recovery operations, delivered with trained crews and modern equipment.',
                'order' => 4,
                'created_at' => '2026-06-10 14:30:23',
                'updated_at' => '2026-06-10 14:30:23',
            ),
            10 => 
            array (
                'id' => 11,
                'category_id' => 2,
                'question' => 'Can BGT handle tank and facility cleaning?',
                'answer' => 'Yes. Through our Upstream Chemical and Facility Cleaning service, we provide treating chemicals and specialized tank cleaning for production facilities.',
                'order' => 5,
                'created_at' => '2026-06-10 14:30:23',
                'updated_at' => '2026-06-10 14:30:23',
            ),
            11 => 
            array (
                'id' => 12,
                'category_id' => 2,
                'question' => 'What is wellhead and facility protection?',
                'answer' => 'Wellhead and Facility Protection covers products such as ATL, SureGuards, SASCADA, V-Protector, and interlocks that safeguard wells and facilities from pressure and operational hazards.',
                'order' => 6,
                'created_at' => '2026-06-10 14:30:23',
                'updated_at' => '2026-06-10 14:30:23',
            ),
            12 => 
            array (
                'id' => 13,
                'category_id' => 3,
                'question' => 'How do I apply for a position at BGT?',
                'answer' => 'Visit our Careers page, review the current openings, and submit your CV and cover letter through the application form. Our HR team reviews every application.',
                'order' => 1,
                'created_at' => '2026-06-10 14:30:23',
                'updated_at' => '2026-06-10 14:30:23',
            ),
            13 => 
            array (
                'id' => 14,
                'category_id' => 3,
                'question' => 'What qualifications does BGT look for?',
                'answer' => 'We look for skilled engineers, technicians, and support professionals with relevant oil and gas experience and a strong commitment to HSE. Entry-level roles may require a degree or technical certification.',
                'order' => 2,
                'created_at' => '2026-06-10 14:30:23',
                'updated_at' => '2026-06-10 14:30:23',
            ),
            14 => 
            array (
                'id' => 15,
                'category_id' => 3,
                'question' => 'Does BGT offer internships or graduate programmes?',
                'answer' => 'Yes. BGT periodically runs internships and graduate development placements for qualified candidates. Check the Careers page for current openings and eligibility.',
                'order' => 3,
                'created_at' => '2026-06-10 14:30:23',
                'updated_at' => '2026-06-10 14:30:23',
            ),
            15 => 
            array (
                'id' => 16,
                'category_id' => 3,
                'question' => 'Does BGT provide HSE training?',
                'answer' => 'Safety is central to how we work. Staff and contractors undergo structured HSE training and toolbox sessions aligned with our QHSE management system.',
                'order' => 4,
                'created_at' => '2026-06-10 14:30:23',
                'updated_at' => '2026-06-10 14:30:23',
            ),
            16 => 
            array (
                'id' => 17,
                'category_id' => 3,
                'question' => 'Can I submit my CV for future roles even if there are no openings?',
                'answer' => 'Yes. You are welcome to submit a speculative application through our Careers page, and we will keep your details on file for suitable opportunities.',
                'order' => 5,
                'created_at' => '2026-06-10 14:30:23',
                'updated_at' => '2026-06-10 14:30:23',
            ),
        ));
        
        
    }
}
