<?php /** Connexion. Variables : $erreur, $email */ ?>
<div class="auth-carte">
    <h1>Espace administrateur</h1>
    <p class="auth-intro">Connectez-vous pour gérer les contenus de la plateforme.</p>

    <?php if ($erreur): ?>
        <div class="alerte alerte-erreur" role="alert"><?= icone('alerte') ?><span><?= e($erreur) ?></span></div>
    <?php endif; ?>

    <form method="post" action="<?= url('admin/login.php') ?>">
        <?= csrf_champ() ?>
        <div class="champ">
            <label for="email">Adresse e-mail</label>
            <input id="email" name="email" type="email" required maxlength="190" autocomplete="username" value="<?= e($email) ?>" autofocus>
        </div>
        <div class="champ">
            <label for="mot_de_passe">Mot de passe</label>
            <div class="champ-mdp">
                <input id="mot_de_passe" name="mot_de_passe" type="password" required autocomplete="current-password">
                <button type="button" class="champ-mdp-bouton" data-afficher-mdp="mot_de_passe" aria-label="Afficher le mot de passe"><?= icone('oeil') ?></button>
            </div>
        </div>
        <button type="submit" class="btn btn-primaire btn-bloc"><?= icone('cle') ?> Se connecter</button>
    </form>
    <p class="auth-note">Mot de passe oublié ? Contactez le super administrateur de la plateforme.</p>
</div>
