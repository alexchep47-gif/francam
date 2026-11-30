<?php
/**
 * Eleve — Modèle élève
 * francam — PHP POO obligatoire
 *
 * Responsabilité unique : gérer les données d'un élève
 * (création, lecture, mise à jour)
 */

declare(strict_types=1);

namespace Francam\Models;

use PDO;
use PDOException;
use InvalidArgumentException;
use RuntimeException;

final class Eleve
{
    private ?int $id = null;
    private string $prenom;
    private string $classe;
    private ?int $age = null;
    private ?string $dateCreation = null;

    /** Classes autorisées (source de vérité) */
    public const CLASSES_AUTORISEES = ['SIL', 'CP', 'CE1', 'CE2', 'CM1', 'CM2'];

    public function __construct(
        string $prenom,
        string $classe,
        ?int $age = null
    ) {
        $this->setPrenom($prenom);
        $this->setClasse($classe);
        $this->setAge($age);
    }

    // -------------------------------------------------
    // Getters
    // -------------------------------------------------

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPrenom(): string
    {
        return $this->prenom;
    }

    public function getClasse(): string
    {
        return $this->classe;
    }

    public function getAge(): ?int
    {
        return $this->age;
    }

    public function getDateCreation(): ?string
    {
        return $this->dateCreation;
    }

    // -------------------------------------------------
    // Setters avec validation
    // -------------------------------------------------

    public function setPrenom(string $prenom): void
    {
        $prenom = trim($prenom);

        if ($prenom === '') {
            throw new InvalidArgumentException('Le prénom est obligatoire.');
        }

        if (mb_strlen($prenom) > 50) {
            throw new InvalidArgumentException('Le prénom ne peut pas dépasser 50 caractères.');
        }

        // On accepte lettres, espaces, tirets, apostrophes (noms composés)
        if (!preg_match('/^[\p{L}\s\'\-]+$/u', $prenom)) {
            throw new InvalidArgumentException('Le prénom contient des caractères non autorisés.');
        }

        $this->prenom = $prenom;
    }

    /**
     * Postel's Law : accepte "cm1", "CM1 ", "Cm1", "c m 1" → normalise en "CM1"
     */
    public function setClasse(string $classe): void
    {
        $classe = strtoupper(trim($classe));
        $classe = preg_replace('/\s+/', '', $classe); // enlève les espaces internes

        if (!in_array($classe, self::CLASSES_AUTORISEES, true)) {
            throw new InvalidArgumentException(
                'Classe invalide. Choisis parmi : ' . implode(', ', self::CLASSES_AUTORISEES)
            );
        }

        $this->classe = $classe;
    }

    public function setAge(?int $age): void
    {
        if ($age === null) {
            $this->age = null;
            return;
        }

        if ($age < 4 || $age > 15) {
            throw new InvalidArgumentException('L\'âge doit être entre 4 et 15 ans.');
        }

        $this->age = $age;
    }

    // -------------------------------------------------
    // Méthodes de persistance
    // -------------------------------------------------

    /**
     * Crée l'élève en base et renseigne l'id
     */
    public function creer(): self
    {
        $pdo = Database::getInstance()->getConnection();

        $sql = 'INSERT INTO eleves (prenom, classe, age) VALUES (:prenom, :classe, :age)';

        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':prenom' => $this->prenom,
                ':classe' => $this->classe,
                ':age'    => $this->age,
            ]);

            $this->id = (int) $pdo->lastInsertId();
            $this->dateCreation = date('Y-m-d H:i:s');

            return $this;
        } catch (PDOException $e) {
            throw new RuntimeException('Impossible de créer l\'élève.', 0, $e);
        }
    }

    /**
     * Trouve un élève par son id
     */
    public static function trouverParId(int $id): ?self
    {
        if ($id <= 0) {
            return null;
        }

        $pdo = Database::getInstance()->getConnection();

        $sql = 'SELECT id, prenom, classe, age, date_creation FROM eleves WHERE id = :id LIMIT 1';

        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':id' => $id]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($row === false) {
                return null;
            }

            return self::hydratation($row);
        } catch (PDOException $e) {
            throw new RuntimeException('Erreur lors de la recherche de l\'élève.', 0, $e);
        }
    }

    /**
     * Met à jour l'élève existant
     */
    public function mettreAJour(): self
    {
        if ($this->id === null) {
            throw new RuntimeException('Impossible de mettre à jour un élève non persisté.');
        }

        $pdo = Database::getInstance()->getConnection();

        $sql = 'UPDATE eleves SET prenom = :prenom, classe = :classe, age = :age WHERE id = :id';

        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':prenom' => $this->prenom,
                ':classe' => $this->classe,
                ':age'    => $this->age,
                ':id'     => $this->id,
            ]);

            return $this;
        } catch (PDOException $e) {
            throw new RuntimeException('Impossible de mettre à jour l\'élève.', 0, $e);
        }
    }

    /**
     * Transforme une ligne SQL en objet Eleve
     */
    private static function hydratation(array $row): self
    {
        $eleve = new self(
            $row['prenom'],
            $row['classe'],
            $row['age'] !== null ? (int) $row['age'] : null
        );

        $eleve->id = (int) $row['id'];
        $eleve->dateCreation = $row['date_creation'];

        return $eleve;
    }

    /**
     * Export simple (utile pour la session)
     */
    public function toArray(): array
    {
        return [
            'id'            => $this->id,
            'prenom'        => $this->prenom,
            'classe'        => $this->classe,
            'age'           => $this->age,
            'date_creation' => $this->dateCreation,
        ];
    }
}
