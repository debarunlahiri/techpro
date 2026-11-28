<?php
/**
 * Vercel entry point (vercel-php runtime). Every request is routed here by vercel.json.
 * Static files under /assets are streamed from PHP so no separate "public" folder is needed.
 */
declare(strict_types=1);

$root = dirname(__DIR__);
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

if (preg_match('#^/assets/[A-Za-z0-9._\-/]+$#', $uri) && !str_contains($uri, '..')) {
    $file = $root . $uri;
    if (is_file($file)) {
        $types = ['js' => 'application/javascript', 'css' => 'text/css', 'svg' => 'image/svg+xml', 'png' => 'image/png', 'jpg' => 'image/jpeg', 'webp' => 'image/webp', 'ico' => 'image/x-icon', 'json' => 'application/json'];
        header('Content-Type: ' . ($types[strtolower(pathinfo($file, PATHINFO_EXTENSION))] ?? 'application/octet-stream'));
        header('Cache-Control: public, max-age=3600');
        readfile($file);
        exit;
    }
}

$_SERVER['SCRIPT_NAME'] = '/index.php';
require $root . '/index.php';
