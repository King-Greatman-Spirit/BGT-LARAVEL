<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$sql = "
INSERT INTO company_locations (name, address, phone, fax, postal_code, `order`, created_at, updated_at) VALUES 
('Head Office', '149 Trans Amadi Ind. Layout, Port Harcourt, Rivers, Nigeria', '2349169989679, +234-803-316-7435, +234-803-548-0020, +234-807-701-7671, +234-903-900-0029, +234-803-548-0017, +234-916-998-9698, +234-806-250-2275, +234-707-701-7672.', NULL, '500272', 1, NOW(), NOW()),
('USA Office', '12808 West Airport Blvd Suite 250, Sugar Land, TX 77478, USA.', '+1-281-240-1030', '+1-281-935-8849', NULL, 2, NOW(), NOW()),
('Lagos Office', '1 Femi Sule Street, Dideolu Estate, Behind Ark Towers, Off Ligali Ayorinde, Victoria Island, Lagos.', '+234-803-548-0012, +234-803-548-0025.', NULL, NULL, 3, NOW(), NOW());
";

DB::unprepared($sql);
echo "Locations inserted successfully!\n";
