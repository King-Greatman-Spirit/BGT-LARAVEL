<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;

// In Laravel 11, getDoctrineSchemaManager() is removed.
// We can just query information_schema.
$tables = DB::select('SHOW TABLES');
$tableKey = 'Tables_in_' . env('DB_DATABASE', 'bgt_db'); // or just extract the first value

$tableNames = [];
foreach ($tables as $table) {
    $vars = get_object_vars($table);
    $tableNames[] = array_values($vars)[0];
}

$exclude = ['migrations', 'sessions', 'password_reset_tokens', 'personal_access_tokens', 'failed_jobs', 'jobs', 'job_batches', 'cache', 'cache_locks'];
$targetTables = array_diff($tableNames, $exclude);

$tableList = implode(',', $targetTables);

echo "Running iseed for tables: " . $tableList . "\n";
Artisan::call('iseed', [
    'tables' => $tableList,
    '--force' => true
]);

echo Artisan::output();
echo "\nDone!\n";
