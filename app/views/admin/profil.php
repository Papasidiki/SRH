<?php /** Mon profil. Variables : $admin, $erreurs, $obligatoire */ ?>
<div class="colonnes colonnes-form">
    <section class="panneau">
        <h2 class="panneau-titre"><?= icone('utilisateur') ?> Mon compte</h2>
        <dl class="identifiants">
            <dt>Nom</dt><dd><?= e($admin['prenom'] . ' ' . $admin['nom']) ?></dd>
            <dt>E-mail</dt><dd><?= e($admin['email']) ?></dd>
            <dt>Rôle</dt><dd><?= e(libelle_role($admin['role'])) ?></dd>
            <dt>Compte créé le</dt><dd><?= e(date_fr($admin['date_creation'])) ?></dd>
            <dt>Dernière connexion</dt><dd><?= $admin['derniere_connexion'] ? e(date_heure_fr($admin['derniere_connexion'])) : '—' ?></dd>
        </dl>
        <p class="champ-aide">Pour modifier votre nom ou votre e-mail, contactez un super administrateur<?= $admin['role'] === 'super_admin' ? ' ou utilisez « Gestion des administrateurs »' : '' ?>.</p>
    </section>

    <section class="panneau" id="formulaire">
        <h2 class="panneau-titre"><?= icone('cle') ?> Changer mon mot de passe</h2>
        <?php if ($obligatoire): ?>
            <div class="alerte alerte-info"><?= icone('info') ?><span>Vous utilisez un mot de passe temporaire. Choisissez votre propre mot de passe pour accéder au tableau de bord.</span></div>
        <?php endif; ?>
        <form method="post" action="<?= url('admin/profil.php') ?>" novalidate>
            <?= csrf_champ() ?>
            <div class="champ">
                <label for="actuel">Mot de passe actuel<?= $obligatoire ? ' (temporaire)' : '' ?></label>
                <input id="actuel" name="actuel" type="password" required autocomplete="current-password"<?= aria_invalide($erreurs, 'actuel') ?>>
                <?= erreur_champ($erreurs, 'actuel') ?>
            </div>
            <div class="champ">
                <label for="nouveau">Nouveau mot de passe</label>
                <input id="nouveau" name="nouveau" type="password" required minlength="10" autocomplete="new-password"<?= aria_invalide($erreurs, 'nouveau') ?>>
                <p class="champ-aide">Au moins 10 caractères, avec au moins une lettre et un chiffre.</p>
                <?= erreur_champ($erreurs, 'nouveau') ?>
            </div>
            <div class="champ">
                <label for="confirmation">Confirmation</label>
                <input id="confirmation" name="confirmation" type="password" required autocomplete="new-password"<?= aria_invalide($erreurs, 'confirmation') ?>>
                <?= erreur_champ($erreurs, 'confirmation') ?>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primaire"><?= icone('valider') ?> Changer le mot de passe</button>
            </div>
        </form>
    </section>
</div>
