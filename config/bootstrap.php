<?php
/**
 * Bootstrap minimal — francam
 * Charge l'autoloader simple et la configuration de base
 */

declare(strict_types=1);

// Autoloader simple pour le namespace Francam\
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

// Timezone
date_default_timezone_set('Africa/Douala');

// En-têtes de sécurité de base (à renforcer plus tard)
if (!headers_sent()) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('Referrer-Policy: strict-origin-when-cross-origin');
}
