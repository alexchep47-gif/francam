<?php
/**
 * Question — Modèle question
 * francam — PHP POO obligatoire
 *
 * Responsabilité : représenter une question et récupérer les questions d'un exercice
 * Types supportés : qcm, completer, vrai_faux, relier, ordre
 */

declare(strict_types=1);

namespace Francam\Models;

use PDO;
use PDOException;
use InvalidArgumentException;
use RuntimeException;

final class Question
{
    private ?int $id = null;
    private int $idExercice;
    private string $enonce;
    private string $type;
    private ?array $options = null; // décodé depuis JSON
    private string $bonneReponse;
    private ?string $explication = null;
    private int $ordre = 0;

    public const TYPES = ['qcm', 'completer', 'vrai_faux', 'relier', 'ordre'];

    public function __construct(
        int $idExercice,
        string $enonce,
        string $type,
        string $bonneReponse,
        ?array $options = null,
        ?string $explication = null,
        int $ordre = 0
    ) {
        $this->setIdExercice($idExercice);
        $this->setEnonce($enonce);
        $this->setType($type);
        $this->setBonneReponse($bonneReponse);
        $this->setOptions($options);
        $this->setExplication($explication);
        $this->ordre = max(0, $ordre);
    }

    // -------------------------------------------------
    // Getters
    // -------------------------------------------------

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getIdExercice(): int
    {
        return $this->idExercice;
    }

    public function getEnonce(): string
    {
        return $this->enonce;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getOptions(): ?array
    {
        return $this->options;
    }

    public function getBonneReponse(): string
    {
        return $this->bonneReponse;
    }

    public function getExplication(): ?string
    {
        return $this->explication;
    }

    public function getOrdre(): int
    {
        return $this->ordre;
    }

    // -------------------------------------------------
    // Setters avec validation
    // -------------------------------------------------

    public function setIdExercice(int $idExercice): void
    {
        if ($idExercice <= 0) {
            throw new InvalidArgumentException('id_exercice invalide.');
        }
        $this->idExercice = $idExercice;
    }

    public function setEnonce(string $enonce): void
    {
        $enonce = trim($enonce);
        if ($enonce === '') {
            throw new InvalidArgumentException('L\'énoncé est obligatoire.');
        }
        $this->enonce = $enonce;
    }

    public function setType(string $type): void
    {
        $type = strtolower(trim($type));
        if (!in_array($type, self::TYPES, true)) {
            throw new InvalidArgumentException(
                'Type de question invalide. Autorisés : ' . implode(', ', self::TYPES)
            );
        }
        $this->type = $type;
    }

    public function setOptions(?array $options): void
    {
        // Pour QCM, relier, ordre → options obligatoires
        if (in_array($this->type, ['qcm', 'relier', 'ordre'], true)) {
            if ($options === null || count($options) < 2) {
                throw new InvalidArgumentException(
                    'Ce type de question nécessite au moins 2 options.'
                );
            }
        }
        $this->options = $options;
    }

    public function setBonneReponse(string $bonneReponse): void
    {
        $bonneReponse = trim($bonneReponse);
        if ($bonneReponse === '') {
            throw new InvalidArgumentException('La bonne réponse est obligatoire.');
        }
        $this->bonneReponse = $bonneReponse;
    }

    public function setExplication(?string $explication): void
    {
        $this->explication = $explication !== null ? trim($explication) : null;
    }

    // -------------------------------------------------
    // Méthodes de récupération
    // -------------------------------------------------

    /**
     * Récupère toutes les questions d'un exercice, triées par ordre
     * Maximum 10 questions (règle métier)
     */
    public static function getParExercice(int $idExercice): array
    {
        if ($idExercice <= 0) {
            return [];
        }

        $pdo = Database::getInstance()->getConnection();

        $sql = 'SELECT id, id_exercice, enonce, type, options, bonne_reponse, explication, ordre
                FROM questions
                WHERE id_exercice = :id_exercice
                ORDER BY ordre ASC, id ASC
                LIMIT 10';

        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':id_exercice' => $idExercice]);
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return array_map([self::class, 'hydratation'], $rows);
        } catch (PDOException $e) {
            throw new RuntimeException('Impossible de récupérer les questions.', 0, $e);
        }
    }

    /**
     * Trouve une question par id
     */
    public static function trouverParId(int $id): ?self
    {
        if ($id <= 0) {
            return null;
        }

        $pdo = Database::getInstance()->getConnection();

        $sql = 'SELECT id, id_exercice, enonce, type, options, bonne_reponse, explication, ordre
                FROM questions
                WHERE id = :id
                LIMIT 1';

        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':id' => $id]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($row === false) {
                return null;
            }

            return self::hydratation($row);
        } catch (PDOException $e) {
            throw new RuntimeException('Erreur lors de la recherche de la question.', 0, $e);
        }
    }

    /**
     * Compte le nombre de questions d'un exercice
     */
    public static function compterParExercice(int $idExercice): int
    {
        if ($idExercice <= 0) {
            return 0;
        }

        $pdo = Database::getInstance()->getConnection();

        $sql = 'SELECT COUNT(*) FROM questions WHERE id_exercice = :id_exercice';

        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':id_exercice' => $idExercice]);
            return (int) $stmt->fetchColumn();
        } catch (PDOException $e) {
            throw new RuntimeException('Impossible de compter les questions.', 0, $e);
        }
    }

    // -------------------------------------------------
    // Helpers
    // -------------------------------------------------

    private static function hydratation(array $row): self
    {
        $options = null;
        if (!empty($row['options'])) {
            $decoded = json_decode($row['options'], true);
            $options = is_array($decoded) ? $decoded : null;
        }

        $question = new self(
            (int) $row['id_exercice'],
            $row['enonce'],
            $row['type'],
            $row['bonne_reponse'],
            $options,
            $row['explication'] ?? null,
            (int) $row['ordre']
        );

        $question->id = (int) $row['id'];

        return $question;
    }

    /**
     * Version sécurisée pour l'affichage élève
     * (sans la bonne réponse ni l'explication)
     */
    public function toArrayPublic(): array
    {
        return [
            'id'          => $this->id,
            'id_exercice' => $this->idExercice,
            'enonce'      => $this->enonce,
            'type'        => $this->type,
            'options'     => $this->options,
            'ordre'       => $this->ordre,
        ];
    }

    /**
     * Version complète (pour correction)
     */
    public function toArray(): array
    {
        return [
            'id'            => $this->id,
            'id_exercice'   => $this->idExercice,
            'enonce'        => $this->enonce,
            'type'          => $this->type,
            'options'       => $this->options,
            'bonne_reponse' => $this->bonneReponse,
            'explication'   => $this->explication,
            'ordre'         => $this->ordre,
        ];
    }
}
