<?php
/**
 * Database — Connexion PDO unique (Singleton)
 * francam — Stack PHP POO obligatoire
 *
 * - Une seule instance de connexion
 * - Identifiants uniquement via .env
 * - Requêtes paramétrées forcées
 * - Erreurs propres (pas de fuite d'infos en prod)
 */

declare(strict_types=1);

namespace Francam\Models;

use PDO;
use PDOException;
use RuntimeException;

final class Database
{
    private static ?Database $instance = null;
    private PDO $pdo;

    /**
     * Constructeur privé (Singleton)
     */
    private function __construct()
    {
        $this->loadEnv();
        $this->connect();
    }

    /**
     * Empêche le clonage
     */
    private function __clone() {}

    /**
     * Empêche la désérialisation
     */
    public function __wakeup(): void
    {
        throw new RuntimeException('Cannot unserialize Database singleton.');
    }

    /**
     * Point d'accès unique
     */
    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Retourne l'objet PDO
     */
    public function getConnection(): PDO
    {
        return $this->pdo;
    }

    /**
     * Charge le fichier .env (simple, sans dépendance externe)
     */
    private function loadEnv(): void
    {
        $envPath = dirname(__DIR__, 2) . '/.env';

        if (!file_exists($envPath)) {
            // En développement, on tolère l'absence de .env si les variables système existent
            if (getenv('DB_HOST') === false) {
                throw new RuntimeException(
                    'Fichier .env introuvable. Copiez .env.example vers .env et configurez les identifiants.'
                );
            }
            return;
        }

        $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false) {
            throw new RuntimeException('Impossible de lire le fichier .env');
        }

        foreach ($lines as $line) {
            $line = trim($line);

            // Ignore les commentaires
            if ($line === '' || str_starts_with($line, '#')) {
                continue;
            }

            if (!str_contains($line, '=')) {
                continue;
            }

            [$name, $value] = explode('=', $line, 2);
            $name  = trim($name);
            $value = trim($value);

            // Supprime les guillemets éventuels
            if (
                (str_starts_with($value, '"') && str_ends_with($value, '"')) ||
                (str_starts_with($value, "'") && str_ends_with($value, "'"))
            ) {
                $value = substr($value, 1, -1);
            }

            // Ne surcharge pas les variables déjà définies dans l'environnement
            if (getenv($name) === false) {
                putenv("$name=$value");
                $_ENV[$name] = $value;
            }
        }
    }

    /**
     * Établit la connexion PDO
     */
    private function connect(): void
    {
        $host    = $this->env('DB_HOST', '127.0.0.1');
        $port    = $this->env('DB_PORT', '3306');
        $dbname  = $this->env('DB_NAME', 'francam');
        $user    = $this->env('DB_USER', 'francam_user');
        $pass    = $this->env('DB_PASS', '');
        $charset = $this->env('DB_CHARSET', 'utf8mb4');

        $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset={$charset}";

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false, // vraies requêtes préparées
            PDO::ATTR_STRINGIFY_FETCHES  => false,
        ];

        try {
            $this->pdo = new PDO($dsn, $user, $pass, $options);
        } catch (PDOException $e) {
            // En production on ne révèle pas les détails
            $debug = $this->env('APP_DEBUG', 'false') === 'true';

            if ($debug) {
                throw new RuntimeException(
                    'Échec de connexion à la base de données : ' . $e->getMessage(),
                    (int) $e->getCode(),
                    $e
                );
            }

            throw new RuntimeException(
                'Impossible de se connecter à la base de données. Vérifiez la configuration.'
            );
        }
    }

    /**
     * Helper pour récupérer une variable d'environnement
     */
    private function env(string $key, ?string $default = null): ?string
    {
        $value = getenv($key);
        if ($value === false) {
            return $default;
        }
        return $value;
    }

    /**
     * Test rapide de la connexion (utile pour les scripts de vérification)
     */
    public function ping(): bool
    {
        try {
            $this->pdo->query('SELECT 1');
            return true;
        } catch (PDOException) {
            return false;
        }
    }
}
