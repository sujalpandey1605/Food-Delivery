<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);
use Illuminate\Support\Facades\DB;
try {
    $zones = DB::table('zones')->count();
    echo "Database Connected. Zones count: " . $zones . "\n";
} catch (\Exception $e) {
    echo "Database Error: " . $e->getMessage() . "\n";
}
