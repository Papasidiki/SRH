<section class="section">
    <div class="conteneur etroit">
        <div class="erreur-page">
            <span class="erreur-code"><?= (int) $code ?></span>
            <h1><?= e($titre) ?></h1>
            <p><?= e($message) ?></p>
            <div class="erreur-actions">
                <a class="btn btn-primaire" href="<?= url() ?>"><?= icone('accueil') ?> Retour à l'accueil</a>
                <a class="btn btn-secondaire" href="<?= url('recherche.php') ?>"><?= icone('recherche') ?> Rechercher</a>
            </div>
        </div>
    </div>
</section>
