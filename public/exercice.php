<?php
/**
 * Moteur d'exercice
 * francam — 1 question à la fois + 2 modes de correction
 */

declare(strict_types=1);

require dirname(__DIR__) . '/config/bootstrap.php';

use Francam\Services\SessionEleve;
use Francam\Models\Exercice;
use Francam\Models\Question;
use Francam\Models\Correction;
use Francam\Models\Resultat;

// -------------------------------------------------
// Garde d'accès
// -------------------------------------------------
SessionEleve::exigerConnexion();

$idEleve = SessionEleve::getId();
$classe  = SessionEleve::getClasse();
$prenom  = SessionEleve::getPrenom();

// -------------------------------------------------
// Récupération de l'exercice (Own-data)
// -------------------------------------------------
$idExercice = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($idExercice <= 0) {
    header('Location: /exercices.php');
    exit;
}

$exercice = Exercice::trouverParId($idExercice, $classe);

if ($exercice === null) {
    // Soit inexistant, soit pas de la classe de l'élève
    header('Location: /exercices.php');
    exit;
}

$questions = Question::getParExercice($idExercice);
$total     = count($questions);

if ($total === 0) {
    $messageVide = true;
} else {
    $messageVide = false;
}

// -------------------------------------------------
// Mode de correction (par défaut : immédiat)
// -------------------------------------------------
$mode = $_GET['mode'] ?? 'immediate';
if (!in_array($mode, ['immediate', 'globale'], true)) {
    $mode = 'immediate';
}

// -------------------------------------------------
// Index de la question courante
// -------------------------------------------------
$index = isset($_GET['q']) ? (int) $_GET['q'] : 0;
if ($index < 0) $index = 0;
if ($index >= $total) $index = max(0, $total - 1);

$questionCourante = $questions[$index] ?? null;

// -------------------------------------------------
// Traitement d'une réponse (POST)
// -------------------------------------------------
$feedback          = null;
$correctionDetails = null;
$exerciceTermine   = false;
$resultatGlobal    = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $questionCourante !== null) {

    // CSRF
    if (empty($_POST['csrf_token']) || empty($_SESSION['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $feedback = ['type' => 'erreur', 'message' => 'Session invalide. Recharge la page.'];
    } else {
        $reponse = trim($_POST['reponse'] ?? '');

        if ($mode === 'immediate') {
            // Mode A — correction immédiate
            $corr = Correction::corrigerImmediate($questionCourante, $reponse);

            $feedback = [
                'type'        => $corr->estCorrecte ? 'succes' : 'erreur',
                'message'     => $corr->feedback,
                'explication' => $corr->explication,
                'bonne'       => $corr->bonneReponse,
            ];

            // On stocke le résultat partiel en session pour le score final
            if (!isset($_SESSION['reponses_temp'][$idExercice])) {
                $_SESSION['reponses_temp'][$idExercice] = [];
            }
            $_SESSION['reponses_temp'][$idExercice][$questionCourante->getId()] = [
                'reponse'     => $reponse,
                'est_correcte'=> $corr->estCorrecte,
            ];

            // Si c'est la dernière question → on calcule le score
            if ($index >= $total - 1) {
                $score = 0;
                foreach ($_SESSION['reponses_temp'][$idExercice] as $r) {
                    if (!empty($r['est_correcte'])) $score++;
                }

                $resultat = new Resultat($idEleve, $idExercice, $score, $total, 'immediate');
                $resultat->enregistrer();

                unset($_SESSION['reponses_temp'][$idExercice]);
                $exerciceTermine = true;
                $resultatGlobal = $resultat;
            }
        } else {
            // Mode B — on stocke juste la réponse, on corrige à la fin
            if (!isset($_SESSION['reponses_temp'][$idExercice])) {
                $_SESSION['reponses_temp'][$idExercice] = [];
            }
            $_SESSION['reponses_temp'][$idExercice][$questionCourante->getId()] = $reponse;

            // Dernière question → correction globale
            if ($index >= $total - 1) {
                $reponses = $_SESSION['reponses_temp'][$idExercice] ?? [];
                $resultatGlobalData = Correction::corrigerGlobal($questions, $reponses);

                $resultat = new Resultat(
                    $idEleve,
                    $idExercice,
                    $resultatGlobalData['score'],
                    $resultatGlobalData['total'],
                    'globale'
                );
                $resultat->enregistrer();

                unset($_SESSION['reponses_temp'][$idExercice]);
                $exerciceTermine = true;
                $resultatGlobal  = $resultat;
                $correctionDetails = $resultatGlobalData['details'];
            } else {
                // Passe à la question suivante
                header('Location: /exercice.php?id=' . $idExercice . '&mode=globale&q=' . ($index + 1));
                exit;
            }
        }
    }
}

// Token CSRF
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
    <title><?= htmlspecialchars($exercice->getTitre(), ENT_QUOTES, 'UTF-8') ?> — francam</title>
    <link rel="stylesheet" href="/assets/css/main.css">
</head>
<body>
    <main class="page-exercice">
        <header class="entete-exercice">
            <a href="/exercices.php" class="retour">← Retour</a>
            <span class="progression"><?= $total > 0 ? ($index + 1) . ' / ' . $total : '0 / 0' ?></span>
        </header>

        <h1 class="titre-exercice"><?= htmlspecialchars($exercice->getTitre(), ENT_QUOTES, 'UTF-8') ?></h1>
        <p class="matiere"><?= htmlspecialchars($exercice->getMatiere(), ENT_QUOTES, 'UTF-8') ?></p>

        <?php if ($messageVide): ?>
            <p class="vide">Cet exercice n’a pas encore de questions.</p>
            <a href="/exercices.php" class="btn btn-primary">Retour aux exercices</a>

        <?php elseif ($exerciceTermine && $resultatGlobal): ?>
            <!-- Écran de fin -->
            <div class="fin-exercice">
                <h2>Bravo <?= htmlspecialchars($prenom, ENT_QUOTES, 'UTF-8') ?> !</h2>
                <p class="score-final">
                    Tu as eu <strong><?= $resultatGlobal->getScore() ?></strong> sur <?= $resultatGlobal->getTotalQuestions() ?>
                    (<?= $resultatGlobal->getPourcentage() ?> %)
                </p>

                <?php if ($mode === 'globale' && !empty($correctionDetails)): ?>
                    <div class="details-correction">
                        <h3>Correction détaillée</h3>
                        <?php foreach ($correctionDetails as $d): ?>
                            <div class="detail-item <?= $d['est_correcte'] ? 'juste' : 'faux' ?>">
                                <p class="enonce"><?= htmlspecialchars($d['enonce'], ENT_QUOTES, 'UTF-8') ?></p>
                                <p class="ta-reponse">Ta réponse : <?= htmlspecialchars((string)$d['reponse_eleve'], ENT_QUOTES, 'UTF-8') ?></p>
                                <?php if (!$d['est_correcte']): ?>
                                    <p class="bonne">Bonne réponse : <?= htmlspecialchars($d['bonne_reponse'], ENT_QUOTES, 'UTF-8') ?></p>
                                    <?php if ($d['explication']): ?>
                                        <p class="explication"><?= htmlspecialchars($d['explication'], ENT_QUOTES, 'UTF-8') ?></p>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <a href="/exercices.php" class="btn btn-primary">Retour aux exercices</a>
            </div>

        <?php elseif ($questionCourante): ?>
            <!-- Question courante -->
            <div class="question-bloc">
                <p class="enonce"><?= htmlspecialchars($questionCourante->getEnonce(), ENT_QUOTES, 'UTF-8') ?></p>

                <?php if ($feedback && $mode === 'immediate'): ?>
                    <div class="message message-<?= $feedback['type'] === 'succes' ? 'succes' : 'erreur' ?>">
                        <p><?= htmlspecialchars($feedback['message'], ENT_QUOTES, 'UTF-8') ?></p>
                        <?php if ($feedback['type'] !== 'succes' && !empty($feedback['explication'])): ?>
                            <p class="explication"><?= htmlspecialchars($feedback['explication'], ENT_QUOTES, 'UTF-8') ?></p>
                        <?php endif; ?>
                    </div>

                    <?php if ($index < $total - 1): ?>
                        <a href="/exercice.php?id=<?= $idExercice ?>&mode=immediate&q=<?= $index + 1 ?>" class="btn btn-primary">
                            Question suivante
                        </a>
                    <?php else: ?>
                        <a href="/exercices.php" class="btn btn-primary">
                            Voir mes exercices
                        </a>
                    <?php endif; ?>

                <?php else: ?>
                    <!-- Formulaire de réponse -->
                    <form method="post" action="" class="form-reponse">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

                        <?php
                        $type = $questionCourante->getType();
                        $options = $questionCourante->getOptions();
                        ?>

                        <?php if ($type === 'qcm' && is_array($options)): ?>
                            <div class="options-qcm">
                                <?php foreach ($options as $opt): ?>
                                    <label class="option-label">
                                        <input type="radio" name="reponse" value="<?= htmlspecialchars($opt, ENT_QUOTES, 'UTF-8') ?>" required>
                                        <span><?= htmlspecialchars($opt, ENT_QUOTES, 'UTF-8') ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>

                        <?php elseif ($type === 'vrai_faux'): ?>
                            <div class="options-qcm">
                                <label class="option-label">
                                    <input type="radio" name="reponse" value="vrai" required>
                                    <span>Vrai</span>
                                </label>
                                <label class="option-label">
                                    <input type="radio" name="reponse" value="faux" required>
                                    <span>Faux</span>
                                </label>
                            </div>

                        <?php else: ?>
                            <!-- completer, ordre, relier → champ texte pour V1 -->
                            <div class="champ">
                                <input
                                    type="text"
                                    name="reponse"
                                    required
                                    autocomplete="off"
                                    placeholder="Ta réponse…"
                                    class="input-reponse"
                                >
                            </div>
                        <?php endif; ?>

                        <button type="submit" class="btn btn-primary">
                            <?= $mode === 'immediate' ? 'Valider' : 'Suivant' ?>
                        </button>
                    </form>
                <?php endif; ?>
            </div>

            <!-- Choix du mode (uniquement au début) -->
            <?php if ($index === 0 && $_SERVER['REQUEST_METHOD'] !== 'POST'): ?>
                <p class="choix-mode">
                    Mode :
                    <a href="?id=<?= $idExercice ?>&mode=immediate&q=0" class="<?= $mode === 'immediate' ? 'actif' : '' ?>">Correction immédiate</a>
                    ·
                    <a href="?id=<?= $idExercice ?>&mode=globale&q=0" class="<?= $mode === 'globale' ? 'actif' : '' ?>">Correction à la fin</a>
                </p>
            <?php endif; ?>
        <?php endif; ?>
    </main>
</body>
</html>
