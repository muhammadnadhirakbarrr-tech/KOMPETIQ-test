<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

$dbs = DB::select('SHOW DATABASES');
foreach ($dbs as $d) {
    echo array_values((array)$d)[0] . "\n";
}
