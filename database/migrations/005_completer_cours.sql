-- =====================================================================
-- 005 : Compléter la table `cours` (AJOUTS UNIQUEMENT)
-- La table `cours` est la table des COURS EN LIGNE.
-- Colonnes existantes conservées telles quelles :
--   lien_url    = lien YouTube ou externe
--   fichier_url = CLÉ de stockage du fichier (jamais une URL publique)
-- =====================================================================
SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;

ALTER TABLE cours
  ADD COLUMN IF NOT EXISTS fichier_nom_original VARCHAR(255) NULL AFTER fichier_url,
  ADD COLUMN IF NOT EXISTS fichier_mime VARCHAR(100) NULL AFTER fichier_nom_original,
  ADD COLUMN IF NOT EXISTS fichier_taille INT UNSIGNED NULL AFTER fichier_mime,
  ADD COLUMN IF NOT EXISTS stockage VARCHAR(20) NULL AFTER fichier_taille,
  ADD COLUMN IF NOT EXISTS actif TINYINT(1) NOT NULL DEFAULT 1,
  ADD COLUMN IF NOT EXISTS publie_par INT NULL,
  ADD COLUMN IF NOT EXISTS date_modification TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  ADD INDEX IF NOT EXISTS idx_cours_matiere_actif (matiere_id, actif),
  ADD INDEX IF NOT EXISTS idx_cours_date (date_creation),
  ADD INDEX IF NOT EXISTS idx_cours_publie_par (publie_par),
  ADD CONSTRAINT fk_cours_publie_par FOREIGN KEY IF NOT EXISTS (publie_par)
      REFERENCES administrateurs(id) ON DELETE SET NULL ON UPDATE CASCADE;

-- Type de contenu autorisé : lien externe, vidéo YouTube ou fichier
ALTER TABLE cours
  ADD CONSTRAINT chk_cours_type CHECK (type IN ('lien','youtube','fichier'));
