<?php

/**
 * Vercel PHP Runtime entry point for Laravel.
 *
 * All HTTP requests are routed here by vercel.json, which then
 * boots the standard Laravel application kernel.
 */

define('LARAVEL_START', microtime(true));

// ── Composer autoloader ───────────────────────────────────────────────────────
require __DIR__ . '/../vendor/autoload.php';

// ── Bootstrap the application ─────────────────────────────────────────────────
$app = require_once __DIR__ . '/../bootstrap/app.php';

// ── Fix paths for Vercel's read-only filesystem ───────────────────────────────
// Vercel's filesystem is read-only outside /tmp, so we redirect
// storage and cache writes to /tmp.
$app->useStoragePath(sys_get_temp_dir() . '/storage');

// Ensure writable directories exist in /tmp
$dirs = [
    sys_get_temp_dir() . '/storage/framework/cache/data',
    sys_get_temp_dir() . '/storage/framework/sessions',
    sys_get_temp_dir() . '/storage/framework/views',
    sys_get_temp_dir() . '/storage/logs',
    sys_get_temp_dir() . '/storage/app/public',
];

foreach ($dirs as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
}

// ── Handle the request ────────────────────────────────────────────────────────
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

$response->send();

$kernel->terminate($request, $response);
