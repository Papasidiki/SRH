-- =====================================================================
-- 003 : Remplacer ON DELETE CASCADE par ON DELETE RESTRICT
-- Aucune donnée n'est modifiée : seule la règle de suppression change.
-- Chaque ALTER TABLE retire l'ancienne clé et ajoute la nouvelle
-- dans la MÊME instruction (opération atomique).
-- Après cette migration, MySQL refuse de supprimer un élément parent
-- qui contient encore des éléments enfants.
-- =====================================================================
SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;

ALTER TABLE niveaux
  DROP FOREIGN KEY IF EXISTS niveaux_ibfk_1,
  ADD CONSTRAINT fk_niveaux_filiere FOREIGN KEY IF NOT EXISTS (filiere_id)
      REFERENCES filieres(id) ON DELETE RESTRICT ON UPDATE CASCADE;

ALTER TABLE semestres
  DROP FOREIGN KEY IF EXISTS semestres_ibfk_1,
  ADD CONSTRAINT fk_semestres_niveau FOREIGN KEY IF NOT EXISTS (niveau_id)
      REFERENCES niveaux(id) ON DELETE RESTRICT ON UPDATE CASCADE;

ALTER TABLE matieres
  DROP FOREIGN KEY IF EXISTS matieres_ibfk_1,
  ADD CONSTRAINT fk_matieres_semestre FOREIGN KEY IF NOT EXISTS (semestre_id)
      REFERENCES semestres(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT fk_matieres_cree_par FOREIGN KEY IF NOT EXISTS (cree_par)
      REFERENCES administrateurs(id) ON DELETE SET NULL ON UPDATE CASCADE;

ALTER TABLE cours
  DROP FOREIGN KEY IF EXISTS cours_ibfk_1,
  ADD CONSTRAINT fk_cours_matiere FOREIGN KEY IF NOT EXISTS (matiere_id)
      REFERENCES matieres(id) ON DELETE RESTRICT ON UPDATE CASCADE;
