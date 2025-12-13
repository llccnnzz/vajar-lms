<?php

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Throwable;

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$services = [];
$healthy = true;

try {
    DB::connection()->getPdo();
    $services['database'] = 'ok';
} catch (Throwable $e) {
    $services['database'] = 'error';
    $healthy = false;
}

try {
    if (config('cache.default') === 'redis') {
        Cache::store('redis')->put('health_check', true, 10);
        $services['cache'] = 'ok';
    } else {
        $services['cache'] = 'skipped';
    }
} catch (Throwable $e) {
    $services['cache'] = 'error';
}

$statusCode = $healthy ? 200 : 503;

http_response_code($statusCode);
header('Content-Type: application/json');

echo json_encode([
    'status' => $healthy ? 'healthy' : 'unhealthy',
    'timestamp' => now()->toIso8601String(),
    'services' => $services,
]);
