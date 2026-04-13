<?php
use Illuminate\Support\Facades\DB;

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';

// For Laravel 11, application booting is a bit different if using the new structure,
// but $app->make() usually works.
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

DB::table('zones')->where('id', 1)->update([
    'coordinates' => DB::raw("ST_GeomFromText('POLYGON((0 0, 179 0, 179 89, 0 89, 0 0))')")
]);
echo "Zone updated successfully\n";
