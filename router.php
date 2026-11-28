<?php
// Dev router:  php -S localhost:8000 router.php
$p = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
$f = __DIR__ . $p;
if (
    $p !== '/' && is_file($f)
    && !preg_match('#^/(app|storage|bin)/#', $p)
    && !preg_match('/\.(php|env|sqlite|log|md|example)$/', $p)
) {
    return false; // serve static asset
}
$_SERVER['SCRIPT_NAME'] = '/index.php';
require __DIR__ . '/index.php';
