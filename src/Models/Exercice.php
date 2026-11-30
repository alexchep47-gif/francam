<?php
/**
 * Exercice — Modèle exercice
 * francam — PHP POO obligatoire
 *
 * Responsabilité : récupérer les exercices filtrés par classe / matière / type
 * Un élève ne doit jamais voir les exercices d'une autre classe.
 */

declare(strict_types=1);

namespace Francam\Models;

use PDO;
use PDOException;
use InvalidArgumentException;
use RuntimeException;

final class Exercice
{
    private ?int $id = null;
    private string $classe;
    private string $matiere;
    private string $titre;
    private string $niveau; // 'standard' | 'epreuve'
    private int $ordre = 0;
    private bool $actif = true;

    public const MATIERES = [
        'Grammaire',
        'Conjugaison',
        'Orthographe',
        'Vocabulaire',
        'Lecture',
    ];

    public function __construct(
        string $classe,
        string $matiere,
        string $titre,
        string $niveau = 'standard',
        int $ordre = 0
    ) {
        $this->setClasse($classe);
        $this->setMatiere($matiere);
        $this->setTitre($titre);
        $this->setNiveau($niveau);
        $this->ordre = max(0, $ordre);
    }

    // -------------------------------------------------
    // Getters
    // -------------------------------------------------

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getClasse(): string
    {
        return $this->classe;
    }

    public function getMatiere(): string
    {
        return $this->matiere;
    }

    public function getTitre(): string
    {
        return $this->titre;
    }

    public function getNiveau(): string
    {
        return $this->niveau;
    }

    public function getOrdre(): int
    {
        return $this->ordre;
    }

    public function isActif(): bool
    {
        return $this->actif;
    }

    public function isEpreuve(): bool
    {
        return $this->niveau === 'epreuve';
    }

    // -------------------------------------------------
    // Setters
    // -------------------------------------------------

    public function setClasse(string $classe): void
    {
        $classe = strtoupper(trim($classe));
        $classe = preg_replace('/\s+/', '', $classe);

        if (!in_array($classe, Eleve::CLASSES_AUTORISEES, true)) {
            throw new InvalidArgumentException('Classe invalide pour l\'exercice.');
        }
        $this->classe = $classe;
    }

    public function setMatiere(string $matiere): void
    {
        $matiere = trim($matiere);
        if ($matiere === '') {
            throw new InvalidArgumentException('La matière est obligatoire.');
        }
        $this->matiere = $matiere;
    }

    public function setTitre(string $titre): void
    {
        $titre = trim($titre);
        if ($titre === '') {
            throw new InvalidArgumentException('Le titre est obligatoire.');
        }
        if (mb_strlen($titre) > 150) {
            throw new InvalidArgumentException('Le titre est trop long.');
        }
        $this->titre = $titre;
    }

    public function setNiveau(string $niveau): void
    {
        $niveau = strtolower(trim($niveau));
        if (!in_array($niveau, ['standard', 'epreuve'], true)) {
            throw new InvalidArgumentException('Niveau invalide (standard ou epreuve).');
        }
        $this->niveau = $niveau;
    }

    // -------------------------------------------------
    // Méthodes de récupération (statiques)
    // -------------------------------------------------

    /**
     * Tous les exercices actifs d'une classe (triés)
     * Méthode principale pour l'élève
     */
    public static function getParClasse(string $classe): array
    {
        $classe = self::normaliserClasse($classe);

        $pdo = Database::getInstance()->getConnection();

        $sql = 'SELECT id, classe, matiere, titre, niveau, ordre, actif
                FROM exercices
                WHERE classe = :classe AND actif = 1
                ORDER BY matiere ASC, ordre ASC, id ASC';

        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':classe' => $classe]);
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return array_map([self::class, 'hydratation'], $rows);
        } catch (PDOException $e) {
            throw new RuntimeException('Impossible de récupérer les exercices de la classe.', 0, $e);
        }
    }

    /**
     * Exercices d'une classe + d'une matière
     */
    public static function getParMatiere(string $classe, string $matiere): array
    {
        $classe  = self::normaliserClasse($classe);
        $matiere = trim($matiere);

        $pdo = Database::getInstance()->getConnection();

        $sql = 'SELECT id, classe, matiere, titre, niveau, ordre, actif
                FROM exercices
                WHERE classe = :classe AND matiere = :matiere AND actif = 1
                ORDER BY ordre ASC, id ASC';

        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':classe'  => $classe,
                ':matiere' => $matiere,
            ]);
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return array_map([self::class, 'hydratation'], $rows);
        } catch (PDOException $e) {
            throw new RuntimeException('Impossible de récupérer les exercices de la matière.', 0, $e);
        }
    }

    /**
     * Uniquement les épreuves d'une classe
     */
    public static function getEpreuve(string $classe): array
    {
        $classe = self::normaliserClasse($classe);

        $pdo = Database::getInstance()->getConnection();

        $sql = 'SELECT id, classe, matiere, titre, niveau, ordre, actif
                FROM exercices
                WHERE classe = :classe AND niveau = \'epreuve\' AND actif = 1
                ORDER BY matiere ASC, id ASC';

        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':classe' => $classe]);
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return array_map([self::class, 'hydratation'], $rows);
        } catch (PDOException $e) {
            throw new RuntimeException('Impossible de récupérer les épreuves.', 0, $e);
        }
    }

    /**
     * Trouve un exercice par id (avec vérification de classe optionnelle)
     */
    public static function trouverParId(int $id, ?string $classeAttendue = null): ?self
    {
        if ($id <= 0) {
            return null;
        }

        $pdo = Database::getInstance()->getConnection();

        $sql = 'SELECT id, classe, matiere, titre, niveau, ordre, actif
                FROM exercices
                WHERE id = :id AND actif = 1
                LIMIT 1';

        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':id' => $id]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($row === false) {
                return null;
            }

            $exercice = self::hydratation($row);

            // Sécurité Own-data : si une classe est fournie, on vérifie
            if ($classeAttendue !== null) {
                $classeAttendue = self::normaliserClasse($classeAttendue);
                if ($exercice->getClasse() !== $classeAttendue) {
                    return null; // L'élève n'a pas le droit de voir cet exercice
                }
            }

            return $exercice;
        } catch (PDOException $e) {
            throw new RuntimeException('Erreur lors de la recherche de l\'exercice.', 0, $e);
        }
    }

    // -------------------------------------------------
    // Helpers privés
    // -------------------------------------------------

    private static function normaliserClasse(string $classe): string
    {
        $classe = strtoupper(trim($classe));
        $classe = preg_replace('/\s+/', '', $classe);

        if (!in_array($classe, Eleve::CLASSES_AUTORISEES, true)) {
            throw new InvalidArgumentException('Classe invalide.');
        }
        return $classe;
    }

    private static function hydratation(array $row): self
    {
        $exercice = new self(
            $row['classe'],
            $row['matiere'],
            $row['titre'],
            $row['niveau'],
            (int) $row['ordre']
        );

        $exercice->id    = (int) $row['id'];
        $exercice->actif = (bool) $row['actif'];

        return $exercice;
    }

    public function toArray(): array
    {
        return [
            'id'      => $this->id,
            'classe'  => $this->classe,
            'matiere' => $this->matiere,
            'titre'   => $this->titre,
            'niveau'  => $this->niveau,
            'ordre'   => $this->ordre,
            'actif'   => $this->actif,
            'epreuve' => $this->isEpreuve(),
        ];
    }
}
