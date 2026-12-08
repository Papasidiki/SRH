-- =====================================================================
-- 006 : Table `ressources` (exercices, annales, compétences)
-- Mêmes noms de colonnes que `cours` pour un traitement uniforme.
-- La contrainte chk_ressources_categorie interdit la catégorie 'cours'
-- ici : les cours en ligne restent exclusivement dans la table `cours`.
-- =====================================================================
SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS ressources (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  titre VARCHAR(200) NOT NULL,
  description TEXT NULL,
  categorie VARCHAR(20) NOT NULL,
  type VARCHAR(20) NOT NULL,
  lien_url VARCHAR(500) NULL,
  fichier_url VARCHAR(500) NULL,
  fichier_nom_original VARCHAR(255) NULL,
  fichier_mime VARCHAR(100) NULL,
  fichier_taille INT UNSIGNED NULL,
  stockage VARCHAR(20) NULL,
  matiere_id INT NOT NULL,
  actif TINYINT(1) NOT NULL DEFAULT 1,
  publie_par INT NULL,
  date_creation TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  date_modification TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  KEY idx_ressources_matiere (matiere_id, categorie, actif),
  KEY idx_ressources_categorie (categorie),
  KEY idx_ressources_date (date_creation),
  KEY idx_ressources_publie_par (publie_par),
  CONSTRAINT fk_ressources_matiere FOREIGN KEY (matiere_id)
    REFERENCES matieres(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_ressources_categorie FOREIGN KEY (categorie)
    REFERENCES categories_ressources(code) ON DELETE RESTRICT ON UPDATE RESTRICT,
  CONSTRAINT fk_ressources_publie_par FOREIGN KEY (publie_par)
    REFERENCES administrateurs(id) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT chk_ressources_categorie CHECK (categorie IN ('exercices','annales','competences')),
  CONSTRAINT chk_ressources_type CHECK (type IN ('lien','youtube','fichier'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
