<?php
/**
 * Gestion des matières (super administrateur).
 */
class MatiereAdminController extends AdminController
{
    public function __construct()
    {
        parent::__construct(true);
    }

    public function gerer(): void
    {
        $erreurs = [];
        $edition = null;

        if (est_post()) {
            csrf_verifier();
            $id = champ_entier('id');

            if (champ('action') === 'supprimer') {
                $this->supprimer((int) $id);
            }

            [$donnees, $erreurs] = $this->valider($id);
            if (!$erreurs) {
                if ($id) {
                    Matiere::modifier($id, $donnees);
                    Log::ajouter('modification', 'matiere', $id, $donnees['nom']);
                    flash('succes', 'La matière « ' . $donnees['nom'] . ' » a été modifiée.');
                } else {
                    $id = Matiere::creer($donnees, (int) $this->admin['id']);
                    Log::ajouter('creation', 'matiere', $id, $donnees['nom']);
                    flash('succes', 'La matière « ' . $donnees['nom'] . ' » a été ajoutée. Elle est visible par les étudiants.');
                }
                $retour = 'admin/matieres.php';
                if ($filtre = champ_entier('retour_semestre')) {
                    $retour .= '?semestre=' . $filtre;
                }
                rediriger($retour);
            }
            $edition = $donnees + ['id' => $id];
        } elseif ($id = param_id('modifier')) {
            $edition = Matiere::trouver($id) ?? abandonner(404);
        }

        $filtreFiliere  = param_id('filiere');
        $filtreSemestre = param_id('semestre');

        $this->afficher('matieres', 'Gestion des matières', [
            'matieres'       => Matiere::toutes($filtreFiliere, $filtreSemestre),
            'semestres'      => Semestre::tous(),
            'filieres'       => Filiere::toutes(false),
            'filtreFiliere'  => $filtreFiliere,
            'filtreSemestre' => $filtreSemestre,
            'edition'        => $edition,
            'erreurs'        => $erreurs,
        ]);
    }

    private function valider(?int $id): array
    {
        $d = [
            'nom'         => champ('nom'),
            'description' => champ('description'),
            'semestre_id' => champ_entier('semestre_id') ?? 0,
        ] + $this->ordreEtActif();
        $erreurs = [];

        if ($id && !Matiere::trouver($id)) {
            abandonner(404);
        }
        if (!Semestre::trouver($d['semestre_id'])) {
            $erreurs['semestre_id'] = 'Choisissez le semestre (filière · niveau · semestre).';
        }
        if ($d['nom'] === '' || longueur($d['nom']) > 150) {
            $erreurs['nom'] = 'Le nom est obligatoire (150 caractères maximum).';
        } elseif (!isset($erreurs['semestre_id']) && Matiere::nomExiste($d['semestre_id'], $d['nom'], $id)) {
            $erreurs['nom'] = 'Cette matière existe déjà dans ce semestre.';
        }
        if (longueur($d['description']) > 2000) {
            $erreurs['description'] = 'La description ne doit pas dépasser 2000 caractères.';
        }
        $d['description'] = $d['description'] !== '' ? $d['description'] : null;

        return [$d, $erreurs];
    }

    private function supprimer(int $id): never
    {
        $matiere = Matiere::trouver($id) ?? abandonner(404);
        $nb = Matiere::nombrePublications($id);

        if ($nb > 0) {
            flash('erreur', 'Impossible de supprimer « ' . $matiere['nom'] . ' » : elle contient '
                . pluriel($nb, 'ressource', 'ressources') . '. Vous pouvez la désactiver pour la masquer.');
        } else {
            try {
                Matiere::supprimer($id);
                Log::ajouter('suppression', 'matiere', $id, $matiere['nom']);
                flash('succes', 'La matière « ' . $matiere['nom'] . ' » a été supprimée.');
            } catch (PDOException $e) {
                if (!$this->estErreurDeLien($e)) {
                    throw $e;
                }
                flash('erreur', 'Cette matière est encore utilisée et ne peut pas être supprimée.');
            }
        }
        rediriger('admin/matieres.php');
    }
}
