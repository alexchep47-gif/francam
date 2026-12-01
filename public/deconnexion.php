<?php
/**
 * Déconnexion élève
 */

declare(strict_types=1);

require dirname(__DIR__) . '/config/bootstrap.php';

use Francam\Services\SessionEleve;

SessionEleve::deconnecter();

header('Location: /inscription.php');
exit;
