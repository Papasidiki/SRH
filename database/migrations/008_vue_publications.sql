-- =====================================================================
-- 008 : Vue v_publications
-- Réunit `cours` (catégorie 'cours') et `ressources` (3 autres catégories)
-- pour la recherche, les statistiques et les dernières publications.
-- Une vue ne stocke aucune donnée : c'est une requête enregistrée.
-- =====================================================================
SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE OR REPLACE VIEW v_publications AS
  SELECT _utf8mb4'cours' COLLATE utf8mb4_unicode_ci AS source,
         c.id,
         _utf8mb4'cours' COLLATE utf8mb4_unicode_ci AS categorie,
         c.titre, c.description, c.type, c.lien_url, c.fichier_url,
         c.matiere_id, c.actif, c.publie_par, c.date_creation
  FROM cours c
  UNION ALL
  SELECT _utf8mb4'ressources' COLLATE utf8mb4_unicode_ci,
         r.id, r.categorie,
         r.titre, r.description, r.type, r.lien_url, r.fichier_url,
         r.matiere_id, r.actif, r.publie_par, r.date_creation
  FROM ressources r;
