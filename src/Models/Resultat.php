<?php
/**
 * Resultat — Modèle résultat
 * francam — PHP POO obligatoire
 *
 * Responsabilité : enregistrer un score et récupérer la progression d'un élève
 * Own-data strict : un élève ne voit que ses propres résultats
 */

declare(strict_types=1);

namespace Francam\Models;

use PDO;
use PDOException;
use InvalidArgumentException;
use RuntimeException;

final class Resultat
{
    private ?int $id = null;
    private int $idEleve;
    private int $idExercice;
    private int $score;
    private int $totalQuestions = 0;
    private string $modeCorrection = 'immediate'; // immediate | globale
    private ?string $date = null;

    public function __construct(
        int $idEleve,
        int $idExercice,
        int $score,
        int $totalQuestions = 0,
        string $modeCorrection = 'immediate'
    ) {
        $this->setIdEleve($idEleve);
        $this->setIdExercice($idExercice);
        $this->setScore($score);
        $this->setTotalQuestions($totalQuestions);
        $this->setModeCorrection($modeCorrection);
    }

    // -------------------------------------------------
    // Getters
    // -------------------------------------------------

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getIdEleve(): int
    {
        return $this->idEleve;
    }

    public function getIdExercice(): int
    {
        return $this->idExercice;
    }

    public function getScore(): int
    {
        return $this->score;
    }

    public function getTotalQuestions(): int
    {
        return $this->totalQuestions;
    }

    public function getModeCorrection(): string
    {
        return $this->modeCorrection;
    }

    public function getDate(): ?string
    {
        return $this->date;
    }

    /**
     * Pourcentage (0-100)
     */
    public function getPourcentage(): int
    {
        if ($this->totalQuestions <= 0) {
            return 0;
        }
        return (int) round(($this->score / $this->totalQuestions) * 100);
    }

    // -------------------------------------------------
    // Setters
    // -------------------------------------------------

    public function setIdEleve(int $idEleve): void
    {
        if ($idEleve <= 0) {
            throw new InvalidArgumentException('id_eleve invalide.');
        }
        $this->idEleve = $idEleve;
    }

    public function setIdExercice(int $idExercice): void
    {
        if ($idExercice <= 0) {
            throw new InvalidArgumentException('id_exercice invalide.');
        }
        $this->idExercice = $idExercice;
    }

    public function setScore(int $score): void
    {
        if ($score < 0) {
            throw new InvalidArgumentException('Le score ne peut pas être négatif.');
        }
        $this->score = $score;
    }

    public function setTotalQuestions(int $total): void
    {
        if ($total < 0) {
            throw new InvalidArgumentException('Le total de questions ne peut pas être négatif.');
        }
        $this->totalQuestions = $total;
    }

    public function setModeCorrection(string $mode): void
    {
        $mode = strtolower(trim($mode));
        if (!in_array($mode, ['immediate', 'globale'], true)) {
            throw new InvalidArgumentException('Mode de correction invalide.');
        }
        $this->modeCorrection = $mode;
    }

    // -------------------------------------------------
    // Persistance
    // -------------------------------------------------

    /**
     * Enregistre le résultat en base
     */
    public function enregistrer(): self
    {
        $pdo = Database::getInstance()->getConnection();

        $sql = 'INSERT INTO resultats (id_eleve, id_exercice, score, total_questions, mode_correction)
                VALUES (:id_eleve, :id_exercice, :score, :total_questions, :mode_correction)';

        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':id_eleve'         => $this->idEleve,
                ':id_exercice'      => $this->idExercice,
                ':score'            => $this->score,
                ':total_questions'  => $this->totalQuestions,
                ':mode_correction'  => $this->modeCorrection,
            ]);

            $this->id = (int) $pdo->lastInsertId();
            $this->date = date('Y-m-d H:i:s');

            return $this;
        } catch (PDOException $e) {
            throw new RuntimeException('Impossible d\'enregistrer le résultat.', 0, $e);
        }
    }

    /**
     * Progression d'un élève
     * Retourne la liste de ses résultats (du plus récent au plus ancien)
     * Own-data : uniquement les résultats de cet élève
     */
    public static function getProgresParEleve(int $idEleve, int $limit = 50): array
    {
        if ($idEleve <= 0) {
            return [];
        }

        $limit = max(1, min(100, $limit));

        $pdo = Database::getInstance()->getConnection();

        $sql = 'SELECT r.id, r.id_eleve, r.id_exercice, r.score, r.total_questions,
                       r.mode_correction, r.date,
                       e.titre AS exercice_titre, e.matiere, e.classe
                FROM resultats r
                INNER JOIN exercices e ON e.id = r.id_exercice
                WHERE r.id_eleve = :id_eleve
                ORDER BY r.date DESC
                LIMIT :limit';

        try {
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':id_eleve', $idEleve, PDO::PARAM_INT);
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            throw new RuntimeException('Impossible de récupérer la progression.', 0, $e);
        }
    }

    /**
     * Dernier résultat d'un élève pour un exercice donné
     */
    public static function getDernierPourExercice(int $idEleve, int $idExercice): ?self
    {
        if ($idEleve <= 0 || $idExercice <= 0) {
            return null;
        }

        $pdo = Database::getInstance()->getConnection();

        $sql = 'SELECT id, id_eleve, id_exercice, score, total_questions, mode_correction, date
                FROM resultats
                WHERE id_eleve = :id_eleve AND id_exercice = :id_exercice
                ORDER BY date DESC
                LIMIT 1';

        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':id_eleve'    => $idEleve,
                ':id_exercice' => $idExercice,
            ]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($row === false) {
                return null;
            }

            return self::hydratation($row);
        } catch (PDOException $e) {
            throw new RuntimeException('Erreur lors de la recherche du résultat.', 0, $e);
        }
    }

    /**
     * Statistiques simples de progression
     */
    public static function getStats(int $idEleve): array
    {
        if ($idEleve <= 0) {
            return [
                'total_exercices' => 0,
                'moyenne'         => 0,
                'meilleur_score'  => 0,
            ];
        }

        $pdo = Database::getInstance()->getConnection();

        $sql = 'SELECT
                    COUNT(*) AS total_exercices,
                    ROUND(AVG(score / NULLIF(total_questions, 0) * 100)) AS moyenne,
                    MAX(score / NULLIF(total_questions, 0) * 100) AS meilleur_score
                FROM resultats
                WHERE id_eleve = :id_eleve';

        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':id_eleve' => $idEleve]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            return [
                'total_exercices' => (int) ($row['total_exercices'] ?? 0),
                'moyenne'         => (int) ($row['moyenne'] ?? 0),
                'meilleur_score'  => (int) ($row['meilleur_score'] ?? 0),
            ];
        } catch (PDOException $e) {
            throw new RuntimeException('Impossible de calculer les statistiques.', 0, $e);
        }
    }

    // -------------------------------------------------
    // Helpers
    // -------------------------------------------------

    private static function hydratation(array $row): self
    {
        $resultat = new self(
            (int) $row['id_eleve'],
            (int) $row['id_exercice'],
            (int) $row['score'],
            (int) $row['total_questions'],
            $row['mode_correction']
        );

        $resultat->id   = (int) $row['id'];
        $resultat->date = $row['date'];

        return $resultat;
    }

    public function toArray(): array
    {
        return [
            'id'               => $this->id,
            'id_eleve'         => $this->idEleve,
            'id_exercice'      => $this->idExercice,
            'score'            => $this->score,
            'total_questions'  => $this->totalQuestions,
            'pourcentage'      => $this->getPourcentage(),
            'mode_correction'  => $this->modeCorrection,
            'date'             => $this->date,
        ];
    }
}
