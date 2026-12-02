<?php
/**
 * Bootstrap minimal — francam
 */

declare(strict_types=1);

spl_autoload_register(function (string $class): void {
    $prefix = 'Francam\\';
    $baseDir = dirname(__DIR__) . '/src/';

    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relative = substr($class, strlen($prefix));
    $file = $baseDir . str_replace('\\', '/', $relative) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

date_default_timezone_set('Africa/Douala');

if (!headers_sent()) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('X-XSS-Protection: 0');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
    header(
        "Content-Security-Policy: default-src 'self'; " .
        "script-src 'self'; style-src 'self' 'unsafe-inline'; " .
        "img-src 'self' data:; font-src 'self'; connect-src 'self'; " .
        "frame-ancestors 'none'; base-uri 'self'; form-action 'self'"
    );
}
