-- =====================================================================
-- 007 : Historique des actions administratives
--       + suivi des tentatives de connexion (anti force brute)
-- =====================================================================
SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS logs_activites (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  admin_id INT NULL,
  action VARCHAR(50) NOT NULL,      -- ex. creation, modification, suppression, connexion
  entite VARCHAR(50) NULL,          -- ex. cours, ressource, matiere, administrateur
  entite_id INT NULL,
  details VARCHAR(255) NULL,
  adresse_ip VARCHAR(45) NULL,
  date_action TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_logs_date (date_action),
  KEY idx_logs_admin (admin_id),
  CONSTRAINT fk_logs_admin FOREIGN KEY (admin_id)
    REFERENCES administrateurs(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS tentatives_connexion (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(190) NOT NULL,
  adresse_ip VARCHAR(45) NOT NULL,
  date_tentative TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_tentatives_email (email, date_tentative),
  KEY idx_tentatives_ip (adresse_ip, date_tentative)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
