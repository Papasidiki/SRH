-- =====================================================================
-- 001 : Comptes administrateurs (super_admin et admin)
-- Les comptes ne sont jamais supprimés, seulement désactivés (actif = 0),
-- afin de conserver l'historique des publications.
-- =====================================================================
SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS administrateurs (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  prenom VARCHAR(100) NOT NULL,
  email VARCHAR(190) NOT NULL,
  mot_de_passe VARCHAR(255) NOT NULL,              -- résultat de password_hash()
  role ENUM('super_admin','admin') NOT NULL DEFAULT 'admin',
  actif TINYINT(1) NOT NULL DEFAULT 1,
  doit_changer_mdp TINYINT(1) NOT NULL DEFAULT 0,  -- forcé après une réinitialisation
  derniere_connexion DATETIME NULL,
  cree_par INT NULL,
  date_creation TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  date_modification TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_admin_email (email),
  KEY idx_admin_cree_par (cree_par),
  CONSTRAINT fk_admin_cree_par FOREIGN KEY (cree_par)
    REFERENCES administrateurs(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
