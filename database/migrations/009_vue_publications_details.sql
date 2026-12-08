-- =====================================================================
-- 009 : Vue v_publications enrichie
-- Ajoute les informations sur les fichiers (nom, type, taille, stockage)
-- et la date de modification. Une vue ne contient aucune donnée :
-- la remplacer ne touche ni à `cours` ni à `ressources`.
-- =====================================================================
SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE OR REPLACE VIEW v_publications AS
  SELECT _utf8mb4'cours' COLLATE utf8mb4_unicode_ci AS source,
         c.id,
         _utf8mb4'cours' COLLATE utf8mb4_unicode_ci AS categorie,
         c.titre, c.description, c.type, c.lien_url, c.fichier_url,
         c.fichier_nom_original, c.fichier_mime, c.fichier_taille, c.stockage,
         c.matiere_id, c.actif, c.publie_par, c.date_creation, c.date_modification
  FROM cours c
  UNION ALL
  SELECT _utf8mb4'ressources' COLLATE utf8mb4_unicode_ci,
         r.id, r.categorie,
         r.titre, r.description, r.type, r.lien_url, r.fichier_url,
         r.fichier_nom_original, r.fichier_mime, r.fichier_taille, r.stockage,
         r.matiere_id, r.actif, r.publie_par, r.date_creation, r.date_modification
  FROM ressources r;
