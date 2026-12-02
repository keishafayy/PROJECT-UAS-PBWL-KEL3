<?php

/**
 * Entrypoint serverless untuk runtime vercel-php di Vercel.
 * Mengarahkan seluruh path tulis (views, cache, session, bootstrap cache, logs) ke /tmp
 * karena filesystem deployment Vercel bersifat read-only.
 */
$tmpDirs = [
    '/tmp/views',
    '/tmp/storage/framework/views',
    '/tmp/storage/framework/cache/data',
    '/tmp/storage/framework/cache/locks',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/logs',
    '/tmp/bootstrap-cache',
];

foreach ($tmpDirs as $dir) {
    if (! is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
}

$runtimeEnv = [
    'VIEW_COMPILED_PATH' => $_ENV['VIEW_COMPILED_PATH'] ?? '/tmp/views',
    'CACHE_FILE_PATH' => $_ENV['CACHE_FILE_PATH'] ?? '/tmp/storage/framework/cache/data',
    'CACHE_FILE_LOCK_PATH' => $_ENV['CACHE_FILE_LOCK_PATH'] ?? '/tmp/storage/framework/cache/locks',
    'SESSION_FILES_PATH' => $_ENV['SESSION_FILES_PATH'] ?? '/tmp/storage/framework/sessions',
    'APP_PACKAGES_CACHE' => '/tmp/bootstrap-cache/packages.php',
    'APP_SERVICES_CACHE' => '/tmp/bootstrap-cache/services.php',
    'APP_CONFIG_CACHE' => '/tmp/bootstrap-cache/config.php',
    'APP_ROUTES_CACHE' => '/tmp/bootstrap-cache/routes.php',
    'APP_EVENTS_CACHE' => '/tmp/bootstrap-cache/events.php',
];

foreach ($runtimeEnv as $key => $value) {
    $_ENV[$key] = $value;
    $_SERVER[$key] = $value;
    putenv("{$key}={$value}");
}

require __DIR__ . '/../public/index.php';
