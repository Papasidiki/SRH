<?php
/** Gestion des administrateurs. Variables : $administrateurs, $edition, $erreurs, $admin */
$mdpTemporaire = $_SESSION['_mdp_temporaire'] ?? null;
unset($_SESSION['_mdp_temporaire']);
$modeEdition = !empty($edition['id']);
?>

<?php if ($mdpTemporaire): ?>
    <div class="panneau mdp-temporaire" role="status">
        <h2 class="panneau-titre"><?= icone('cle') ?> <?= e($mdpTemporaire['intro']) ?></h2>
        <p>Transmettez ces informations à <strong><?= e($mdpTemporaire['nom']) ?></strong> de façon sécurisée. <strong>Ce mot de passe ne sera plus jamais affiché.</strong> Il devra être changé à la première connexion.</p>
        <dl class="identifiants">
            <dt>Adresse de connexion</dt><dd><?= e((est_https() ? 'https://' : 'http://') . ($_SERVER['HTTP_HOST'] ?? 'localhost') . url('admin/login.php')) ?></dd>
            <dt>E-mail</dt><dd><?= e($mdpTemporaire['email']) ?></dd>
            <dt>Mot de passe temporaire</dt>
            <dd><code id="mdp-temp"><?= e($mdpTemporaire['mdp']) ?></code>
                <button type="button" class="btn btn-secondaire btn-sm" data-copier="mdp-temp">Copier</button></dd>
        </dl>
    </div>
<?php endif; ?>

<div class="colonnes colonnes-form">
    <section class="panneau">
        <div class="panneau-entete">
            <h2 class="panneau-titre"><?= icone('utilisateurs') ?> Administrateurs <span class="filtre-nombre"><?= count($administrateurs) ?></span></h2>
            <a class="btn btn-primaire btn-sm" href="<?= url('admin/administrateurs.php?nouveau=1') ?>#formulaire"><?= icone('plus') ?> Nouveau compte</a>
        </div>
        <div class="tableau-conteneur">
            <table class="tableau">
                <thead><tr><th>Nom</th><th>Rôle</th><th>Publications</th><th>Dernière connexion</th><th>Statut</th><th class="col-actions">Actions</th></tr></thead>
                <tbody>
                <?php foreach ($administrateurs as $a): $estMoi = (int) $a['id'] === (int) $admin['id']; ?>
                    <tr>
                        <td data-label="Nom">
                            <strong><?= e($a['prenom'] . ' ' . $a['nom']) ?></strong><?= $estMoi ? ' <span class="badge badge-neutre">Vous</span>' : '' ?>
                            <small class="cellule-aide"><?= e($a['email']) ?></small>
                        </td>
                        <td data-label="Rôle"><span class="badge <?= $a['role'] === 'super_admin' ? 'badge-super' : 'badge-neutre' ?>"><?= e(libelle_role($a['role'])) ?></span></td>
                        <td data-label="Publications"><?= (int) $a['nb_publications'] ?></td>
                        <td data-label="Dernière connexion"><?= $a['derniere_connexion'] ? e(date_heure_fr($a['derniere_connexion'])) : '<span class="cellule-aide">Jamais</span>' ?></td>
                        <td data-label="Statut">
                            <?= $a['actif'] ? '<span class="badge badge-succes">Actif</span>' : '<span class="badge badge-danger">Désactivé</span>' ?>
                            <?= $a['doit_changer_mdp'] ? '<small class="cellule-aide">Mot de passe temporaire</small>' : '' ?>
                        </td>
                        <td class="col-actions">
                            <a class="btn btn-secondaire btn-sm" href="<?= url('admin/administrateurs.php?modifier=' . $a['id']) ?>#formulaire"><?= icone('modifier') ?> Modifier</a>
                            <?php if (!$estMoi): ?>
                                <form method="post" class="en-ligne" data-confirmer="Générer un nouveau mot de passe temporaire pour <?= e($a['prenom'] . ' ' . $a['nom']) ?> ? L'ancien ne fonctionnera plus.">
                                    <?= csrf_champ() ?>
                                    <input type="hidden" name="action" value="reinitialiser">
                                    <input type="hidden" name="id" value="<?= (int) $a['id'] ?>">
                                    <button class="btn btn-secondaire btn-sm" type="submit" title="Réinitialiser le mot de passe"><?= icone('cle') ?><span class="visuellement-cache">Réinitialiser le mot de passe</span></button>
                                </form>
                                <form method="post" class="en-ligne" data-confirmer="<?= $a['actif'] ? 'Désactiver' : 'Réactiver' ?> le compte de <?= e($a['prenom'] . ' ' . $a['nom']) ?> ?">
                                    <?= csrf_champ() ?>
                                    <input type="hidden" name="action" value="basculer">
                                    <input type="hidden" name="id" value="<?= (int) $a['id'] ?>">
                                    <button class="btn <?= $a['actif'] ? 'btn-danger' : 'btn-secondaire' ?> btn-sm" type="submit"><?= icone('alimentation') ?> <?= $a['actif'] ? 'Désactiver' : 'Réactiver' ?></button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="panneau" id="formulaire">
        <?php if ($edition === null): ?>
            <h2 class="panneau-titre"><?= icone('bouclier') ?> Comptes administrateurs</h2>
            <ul class="liste-aide">
                <li><strong>Administrateur</strong> : publie, modifie et supprime les cours, exercices, annales et compétences.</li>
                <li><strong>Super administrateur</strong> : tous les droits, dont la structure (filières, niveaux, semestres, matières) et les comptes.</li>
                <li>Un mot de passe temporaire est généré à la création ; il doit être changé à la première connexion.</li>
                <li>Les comptes ne sont jamais supprimés : désactivez-les pour bloquer l'accès tout en conservant l'historique.</li>
            </ul>
            <a class="btn btn-primaire" href="<?= url('admin/administrateurs.php?nouveau=1') ?>#formulaire"><?= icone('plus') ?> Créer un compte</a>
        <?php else: ?>
            <h2 class="panneau-titre"><?= icone($modeEdition ? 'modifier' : 'plus') ?> <?= $modeEdition ? 'Modifier le compte' : 'Nouveau compte' ?></h2>
            <form method="post" action="<?= url('admin/administrateurs.php') ?>" novalidate>
                <?= csrf_champ() ?>
                <input type="hidden" name="action" value="enregistrer">
                <?php if ($modeEdition): ?><input type="hidden" name="id" value="<?= (int) $edition['id'] ?>"><?php endif; ?>

                <div class="champs-ligne">
                    <div class="champ">
                        <label for="prenom">Prénom <span class="requis">*</span></label>
                        <input id="prenom" name="prenom" required maxlength="100" value="<?= e($edition['prenom'] ?? '') ?>"<?= aria_invalide($erreurs, 'prenom') ?>>
                        <?= erreur_champ($erreurs, 'prenom') ?>
                    </div>
                    <div class="champ">
                        <label for="nom">Nom <span class="requis">*</span></label>
                        <input id="nom" name="nom" required maxlength="100" value="<?= e($edition['nom'] ?? '') ?>"<?= aria_invalide($erreurs, 'nom') ?>>
                        <?= erreur_champ($erreurs, 'nom') ?>
                    </div>
                </div>
                <div class="champ">
                    <label for="email">Adresse e-mail <span class="requis">*</span></label>
                    <input id="email" name="email" type="email" required maxlength="190" value="<?= e($edition['email'] ?? '') ?>"<?= aria_invalide($erreurs, 'email') ?>>
                    <?= erreur_champ($erreurs, 'email') ?>
                </div>
                <div class="champ">
                    <label for="role">Rôle <span class="requis">*</span></label>
                    <select id="role" name="role"<?= aria_invalide($erreurs, 'role') ?>>
                        <option value="admin"<?= selectionne($edition['role'] ?? 'admin', 'admin') ?>>Administrateur (contenus pédagogiques)</option>
                        <option value="super_admin"<?= selectionne($edition['role'] ?? '', 'super_admin') ?>>Super administrateur (tous les droits)</option>
                    </select>
                    <?= erreur_champ($erreurs, 'role') ?>
                </div>
                <?php if (!$modeEdition): ?>
                    <p class="champ-aide"><?= icone('info') ?> Un mot de passe temporaire sera généré et affiché une seule fois après la création.</p>
                <?php endif; ?>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primaire"><?= icone('valider') ?> <?= $modeEdition ? 'Enregistrer' : 'Créer le compte' ?></button>
                    <a class="btn btn-secondaire" href="<?= url('admin/administrateurs.php') ?>">Annuler</a>
                </div>
            </form>
        <?php endif; ?>
    </section>
</div>
