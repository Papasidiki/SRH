<?php
/** Installation : création du premier super administrateur. Variables : $erreurs, $saisie */
$erreur = fn (string $champ): string => isset($erreurs[$champ])
    ? '<p class="champ-erreur" id="err-' . $champ . '">' . e($erreurs[$champ]) . '</p>' : '';
$invalide = fn (string $champ): string => isset($erreurs[$champ])
    ? ' aria-invalid="true" aria-describedby="err-' . $champ . '"' : '';
?>
<div class="auth-carte auth-carte-large">
    <h1>Installation de SRH</h1>
    <p class="auth-intro">Créez le compte <strong>super administrateur</strong>. Cette page sera définitivement désactivée après la création du compte.</p>

    <?php if ($erreurs): ?>
        <div class="alerte alerte-erreur" role="alert"><?= icone('alerte') ?><span>Veuillez corriger les erreurs indiquées.</span></div>
    <?php endif; ?>

    <form method="post" novalidate>
        <?= csrf_champ() ?>

        <div class="champ">
            <label for="jeton">Jeton d'installation</label>
            <input id="jeton" name="jeton" type="password" required autocomplete="off"<?= $invalide('jeton') ?>>
            <p class="champ-aide">Valeur de <code>INSTALL_TOKEN</code> dans le fichier <code>.env</code>.</p>
            <?= $erreur('jeton') ?>
        </div>

        <div class="champs-ligne">
            <div class="champ">
                <label for="prenom">Prénom</label>
                <input id="prenom" name="prenom" required maxlength="100" value="<?= e($saisie['prenom']) ?>"<?= $invalide('prenom') ?>>
                <?= $erreur('prenom') ?>
            </div>
            <div class="champ">
                <label for="nom">Nom</label>
                <input id="nom" name="nom" required maxlength="100" value="<?= e($saisie['nom']) ?>"<?= $invalide('nom') ?>>
                <?= $erreur('nom') ?>
            </div>
        </div>

        <div class="champ">
            <label for="email">Adresse e-mail</label>
            <input id="email" name="email" type="email" required maxlength="190" autocomplete="username" value="<?= e($saisie['email']) ?>"<?= $invalide('email') ?>>
            <?= $erreur('email') ?>
        </div>

        <div class="champ">
            <label for="mot_de_passe">Mot de passe</label>
            <input id="mot_de_passe" name="mot_de_passe" type="password" required minlength="10" autocomplete="new-password"<?= $invalide('mot_de_passe') ?>>
            <p class="champ-aide">Au moins 10 caractères, avec au moins une lettre et un chiffre.</p>
            <?= $erreur('mot_de_passe') ?>
        </div>

        <div class="champ">
            <label for="confirmation">Confirmation du mot de passe</label>
            <input id="confirmation" name="confirmation" type="password" required autocomplete="new-password"<?= $invalide('confirmation') ?>>
            <?= $erreur('confirmation') ?>
        </div>

        <button type="submit" class="btn btn-primaire btn-bloc"><?= icone('bouclier') ?> Créer le super administrateur</button>
    </form>
</div>
