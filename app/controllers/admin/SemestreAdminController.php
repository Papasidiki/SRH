<?php
/**
 * Gestion des semestres (super administrateur).
 */
class SemestreAdminController extends AdminController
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
                $niveau  = Niveau::trouver($donnees['niveau_id']);
                $libelle = $donnees['nom'] . ' (' . $niveau['filiere_nom'] . ' · ' . $niveau['nom'] . ')';
                if ($id) {
                    Semestre::modifier($id, $donnees);
                    Log::ajouter('modification', 'semestre', $id, $libelle);
                    flash('succes', 'Le semestre ' . $libelle . ' a été modifié.');
                } else {
                    $id = Semestre::creer($donnees);
                    Log::ajouter('creation', 'semestre', $id, $libelle);
                    flash('succes', 'Le semestre ' . $libelle . ' a été ajouté.');
                }
                rediriger('admin/semestres.php');
            }
            $edition = $donnees + ['id' => $id];
        } elseif ($id = param_id('modifier')) {
            $edition = Semestre::trouver($id) ?? abandonner(404);
        }

        $filtreFiliere = param_id('filiere');

        $this->afficher('semestres', 'Gestion des semestres', [
            'semestres'     => Semestre::tous($filtreFiliere),
            'niveaux'       => Niveau::tous(),
            'filieres'      => Filiere::toutes(false),
            'filtreFiliere' => $filtreFiliere,
            'edition'       => $edition,
            'erreurs'       => $erreurs,
        ]);
    }

    private function valider(?int $id): array
    {
        $d = [
            'nom'       => champ('nom'),
            'niveau_id' => champ_entier('niveau_id') ?? 0,
        ] + $this->ordreEtActif();
        $erreurs = [];

        if ($id && !Semestre::trouver($id)) {
            abandonner(404);
        }
        if (!Niveau::trouver($d['niveau_id'])) {
            $erreurs['niveau_id'] = 'Choisissez un niveau.';
        }
        if ($d['nom'] === '' || longueur($d['nom']) > 50) {
            $erreurs['nom'] = 'Le nom est obligatoire (50 caractères maximum), ex. Semestre 3.';
        } elseif (!isset($erreurs['niveau_id']) && Semestre::nomExiste($d['niveau_id'], $d['nom'], $id)) {
            $erreurs['nom'] = 'Ce semestre existe déjà pour ce niveau.';
        }

        return [$d, $erreurs];
    }

    private function supprimer(int $id): never
    {
        $semestre = Semestre::trouver($id) ?? abandonner(404);
        $nb = Semestre::nombreMatieres($id);
        $libelle = $semestre['nom'] . ' (' . $semestre['filiere_nom'] . ' · ' . $semestre['niveau_nom'] . ')';

        if ($nb > 0) {
            flash('erreur', 'Impossible de supprimer le ' . $libelle . ' : il contient '
                . pluriel($nb, 'matière', 'matières') . '. Vous pouvez le désactiver pour le masquer.');
        } else {
            try {
                Semestre::supprimer($id);
                Log::ajouter('suppression', 'semestre', $id, $libelle);
                flash('succes', 'Le semestre ' . $libelle . ' a été supprimé.');
            } catch (PDOException $e) {
                if (!$this->estErreurDeLien($e)) {
                    throw $e;
                }
                flash('erreur', 'Ce semestre est encore utilisé et ne peut pas être supprimé.');
            }
        }
        rediriger('admin/semestres.php');
    }
}
