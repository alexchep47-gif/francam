<?php
/**
 * RateLimiter — Limitation simple par IP (fichier)
 * francam — Security Pass point 27
 */

declare(strict_types=1);

namespace Francam\Services;

final class RateLimiter
{
    public static function autoriser(string $action, int $max, int $fenetreSecondes = 60): bool
    {
        $ip = self::ipClient();
        $key = self::cle($action, $ip);
        $path = self::chemin($key);

        $now = time();
        $data = self::lire($path);

        $data = array_values(array_filter(
            $data,
            static fn (int $t): bool => ($now - $t) < $fenetreSecondes
        ));

        if (count($data) >= $max) {
            self::ecrire($path, $data);
            return false;
        }

        $data[] = $now;
        self::ecrire($path, $data);
        return true;
    }

    public static function secondesRestantes(string $action, int $fenetreSecondes = 60): int
    {
        $ip = self::ipClient();
        $path = self::chemin(self::cle($action, $ip));
        $data = self::lire($path);
        if ($data === []) {
            return 0;
        }
        $oldest = min($data);
        $reste = $fenetreSecondes - (time() - $oldest);
        return max(0, $reste);
    }

    private static function ipClient(): string
    {
        if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $parts = explode(',', (string) $_SERVER['HTTP_X_FORWARDED_FOR']);
            return trim($parts[0]);
        }
        return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    }

    private static function cle(string $action, string $ip): string
    {
        return hash('sha256', $action . '|' . $ip);
    }

    private static function chemin(string $key): string
    {
        return rtrim(sys_get_temp_dir(), DIRECTORY_SEPARATOR)
            . DIRECTORY_SEPARATOR
            . 'francam_rl_'
            . $key
            . '.json';
    }

    /** @return list<int> */
    private static function lire(string $path): array
    {
        if (!is_file($path)) {
            return [];
        }
        $raw = @file_get_contents($path);
        if ($raw === false || $raw === '') {
            return [];
        }
        $decoded = json_decode($raw, true);
        if (!is_array($decoded)) {
            return [];
        }
        return array_map('intval', $decoded);
    }

    /** @param list<int> $data */
    private static function ecrire(string $path, array $data): void
    {
        @file_put_contents($path, json_encode(array_values($data)), LOCK_EX);
    }
}
