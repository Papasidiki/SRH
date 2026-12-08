<?php
/**
 * Gestion des filières (super administrateur).
 */
class FiliereAdminController extends AdminController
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
                    Filiere::modifier($id, $donnees);
                    Log::ajouter('modification', 'filiere', $id, $donnees['nom']);
                    flash('succes', 'La filière « ' . $donnees['nom'] . ' » a été modifiée.');
                } else {
                    $id = Filiere::creer($donnees);
                    Log::ajouter('creation', 'filiere', $id, $donnees['nom']);
                    flash('succes', 'La filière « ' . $donnees['nom'] . ' » a été ajoutée.');
                }
                rediriger('admin/filieres.php');
            }
            $edition = $donnees + ['id' => $id];
        } elseif ($id = param_id('modifier')) {
            $edition = Filiere::trouver($id);
            if (!$edition) {
                abandonner(404);
            }
        }

        $this->afficher('filieres', 'Gestion des filières', [
            'filieres' => Filiere::toutes(false),
            'edition'  => $edition,
            'erreurs'  => $erreurs,
        ]);
    }

    private function valider(?int $id): array
    {
        $d = [
            'nom'         => champ('nom'),
            'description' => champ('description'),
            'icone'       => champ('icone'),
        ] + $this->ordreEtActif();
        $erreurs = [];

        if ($id && !Filiere::trouver($id)) {
            abandonner(404);
        }
        if ($d['nom'] === '' || longueur($d['nom']) > 150) {
            $erreurs['nom'] = 'Le nom est obligatoire (150 caractères maximum).';
        } elseif (Filiere::nomExiste($d['nom'], $id)) {
            $erreurs['nom'] = 'Une filière porte déjà ce nom.';
        }
        if (longueur($d['description']) > 1000) {
            $erreurs['description'] = 'La description ne doit pas dépasser 1000 caractères.';
        }
        if (!isset(ICONES_FILIERES[$d['icone']])) {
            $d['icone'] = 'dossier';
        }
        $d['description'] = $d['description'] !== '' ? $d['description'] : null;

        return [$d, $erreurs];
    }

    private function supprimer(int $id): never
    {
        $filiere = Filiere::trouver($id) ?? abandonner(404);
        $nb = Filiere::nombreNiveaux($id);

        if ($nb > 0) {
            flash('erreur', 'Impossible de supprimer « ' . $filiere['nom'] . ' » : elle contient '
                . pluriel($nb, 'niveau', 'niveaux') . '. Vous pouvez la désactiver pour la masquer aux étudiants.');
        } else {
            try {
                Filiere::supprimer($id);
                Log::ajouter('suppression', 'filiere', $id, $filiere['nom']);
                flash('succes', 'La filière « ' . $filiere['nom'] . ' » a été supprimée.');
            } catch (PDOException $e) {
                if (!$this->estErreurDeLien($e)) {
                    throw $e;
                }
                flash('erreur', 'Cette filière est encore utilisée et ne peut pas être supprimée.');
            }
        }
        rediriger('admin/filieres.php');
    }
}
