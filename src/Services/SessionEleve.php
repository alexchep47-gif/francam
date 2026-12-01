<?php
/**
 * SessionEleve — Gestion sécurisée de la session élève
 * francam
 *
 * Responsabilité unique :
 * - Démarrer la session avec les bons paramètres
 * - Vérifier qu'un élève est bien connecté
 * - Protéger les pages (garde d'accès)
 */

declare(strict_types=1);

namespace Francam\Services;

final class SessionEleve
{
    private const SESSION_NAME = 'francam_session';
    private const LIFETIME     = 7200; // 2 heures

    /**
     * Démarre la session de façon sécurisée (une seule fois)
     */
    public static function demarrer(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        session_name(self::SESSION_NAME);

        session_set_cookie_params([
            'lifetime' => self::LIFETIME,
            'path'     => '/',
            'secure'   => self::estHttps(),
            'httponly' => true,
            'samesite' => 'Strict',
        ]);

        session_start();

        // Régénération périodique de l'ID de session (anti-fixation)
        if (!isset($_SESSION['_created'])) {
            $_SESSION['_created'] = time();
        } elseif (time() - $_SESSION['_created'] > 1800) { // 30 min
            session_regenerate_id(true);
            $_SESSION['_created'] = time();
        }
    }

    /**
     * L'élève a-t-il une session valide ?
     */
    public static function estConnecte(): bool
    {
        self::demarrer();

        return !empty($_SESSION['eleve_id'])
            && !empty($_SESSION['eleve_classe'])
            && !empty($_SESSION['eleve_prenom']);
    }

    /**
     * Garde d'accès : redirige vers inscription si non connecté
     * À appeler en haut de chaque page protégée
     */
    public static function exigerConnexion(): void
    {
        if (!self::estConnecte()) {
            header('Location: /inscription.php');
            exit;
        }
    }

    /**
     * Enregistre l'élève en session après inscription
     */
    public static function connecter(int $id, string $prenom, string $classe): void
    {
        self::demarrer();

        // Régénération de l'ID juste après login (anti-fixation)
        session_regenerate_id(true);

        $_SESSION['eleve_id']     = $id;
        $_SESSION['eleve_prenom'] = $prenom;
        $_SESSION['eleve_classe'] = $classe;
        $_SESSION['_created']     = time();
    }

    /**
     * Déconnecte l'élève
     */
    public static function deconnecter(): void
    {
        self::demarrer();

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();
    }

    // -------------------------------------------------
    // Getters pratiques
    // -------------------------------------------------

    public static function getId(): ?int
    {
        self::demarrer();
        return isset($_SESSION['eleve_id']) ? (int) $_SESSION['eleve_id'] : null;
    }

    public static function getPrenom(): ?string
    {
        self::demarrer();
        return $_SESSION['eleve_prenom'] ?? null;
    }

    public static function getClasse(): ?string
    {
        self::demarrer();
        return $_SESSION['eleve_classe'] ?? null;
    }

    /**
     * Détecte HTTPS (pour le flag Secure du cookie)
     */
    private static function estHttps(): bool
    {
        if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
            return true;
        }
        if (!empty($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443) {
            return true;
        }
        // Derrière un reverse proxy
        if (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') {
            return true;
        }
        return false;
    }
}
