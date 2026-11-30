<?php
/**
 * Correction — Logique de correction des réponses
 * francam — PHP POO obligatoire
 *
 * Deux modes :
 * - corrigerImmediate() : corrige une seule réponse tout de suite
 * - corrigerGlobal()    : corrige un ensemble de réponses à la fin
 *
 * Ne stocke rien. La persistance passe par Resultat.
 */

declare(strict_types=1);

namespace Francam\Models;

use InvalidArgumentException;

final class Correction
{
    /**
     * Résultat d'une correction unitaire
     */
    public readonly bool $estCorrecte;
    public readonly string $bonneReponse;
    public readonly ?string $explication;
    public readonly string $feedback; // message simple pour l'enfant

    private function __construct(
        bool $estCorrecte,
        string $bonneReponse,
        ?string $explication,
        string $feedback
    ) {
        $this->estCorrecte   = $estCorrecte;
        $this->bonneReponse  = $bonneReponse;
        $this->explication   = $explication;
        $this->feedback      = $feedback;
    }

    // -------------------------------------------------
    // Mode A — Correction immédiate (une question)
    // -------------------------------------------------

    /**
     * Corrige une seule réponse immédiatement
     *
     * @param Question $question   La question posée
     * @param string   $reponseEleve  Ce que l'élève a répondu
     */
    public static function corrigerImmediate(Question $question, string $reponseEleve): self
    {
        $reponseEleve = self::normaliser($reponseEleve);
        $bonne        = self::normaliser($question->getBonneReponse());

        $estCorrecte = self::comparer($question->getType(), $reponseEleve, $bonne, $question->getOptions());

        if ($estCorrecte) {
            $feedback = 'Bravo ! C’est juste.';
        } else {
            $feedback = 'Pas tout à fait. Regarde l’explication.';
        }

        return new self(
            $estCorrecte,
            $question->getBonneReponse(),
            $question->getExplication(),
            $feedback
        );
    }

    // -------------------------------------------------
    // Mode B — Correction globale (tout l'exercice)
    // -------------------------------------------------

    /**
     * Corrige un ensemble de réponses
     *
     * @param array $questions   Liste d'objets Question
     * @param array $reponses    [id_question => reponse_eleve]
     * @return array{
     *   score: int,
     *   total: int,
     *   pourcentage: int,
     *   details: list<array>
     * }
     */
    public static function corrigerGlobal(array $questions, array $reponses): array
    {
        $score = 0;
        $total = count($questions);
        $details = [];

        foreach ($questions as $question) {
            if (!$question instanceof Question) {
                continue;
            }

            $id = $question->getId();
            $reponseEleve = $reponses[$id] ?? '';

            $correction = self::corrigerImmediate($question, (string) $reponseEleve);

            if ($correction->estCorrecte) {
                $score++;
            }

            $details[] = [
                'id_question'   => $id,
                'enonce'        => $question->getEnonce(),
                'reponse_eleve' => $reponseEleve,
                'est_correcte'  => $correction->estCorrecte,
                'bonne_reponse' => $correction->bonneReponse,
                'explication'   => $correction->explication,
                'feedback'      => $correction->feedback,
            ];
        }

        $pourcentage = $total > 0 ? (int) round(($score / $total) * 100) : 0;

        return [
            'score'       => $score,
            'total'       => $total,
            'pourcentage' => $pourcentage,
            'details'     => $details,
        ];
    }

    // -------------------------------------------------
    // Helpers de comparaison
    // -------------------------------------------------

    /**
     * Normalise une réponse pour comparaison robuste
     * (minuscules, trim, espaces multiples → un seul)
     */
    private static function normaliser(string $valeur): string
    {
        $valeur = trim($valeur);
        $valeur = mb_strtolower($valeur, 'UTF-8');
        $valeur = preg_replace('/\s+/', ' ', $valeur);
        return $valeur ?? '';
    }

    /**
     * Compare selon le type de question
     */
    private static function comparer(
        string $type,
        string $reponseEleve,
        string $bonneReponse,
        ?array $options
    ): bool {
        return match ($type) {
            'vrai_faux' => self::comparerVraiFaux($reponseEleve, $bonneReponse),
            'qcm'       => $reponseEleve === $bonneReponse,
            'completer' => $reponseEleve === $bonneReponse,
            'ordre'     => self::comparerOrdre($reponseEleve, $bonneReponse),
            'relier'    => self::comparerRelier($reponseEleve, $bonneReponse),
            default     => $reponseEleve === $bonneReponse,
        };
    }

    private static function comparerVraiFaux(string $reponse, string $bonne): bool
    {
        // Accepte "vrai", "true", "oui", "1" → vrai
        // Accepte "faux", "false", "non", "0" → faux
        $map = [
            'vrai'  => 'vrai',
            'true'  => 'vrai',
            'oui'   => 'vrai',
            '1'     => 'vrai',
            'faux'  => 'faux',
            'false' => 'faux',
            'non'   => 'faux',
            '0'     => 'faux',
        ];

        $reponse = $map[$reponse] ?? $reponse;
        $bonne   = $map[$bonne]   ?? $bonne;

        return $reponse === $bonne;
    }

    /**
     * Pour le type "ordre" : on compare les séquences normalisées
     * Exemple bonne réponse : "chat,chien,oiseau"
     */
    private static function comparerOrdre(string $reponse, string $bonne): bool
    {
        $partsReponse = array_map('trim', explode(',', $reponse));
        $partsBonne   = array_map('trim', explode(',', $bonne));

        if (count($partsReponse) !== count($partsBonne)) {
            return false;
        }

        return $partsReponse === $partsBonne;
    }

    /**
     * Pour le type "relier" : format simple "A-1,B-2,C-3"
     */
    private static function comparerRelier(string $reponse, string $bonne): bool
    {
        $normalize = static function (string $s): array {
            $parts = array_map('trim', explode(',', $s));
            sort($parts);
            return $parts;
        };

        return $normalize($reponse) === $normalize($bonne);
    }

    /**
     * Export simple
     */
    public function toArray(): array
    {
        return [
            'est_correcte'  => $this->estCorrecte,
            'bonne_reponse' => $this->bonneReponse,
            'explication'   => $this->explication,
            'feedback'      => $this->feedback,
        ];
    }
}
