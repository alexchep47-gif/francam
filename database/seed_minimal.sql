-- francam seed V1
SET NAMES utf8mb4;
DELETE FROM resultats;
DELETE FROM questions;
DELETE FROM exercices;
DELETE FROM eleves;

INSERT INTO `exercices` (`classe`, `matiere`, `titre`, `niveau`, `ordre`) VALUES
('CM1', 'Grammaire', 'Les natures de mots', 'standard', 1),
('CM1', 'Grammaire', 'Le sujet et le verbe', 'standard', 2),
('CM1', 'Conjugaison', 'Le present de l''indicatif', 'standard', 1),
('CM1', 'Orthographe', 'Accord du participe passe', 'standard', 1),
('CM1', 'Vocabulaire', 'Les synonymes', 'standard', 1),
('CM1', 'Lecture', 'Comprendre un texte court', 'standard', 1),
('CM1', 'Grammaire', 'Epreuve de grammaire CM1', 'epreuve', 99),
('CE2', 'Grammaire', 'Le nom et le determinant', 'standard', 1),
('CE2', 'Conjugaison', 'Etre et avoir au present', 'standard', 1),
('CM2', 'Grammaire', 'Les complements', 'standard', 1),
('CM2', 'Conjugaison', 'Le passe compose', 'standard', 1);

SET @ex1 = (SELECT id FROM exercices WHERE titre = 'Les natures de mots' AND classe = 'CM1' LIMIT 1);
INSERT INTO `questions` (`id_exercice`, `enonce`, `type`, `options`, `bonne_reponse`, `explication`, `ordre`) VALUES
(@ex1, 'Quel est le nom dans : Le chat dort ?', 'qcm', '["chat","dort","Le"]', 'chat', 'chat est un nom.', 1),
(@ex1, 'Dans Elle court vite, court est un :', 'qcm', '["nom","verbe","adjectif"]', 'verbe', 'court est le verbe.', 2),
(@ex1, 'Vrai ou faux : beau est un adjectif.', 'vrai_faux', NULL, 'vrai', 'Oui.', 3),
(@ex1, 'Dans Le grand arbre, quel mot est adjectif ?', 'qcm', '["Le","grand","arbre"]', 'grand', 'grand est adjectif.', 4),
(@ex1, 'Vrai ou faux : rapidement est un verbe.', 'vrai_faux', NULL, 'faux', 'C est un adverbe.', 5);

SET @ex2 = (SELECT id FROM exercices WHERE titre = 'Le sujet et le verbe' AND classe = 'CM1' LIMIT 1);
INSERT INTO `questions` (`id_exercice`, `enonce`, `type`, `options`, `bonne_reponse`, `explication`, `ordre`) VALUES
(@ex2, 'Dans Les enfants jouent, le sujet est ?', 'qcm', '["Les enfants","jouent","Les"]', 'Les enfants', 'Le sujet fait l action.', 1),
(@ex2, 'Vrai ou faux : le verbe s accorde avec le sujet.', 'vrai_faux', NULL, 'vrai', 'Oui.', 2),
(@ex2, 'Dans Marie lit un livre, le verbe est :', 'qcm', '["Marie","lit","un livre"]', 'lit', 'lit est le verbe.', 3);

SET @ex3 = (SELECT id FROM exercices WHERE titre = 'Le present de l''indicatif' AND classe = 'CM1' LIMIT 1);
INSERT INTO `questions` (`id_exercice`, `enonce`, `type`, `options`, `bonne_reponse`, `explication`, `ordre`) VALUES
(@ex3, 'Complete : Je (manger) une pomme.', 'completer', NULL, 'mange', 'Je mange.', 1),
(@ex3, 'Nous ... a l ecole (aller)', 'qcm', '["allons","allez","vont"]', 'allons', 'Nous allons.', 2),
(@ex3, 'Vrai ou faux : tu finis est au present.', 'vrai_faux', NULL, 'vrai', 'Oui.', 3),
(@ex3, 'Complete : Ils (prendre) le bus.', 'completer', NULL, 'prennent', 'Ils prennent.', 4);

SET @ex4 = (SELECT id FROM exercices WHERE titre = 'Accord du participe passe' AND classe = 'CM1' LIMIT 1);
INSERT INTO `questions` (`id_exercice`, `enonce`, `type`, `options`, `bonne_reponse`, `explication`, `ordre`) VALUES
(@ex4, 'Avec etre, le participe s accorde avec le sujet. Vrai ou faux ?', 'vrai_faux', NULL, 'vrai', 'Oui.', 1),
(@ex4, 'Bonne phrase :', 'qcm', '["Elle est alle au marche.","Elle est allee au marche."]', 'Elle est allee au marche.', 'Accord feminin.', 2);

SET @ex5 = (SELECT id FROM exercices WHERE titre = 'Les synonymes' AND classe = 'CM1' LIMIT 1);
INSERT INTO `questions` (`id_exercice`, `enonce`, `type`, `options`, `bonne_reponse`, `explication`, `ordre`) VALUES
(@ex5, 'Synonyme de content ?', 'qcm', '["triste","heureux","fatigue"]', 'heureux', 'Content = heureux.', 1),
(@ex5, 'Synonyme de gros ?', 'qcm', '["mince","epais","leger"]', 'epais', 'Selon le contexte.', 2),
(@ex5, 'Vrai ou faux : rapide et lent sont synonymes.', 'vrai_faux', NULL, 'faux', 'Contraires.', 3);

SET @ex6 = (SELECT id FROM exercices WHERE titre = 'Comprendre un texte court' AND classe = 'CM1' LIMIT 1);
INSERT INTO `questions` (`id_exercice`, `enonce`, `type`, `options`, `bonne_reponse`, `explication`, `ordre`) VALUES
(@ex6, 'Amina range puis lit. Que fait-elle en premier ?', 'qcm', '["Elle lit","Elle range ses cahiers"]', 'Elle range ses cahiers', 'D abord elle range.', 1),
(@ex6, 'Vrai ou faux : Amina lit avant de ranger.', 'vrai_faux', NULL, 'faux', 'Non.', 2);

SET @ex7 = (SELECT id FROM exercices WHERE titre = 'Epreuve de grammaire CM1' AND classe = 'CM1' LIMIT 1);
INSERT INTO `questions` (`id_exercice`, `enonce`, `type`, `options`, `bonne_reponse`, `explication`, `ordre`) VALUES
(@ex7, 'Dans Les oiseaux chantent, le sujet est :', 'qcm', '["chantent","Les oiseaux"]', 'Les oiseaux', 'Sujet.', 1),
(@ex7, 'Vrai ou faux : tres est un adjectif.', 'vrai_faux', NULL, 'faux', 'Adverbe.', 2),
(@ex7, 'Verbe dans Paul ouvre la porte ?', 'qcm', '["Paul","ouvre","porte"]', 'ouvre', 'Verbe.', 3),
(@ex7, 'Le mot table dans la table est un ...', 'completer', NULL, 'nom', 'Nom.', 4);

SET @ex8 = (SELECT id FROM exercices WHERE titre = 'Le nom et le determinant' AND classe = 'CE2' LIMIT 1);
INSERT INTO `questions` (`id_exercice`, `enonce`, `type`, `options`, `bonne_reponse`, `explication`, `ordre`) VALUES
(@ex8, 'Dans une pomme, le nom est :', 'qcm', '["une","pomme"]', 'pomme', 'Nom.', 1),
(@ex8, 'Vrai ou faux : le est un determinant.', 'vrai_faux', NULL, 'vrai', 'Oui.', 2);

SET @ex9 = (SELECT id FROM exercices WHERE titre = 'Etre et avoir au present' AND classe = 'CE2' LIMIT 1);
INSERT INTO `questions` (`id_exercice`, `enonce`, `type`, `options`, `bonne_reponse`, `explication`, `ordre`) VALUES
(@ex9, 'Complete : Tu (etre) sage.', 'completer', NULL, 'es', 'Tu es.', 1),
(@ex9, 'Bonne forme :', 'qcm', '["j ai","j es","j est"]', 'j ai', 'J ai.', 2);

SET @ex10 = (SELECT id FROM exercices WHERE titre = 'Les complements' AND classe = 'CM2' LIMIT 1);
INSERT INTO `questions` (`id_exercice`, `enonce`, `type`, `options`, `bonne_reponse`, `explication`, `ordre`) VALUES
(@ex10, 'Dans Elle mange une pomme, une pomme est :', 'qcm', '["le sujet","le verbe","un complement"]', 'un complement', 'Complement.', 1);

SET @ex11 = (SELECT id FROM exercices WHERE titre = 'Le passe compose' AND classe = 'CM2' LIMIT 1);
INSERT INTO `questions` (`id_exercice`, `enonce`, `type`, `options`, `bonne_reponse`, `explication`, `ordre`) VALUES
(@ex11, 'Complete : Hier, nous (finir) le devoir.', 'completer', NULL, 'avons fini', 'Nous avons fini.', 1),
(@ex11, 'Vrai ou faux : j ai mange est au passe compose.', 'vrai_faux', NULL, 'vrai', 'Oui.', 2);
