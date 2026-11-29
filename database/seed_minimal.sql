-- ============================================
-- francam — Seed minimal (pour tests)
-- ============================================
-- Contient uniquement quelques données de démonstration
-- pour une seule classe (CM1) afin de pouvoir tester
-- le parcours complet plus tard.
-- ============================================

SET NAMES utf8mb4;

-- Exercices CM1 (exemple)
INSERT INTO `exercices` (`classe`, `matiere`, `titre`, `niveau`, `ordre`) VALUES
('CM1', 'Grammaire',  'Les natures de mots',           'standard', 1),
('CM1', 'Grammaire',  'Le sujet et le verbe',           'standard', 2),
('CM1', 'Conjugaison','Le présent de l''indicatif',     'standard', 1),
('CM1', 'Orthographe','Accord du participe passé',      'standard', 1),
('CM1', 'Vocabulaire','Les synonymes',                  'standard', 1),
('CM1', 'Lecture',    'Comprendre un texte court',      'standard', 1),
('CM1', 'Grammaire',  'Épreuve de grammaire CM1',       'epreuve',  99);

-- Questions pour le premier exercice (Grammaire - natures de mots)
SET @ex1 = (SELECT id FROM exercices WHERE titre = 'Les natures de mots' AND classe = 'CM1' LIMIT 1);

INSERT INTO `questions` (`id_exercice`, `enonce`, `type`, `options`, `bonne_reponse`, `explication`, `ordre`) VALUES
(@ex1, 'Quel est le nom dans la phrase : « Le chat dort. » ?', 'qcm',
 '["chat", "dort", "Le", "dort le chat"]',
 'chat',
 '« chat » est un nom commun. « dort » est un verbe.', 1),

(@ex1, 'Dans « Elle court vite. », « court » est un :', 'qcm',
 '["nom", "verbe", "adjectif", "adverbe"]',
 'verbe',
 '« court » est le verbe de la phrase (action).', 2),

(@ex1, 'Vrai ou faux : « beau » est un adjectif.', 'vrai_faux',
 NULL,
 'vrai',
 'Oui, « beau » est un adjectif qualificatif.', 3);

-- Note : les autres exercices auront leurs questions plus tard (Phase 5)
