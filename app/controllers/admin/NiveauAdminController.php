<?php
/**
 * Gestion des niveaux : L1, L2, L3, Master 1, Master 2... (super administrateur).
 */
class NiveauAdminController extends AdminController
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
                $libelle = $donnees['nom'] . ' (' . Filiere::trouver($donnees['filiere_id'])['nom'] . ')';
                if ($id) {
                    Niveau::modifier($id, $donnees);
                    Log::ajouter('modification', 'niveau', $id, $libelle);
                    flash('succes', 'Le niveau ' . $libelle . ' a été modifié.');
                } else {
                    $id = Niveau::creer($donnees);
                    Log::ajouter('creation', 'niveau', $id, $libelle);
                    flash('succes', 'Le niveau ' . $libelle . ' a été ajouté. Ajoutez-lui maintenant ses semestres.');
                }
                rediriger('admin/niveaux.php');
            }
            $edition = $donnees + ['id' => $id];
        } elseif ($id = param_id('modifier')) {
            $edition = Niveau::trouver($id) ?? abandonner(404);
        }

        $filtreFiliere = param_id('filiere');

        $this->afficher('niveaux', 'Gestion des niveaux', [
            'niveaux'       => Niveau::tous($filtreFiliere),
            'filieres'      => Filiere::toutes(false),
            'filtreFiliere' => $filtreFiliere,
            'edition'       => $edition,
            'erreurs'       => $erreurs,
        ]);
    }

    private function valider(?int $id): array
    {
        $d = [
            'nom'        => champ('nom'),
            'filiere_id' => champ_entier('filiere_id') ?? 0,
        ] + $this->ordreEtActif();
        $erreurs = [];

        if ($id && !Niveau::trouver($id)) {
            abandonner(404);
        }
        if (!Filiere::trouver($d['filiere_id'])) {
            $erreurs['filiere_id'] = 'Choisissez une filière.';
        }
        if ($d['nom'] === '' || longueur($d['nom']) > 50) {
            $erreurs['nom'] = 'Le nom est obligatoire (50 caractères maximum), ex. L2, Master 1.';
        } elseif (!isset($erreurs['filiere_id']) && Niveau::nomExiste($d['filiere_id'], $d['nom'], $id)) {
            $erreurs['nom'] = 'Ce niveau existe déjà dans cette filière.';
        }

        return [$d, $erreurs];
    }

    private function supprimer(int $id): never
    {
        $niveau = Niveau::trouver($id) ?? abandonner(404);
        $nb = Niveau::nombreSemestres($id);
        $libelle = $niveau['nom'] . ' (' . $niveau['filiere_nom'] . ')';

        if ($nb > 0) {
            flash('erreur', 'Impossible de supprimer le niveau ' . $libelle . ' : il contient '
                . pluriel($nb, 'semestre', 'semestres') . '. Vous pouvez le désactiver pour le masquer.');
        } else {
            try {
                Niveau::supprimer($id);
                Log::ajouter('suppression', 'niveau', $id, $libelle);
                flash('succes', 'Le niveau ' . $libelle . ' a été supprimé.');
            } catch (PDOException $e) {
                if (!$this->estErreurDeLien($e)) {
                    throw $e;
                }
                flash('erreur', 'Ce niveau est encore utilisé et ne peut pas être supprimé.');
            }
        }
        rediriger('admin/niveaux.php');
    }
}
