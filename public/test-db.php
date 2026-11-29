<?php
/**
 * Script de test de connexion Database
 * À supprimer ou protéger en production
 */

declare(strict_types=1);

require dirname(__DIR__) . '/config/bootstrap.php';

use Francam\Models\Database;

header('Content-Type: text/plain; charset=utf-8');

echo "=== Test de connexion Database ===\n\n";

try {
    $db = Database::getInstance();
    $ok = $db->ping();

    if ($ok) {
        echo "✅ Connexion réussie\n";
        echo "PDO driver : " . $db->getConnection()->getAttribute(PDO::ATTR_DRIVER_NAME) . "\n";
    } else {
        echo "❌ Connexion établie mais ping a échoué\n";
    }
} catch (Throwable $e) {
    echo "❌ Erreur : " . $e->getMessage() . "\n";
    echo "\nNote : C'est normal si MySQL n'est pas encore démarré ou si .env n'est pas configuré.\n";
    echo "La classe Database est prête. On installera MySQL à l'étape suivante.\n";
}
