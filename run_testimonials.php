<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Project\Testimonial;

$jsonPath = __DIR__ . '/database/seeders/testimonials.json';
$jsonData = json_decode(file_get_contents($jsonPath), true);

$imageMap = [
    'Renaissance' => 'testimonials/RENAISSANCE-AFRICA-ENERGY-LOGO-update-Photoroom.png',
    'Chevron' => 'testimonials/chevron.jpg',
    'TotalEnergies' => 'testimonials/TotalEnergies_logo.svg-Photoroom.png',
    'Addax' => 'testimonials/addax.jpg',
    'Oando PLC' => 'testimonials/Oando_logo.jpg',
    'Agip Oil' => 'testimonials/Agip.png',
    'ExxonMobil' => 'testimonials/exon.jpg',
    'Baker Hughes' => 'testimonials/baker.jpg',
    'Nestoil Limited' => 'testimonials/nestoil.jpeg',
    'NLNG' => 'testimonials/nlg.png',
    'NNPC' => 'testimonials/nnpc.png',
    'Oilserv Limited' => 'testimonials/oilserve.jpeg',
    '3X Engineering' => 'testimonials/3X_Engineering.jpg',
    'Coastal Chemical' => 'testimonials/Coastal_Chemical_Co..png',
    'EL-TOTUOMA' => 'testimonials/EL-TOTUOMA_International.jpg',
    'GD Engineering' => 'testimonials/GD_Engineering.jpg',
    'GLAPWELL' => 'testimonials/GLAPWELL_Contracting.jpg',
    'NDT Global' => 'testimonials/NDT_Global.jpg',
    'Quest Integrity' => 'testimonials/Quest_Integrity.png',
    'RYDLYME' => 'testimonials/RYDLYME_PuYqbIV.png',
    'SMITH Flow' => 'testimonials/SMITHFLOW_Control.jpg',
    'SONOMATIC' => 'testimonials/SONOMATIC.jpg',
];

Testimonial::truncate();

foreach ($jsonData as $item) {
    $name = $item['name'];
    $imagePath = $imageMap[$name] ?? null;

    Testimonial::create([
        'name' => $item['name'],
        'position' => $item['position'],
        'content' => $item['content'],
        'image' => $imagePath,
        'project_id' => $item['project_id'],
    ]);
}

echo "Testimonials inserted successfully!\n";
