<?php

// Normalize CGI/serverless server variables so Symfony/Laravel & Livewire PersistentMiddleware
// always resolve paths cleanly from REQUEST_URI instead of /api/index.php or PATH_INFO.
$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['PHP_SELF'] = '/index.php';
unset($_SERVER['PATH_INFO'], $_SERVER['ORIG_PATH_INFO']);

// Serve Filament assets generated during Composer install inside the PHP function bundle.
$uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
if (preg_match('#^/(css|js|fonts)/filament/#', $uriPath)) {
    $publicRoot = realpath(__DIR__ . '/../public');
    $candidate = realpath(__DIR__ . '/../public' . $uriPath);

    if ($publicRoot && $candidate && str_starts_with($candidate, $publicRoot) && is_file($candidate)) {
        $ext = strtolower(pathinfo($candidate, PATHINFO_EXTENSION));
        $mimeTypes = [
            'css' => 'text/css; charset=utf-8',
            'js' => 'application/javascript; charset=utf-8',
            'woff2' => 'font/woff2',
            'woff' => 'font/woff',
            'ttf' => 'font/ttf',
            'svg' => 'image/svg+xml',
            'png' => 'image/png',
        ];

        if (isset($mimeTypes[$ext])) {
            header('Content-Type: ' . $mimeTypes[$ext]);
        }

        header('Cache-Control: public, max-age=31536000, immutable');
        readfile($candidate);
        exit;
    }
}

// Ensure writable /tmp directories exist on Vercel's read-only filesystem.
foreach ([
    '/tmp/views',
    '/tmp/storage/app/public',
    '/tmp/storage/framework/cache/data',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/framework/views',
    '/tmp/storage/logs',
] as $dir) {
    if (! is_dir($dir)) {
        @mkdir($dir, 0777, true);
    }
}

require __DIR__ . '/../public/index.php';
