-- =====================================================================
-- 004 : Les quatre catégories de ressources
-- Données de référence du cahier des charges (pas des données fictives).
-- INSERT IGNORE : n'écrase jamais une catégorie déjà présente.
-- 'cours' est stocké dans la table `cours`,
-- les trois autres catégories dans la table `ressources`.
-- =====================================================================
SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS categories_ressources (
  code VARCHAR(20) NOT NULL PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  description VARCHAR(255) NULL,
  icone VARCHAR(50) NULL,
  ordre INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO categories_ressources (code, nom, description, icone, ordre) VALUES
('cours',       'Cours en ligne',          'Vidéos, liens et supports de cours',                             'lecture', 1),
('exercices',   'Exercices',               'Exercices d''application, séries et corrigés',                   'crayon',  2),
('annales',     'Anciens DS et annales',   'Devoirs surveillés, examens et corrigés des années précédentes', 'archive', 3),
('competences', 'Compétences à apprendre', 'Compétences, logiciels et outils recommandés',                   'cible',   4);
