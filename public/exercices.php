<?php
/**
 * Liste des exercices (page protégée)
 * francam
 *
 * Garde d'accès : impossible d'y accéder sans avoir choisi sa classe
 */

declare(strict_types=1);

require dirname(__DIR__) . '/config/bootstrap.php';

use Francam\Services\SessionEleve;
use Francam\Models\Exercice;

// -------------------------------------------------
// Garde d'accès obligatoire
// -------------------------------------------------
SessionEleve::exigerConnexion();

$prenom = SessionEleve::getPrenom();
$classe = SessionEleve::getClasse();

// Récupération des exercices de SA classe uniquement
$exercices = [];
$erreur    = null;

try {
    $exercices = Exercice::getParClasse($classe);
} catch (Throwable $e) {
    $erreur = 'Impossible de charger les exercices pour le moment.';
}

// Groupement par matière pour l'affichage
$parMatiere = [];
foreach ($exercices as $ex) {
    $matiere = $ex->getMatiere();
    if (!isset($parMatiere[$matiere])) {
        $parMatiere[$matiere] = [];
    }
    $parMatiere[$matiere][] = $ex;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>francam — Mes exercices</title>
    <link rel="stylesheet" href="/assets/css/main.css">
</head>
<body>
    <main class="page-exercices">
        <header class="entete">
            <p class="bonjour">Bonjour <?= htmlspecialchars($prenom, ENT_QUOTES, 'UTF-8') ?> !</p>
            <p class="classe-badge">Classe <?= htmlspecialchars($classe, ENT_QUOTES, 'UTF-8') ?></p>
        </header>

        <h1>Tes exercices</h1>

        <?php if ($erreur): ?>
            <div class="message message-erreur">
                <?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php elseif (empty($parMatiere)): ?>
            <p class="vide">Aucun exercice disponible pour ta classe pour le moment.</p>
        <?php else: ?>
            <?php foreach ($parMatiere as $matiere => $liste): ?>
                <section class="matiere-bloc">
                    <h2><?= htmlspecialchars($matiere, ENT_QUOTES, 'UTF-8') ?></h2>
                    <ul class="liste-exercices">
                        <?php foreach ($liste as $ex): ?>
                            <li>
                                <a href="/exercice.php?id=<?= (int) $ex->getId() ?>" class="carte-exercice">
                                    <span class="titre"><?= htmlspecialchars($ex->getTitre(), ENT_QUOTES, 'UTF-8') ?></span>
                                    <?php if ($ex->isEpreuve()): ?>
                                        <span class="badge-epreuve">Épreuve</span>
                                    <?php endif; ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </section>
            <?php endforeach; ?>
        <?php endif; ?>

        <p class="deconnexion">
            <a href="/deconnexion.php">Changer d’élève</a>
        </p>
    </main>
</body>
</html>
