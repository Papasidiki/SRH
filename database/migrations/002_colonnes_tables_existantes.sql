-- =====================================================================
-- 002 : Compléter les tables existantes (AJOUTS UNIQUEMENT)
-- Aucune colonne existante n'est supprimée, renommée ou modifiée.
-- Les UPDATE ne remplissent que les NOUVELLES colonnes (ordre, icone).
-- =====================================================================
SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;

ALTER TABLE filieres
  ADD COLUMN IF NOT EXISTS icone VARCHAR(50) NULL AFTER description,
  ADD COLUMN IF NOT EXISTS ordre INT NOT NULL DEFAULT 0,
  ADD COLUMN IF NOT EXISTS actif TINYINT(1) NOT NULL DEFAULT 1,
  ADD COLUMN IF NOT EXISTS date_modification TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  ADD UNIQUE INDEX IF NOT EXISTS uq_filieres_nom (nom);

ALTER TABLE niveaux
  ADD COLUMN IF NOT EXISTS ordre INT NOT NULL DEFAULT 0,
  ADD COLUMN IF NOT EXISTS actif TINYINT(1) NOT NULL DEFAULT 1,
  ADD COLUMN IF NOT EXISTS date_creation TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  ADD COLUMN IF NOT EXISTS date_modification TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  ADD UNIQUE INDEX IF NOT EXISTS uq_niveaux_filiere_nom (filiere_id, nom);

ALTER TABLE semestres
  ADD COLUMN IF NOT EXISTS ordre INT NOT NULL DEFAULT 0,
  ADD COLUMN IF NOT EXISTS actif TINYINT(1) NOT NULL DEFAULT 1,
  ADD COLUMN IF NOT EXISTS date_creation TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  ADD COLUMN IF NOT EXISTS date_modification TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  ADD UNIQUE INDEX IF NOT EXISTS uq_semestres_niveau_nom (niveau_id, nom);

ALTER TABLE matieres
  ADD COLUMN IF NOT EXISTS ordre INT NOT NULL DEFAULT 0,
  ADD COLUMN IF NOT EXISTS actif TINYINT(1) NOT NULL DEFAULT 1,
  ADD COLUMN IF NOT EXISTS cree_par INT NULL,
  ADD COLUMN IF NOT EXISTS date_creation TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  ADD COLUMN IF NOT EXISTS date_modification TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  ADD UNIQUE INDEX IF NOT EXISTS uq_matieres_semestre_nom (semestre_id, nom),
  ADD INDEX IF NOT EXISTS idx_matieres_cree_par (cree_par);

-- Valeurs de départ des nouvelles colonnes (nom et description inchangés)
UPDATE filieres  SET ordre = id WHERE ordre = 0;
UPDATE filieres  SET icone = 'ordinateur' WHERE id = 1 AND icone IS NULL;
UPDATE filieres  SET icone = 'graphique'  WHERE id = 2 AND icone IS NULL;
UPDATE filieres  SET icone = 'mallette'   WHERE id = 3 AND icone IS NULL;
UPDATE niveaux   SET ordre = 1 WHERE nom = 'L1' AND ordre = 0;
UPDATE semestres SET ordre = 1 WHERE nom = 'Semestre 1' AND ordre = 0;
UPDATE semestres SET ordre = 2 WHERE nom = 'Semestre 2' AND ordre = 0;
