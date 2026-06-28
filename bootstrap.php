<?php
declare(strict_types=1);

// ---------------------------------------------------------------------------
// 1. PSR-4-style autoloader
//    Maps the App\ namespace to the app/ directory.
// ---------------------------------------------------------------------------
spl_autoload_register(function (string $class): void {
    $prefix    = 'App\\';
    $baseDir   = __DIR__ . '/app/';
    $prefixLen = strlen($prefix);

    if (strncmp($class, $prefix, $prefixLen) !== 0) {
        return;
    }

    $relative = substr($class, $prefixLen);
    $file     = $baseDir . str_replace('\\', DIRECTORY_SEPARATOR, $relative) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

// ---------------------------------------------------------------------------
// 2. Load config
//    The config() helper (defined in helpers.php) uses a static variable and
//    loads config/config.php on first call, so no global variable is needed.
// ---------------------------------------------------------------------------
require_once __DIR__ . '/app/helpers.php';

// Eagerly load config into the helper's static cache by calling config once.
// This also validates the file is parseable at boot time.
$config = require __DIR__ . '/config/config.php';

// ---------------------------------------------------------------------------
// 3. Start session
//    Session class will be added in a later task. For now, start directly.
// ---------------------------------------------------------------------------
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
