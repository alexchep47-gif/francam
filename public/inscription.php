<?php
/**
 * Inscription / Choix de classe
 * francam — Validation serveur stricte + Postel
 */

declare(strict_types=1);

require dirname(__DIR__) . '/config/bootstrap.php';

use Francam\Models\Eleve;
use Francam\Models\Database;

// -------------------------------------------------
// Session sécurisée
// -------------------------------------------------
if (session_status() === PHP_SESSION_NONE) {
    session_name('francam_session');
    session_set_cookie_params([
        'lifetime' => 7200,
        'path'     => '/',
        'secure'   => false, // true en production HTTPS
        'httponly' => true,
        'samesite' => 'Strict',
    ]);
    session_start();
}

// Si l'élève a déjà choisi sa classe → redirection
if (!empty($_SESSION['eleve_id']) && !empty($_SESSION['eleve_classe'])) {
    header('Location: /exercices.php');
    exit;
}

$erreurs = [];
$succes  = false;
$prenom  = '';
$classe  = '';
$age     = '';

// -------------------------------------------------
// Traitement POST
// -------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Protection CSRF simple
    if (empty($_POST['csrf_token']) || empty($_SESSION['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $erreurs[] = 'Session invalide. Recharge la page.';
    } else {
        $prenom = trim($_POST['prenom'] ?? '');
        $classe = trim($_POST['classe'] ?? '');
        $ageRaw = trim($_POST['age'] ?? '');

        $age = $ageRaw === '' ? null : (int) $ageRaw;

        try {
            $eleve = new Eleve($prenom, $classe, $age);
            $eleve->creer();

            // Session
            $_SESSION['eleve_id']     = $eleve->getId();
            $_SESSION['eleve_prenom'] = $eleve->getPrenom();
            $_SESSION['eleve_classe'] = $eleve->getClasse();

            $succes = true;

            // Redirection après succès
            header('Location: /exercices.php');
            exit;

        } catch (InvalidArgumentException $e) {
            $erreurs[] = $e->getMessage();
        } catch (Throwable $e) {
            // En production on log, on ne montre pas le détail
            $erreurs[] = 'Une erreur est survenue. Réessaie.';
        }
    }
}

// Génération token CSRF
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['csrf_token'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>francam — Choisis ta classe</title>
    <link rel="stylesheet" href="/assets/css/main.css">
</head>
<body>
    <main class="page-inscription">
        <h1>Bienvenue sur francam</h1>
        <p class="sous-titre">Dis-moi ton prénom et choisis ta classe pour commencer.</p>

        <?php if (!empty($erreurs)): ?>
            <div class="message message-erreur" role="alert">
                <?php foreach ($erreurs as $err): ?>
                    <p><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="post" action="" class="form-inscription" novalidate>
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

            <div class="champ">
                <label for="prenom">Ton prénom</label>
                <input
                    type="text"
                    id="prenom"
                    name="prenom"
                    value="<?= htmlspecialchars($prenom, ENT_QUOTES, 'UTF-8') ?>"
                    maxlength="50"
                    required
                    autocomplete="given-name"
                    placeholder="Ex : Amina"
                >
            </div>

            <div class="champ">
                <label for="classe">Ta classe</label>
                <select id="classe" name="classe" required>
                    <option value="">— Choisis ta classe —</option>
                    <?php foreach (Eleve::CLASSES_AUTORISEES as $c): ?>
                        <option value="<?= $c ?>" <?= $classe === $c ? 'selected' : '' ?>>
                            <?= $c ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="champ">
                <label for="age">Ton âge <span class="optionnel">(optionnel)</span></label>
                <input
                    type="number"
                    id="age"
                    name="age"
                    value="<?= htmlspecialchars((string) $age, ENT_QUOTES, 'UTF-8') ?>"
                    min="4"
                    max="15"
                    placeholder="Ex : 9"
                >
            </div>

            <button type="submit" class="btn btn-primary">
                C’est parti !
            </button>
        </form>

        <p class="info-securite">
            Tu ne pourras voir que les exercices de ta classe.
        </p>
    </main>
</body>
</html>
