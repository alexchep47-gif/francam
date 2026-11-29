-- ============================================
-- francam — Schéma de base de données
-- MySQL / MariaDB
-- ============================================
-- Charset : utf8mb4 (support complet Unicode + emojis)
-- Engine  : InnoDB (transactions + clés étrangères)
-- ============================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ------------------------------------------------
-- Table : eleves
-- ------------------------------------------------
DROP TABLE IF EXISTS `resultats`;
DROP TABLE IF EXISTS `questions`;
DROP TABLE IF EXISTS `exercices`;
DROP TABLE IF EXISTS `eleves`;

CREATE TABLE `eleves` (
    `id`             INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    `prenom`         VARCHAR(50)     NOT NULL,
    `classe`         ENUM('SIL','CP','CE1','CE2','CM1','CM2') NOT NULL,
    `age`            TINYINT UNSIGNED NULL DEFAULT NULL,
    `date_creation`  DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    INDEX `idx_eleves_classe` (`classe`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------
-- Table : exercices
-- ------------------------------------------------
CREATE TABLE `exercices` (
    `id`             INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    `classe`         ENUM('SIL','CP','CE1','CE2','CM1','CM2') NOT NULL,
    `matiere`        VARCHAR(50)     NOT NULL COMMENT 'Grammaire, Conjugaison, Orthographe, Vocabulaire, Lecture',
    `titre`          VARCHAR(150)    NOT NULL,
    `niveau`         VARCHAR(30)     NOT NULL DEFAULT 'standard' COMMENT 'standard, epreuve',
    `ordre`          SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    `actif`          TINYINT(1)      NOT NULL DEFAULT 1,
    PRIMARY KEY (`id`),
    INDEX `idx_exercices_classe` (`classe`),
    INDEX `idx_exercices_matiere` (`matiere`),
    INDEX `idx_exercices_classe_matiere` (`classe`, `matiere`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------
-- Table : questions
-- ------------------------------------------------
CREATE TABLE `questions` (
    `id`             INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    `id_exercice`    INT UNSIGNED    NOT NULL,
    `enonce`         TEXT            NOT NULL,
    `type`           ENUM('qcm','completer','vrai_faux','relier','ordre') NOT NULL,
    `options`        JSON            NULL COMMENT 'Tableau JSON des options (pour QCM, relier, ordre)',
    `bonne_reponse`  TEXT            NOT NULL,
    `explication`    TEXT            NULL,
    `ordre`          SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    PRIMARY KEY (`id`),
    INDEX `idx_questions_exercice` (`id_exercice`),
    CONSTRAINT `fk_questions_exercice`
        FOREIGN KEY (`id_exercice`) REFERENCES `exercices` (`id`)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------
-- Table : resultats
-- ------------------------------------------------
CREATE TABLE `resultats` (
    `id`             INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    `id_eleve`       INT UNSIGNED    NOT NULL,
    `id_exercice`    INT UNSIGNED    NOT NULL,
    `score`          TINYINT UNSIGNED NOT NULL COMMENT 'Score sur 100 ou nombre de bonnes réponses',
    `total_questions` TINYINT UNSIGNED NOT NULL DEFAULT 0,
    `mode_correction` ENUM('immediate','globale') NOT NULL DEFAULT 'immediate',
    `date`           DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    INDEX `idx_resultats_eleve` (`id_eleve`),
    INDEX `idx_resultats_exercice` (`id_exercice`),
    INDEX `idx_resultats_eleve_date` (`id_eleve`, `date`),
    CONSTRAINT `fk_resultats_eleve`
        FOREIGN KEY (`id_eleve`) REFERENCES `eleves` (`id`)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT `fk_resultats_exercice`
        FOREIGN KEY (`id_exercice`) REFERENCES `exercices` (`id`)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================
-- Fin du schéma
-- ============================================
