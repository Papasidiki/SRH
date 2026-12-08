<?php
/**
 * Outil de migration de la base de données (LIGNE DE COMMANDE UNIQUEMENT).
 *
 * Depuis le dossier C:\xampp\htdocs\SRC :
 *   C:\xampp\php\php.exe database\migrate.php --statut      liste les migrations et leur état
 *   C:\xampp\php\php.exe database\migrate.php               applique les migrations manquantes
 *   C:\xampp\php\php.exe database\migrate.php --db=src_verif_sauvegarde
 *        applique les migrations sur une COPIE de test (nom commençant par src_verif_)
 *
 * Chaque migration n'est exécutée qu'une seule fois : son nom est enregistré
 * dans la table `migrations`. En cas d'erreur, l'outil s'arrête immédiatement.
 *
 * IMPORTANT : faites toujours une sauvegarde (mysqldump) avant de lancer les migrations.
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require dirname(__DIR__) . '/app/helpers/env.php';
require dirname(__DIR__) . '/app/services/Database.php';
env_charger(dirname(__DIR__) . '/.env');

// --- Lecture des options ---
$options   = getopt('', ['db:', 'statut']);
$baseCible = $options['db'] ?? null;
$statut    = isset($options['statut']);

if ($baseCible !== null && !preg_match('/^src_verif_[a-z0-9_]+$/', $baseCible)) {
    fwrite(STDERR, "Refusé : --db n'accepte qu'une base de test dont le nom commence par src_verif_\n");
    exit(1);
}

try {
    $pdo = Database::connexion($baseCible);
} catch (PDOException $e) {
    fwrite(STDERR, "Connexion impossible : " . $e->getMessage() . "\n");
    exit(1);
}

$nomBase = $pdo->query('SELECT DATABASE()')->fetchColumn();
echo "Base ciblée : {$nomBase}\n\n";

// --- Migrations déjà appliquées ---
$tableExiste = (bool) $pdo->query("SHOW TABLES LIKE 'migrations'")->fetchColumn();
$appliquees  = $tableExiste
    ? $pdo->query('SELECT nom FROM migrations')->fetchAll(PDO::FETCH_COLUMN)
    : [];

$fichiers = glob(__DIR__ . '/migrations/*.sql');
sort($fichiers);

if ($statut) {
    foreach ($fichiers as $fichier) {
        $nom = basename($fichier);
        echo (in_array($nom, $appliquees, true) ? '[appliquée] ' : '[en attente] ') . $nom . "\n";
    }
    exit(0);
}

$nbAppliquees = 0;

foreach ($fichiers as $fichier) {
    $nom = basename($fichier);

    if (in_array($nom, $appliquees, true)) {
        echo "-- déjà appliquée : {$nom}\n";
        continue;
    }

    echo ">> {$nom} ... ";

    // Retire les commentaires "--" puis découpe en instructions sur les ";" de fin de ligne
    $sql = preg_replace('/^\s*--.*$/m', '', file_get_contents($fichier));
    $instructions = array_filter(array_map('trim', preg_split('/;\s*$/m', $sql)));

    try {
        foreach ($instructions as $instruction) {
            $pdo->exec($instruction);
        }
        $stmt = $pdo->prepare('INSERT INTO migrations (nom) VALUES (?)');
        $stmt->execute([$nom]);
        $nbAppliquees++;
        echo "OK\n";
    } catch (PDOException $e) {
        echo "ÉCHEC\n";
        fwrite(STDERR, "\nErreur dans {$nom} :\n" . $e->getMessage() . "\n");
        fwrite(STDERR, "Instruction concernée :\n" . ($instruction ?? '') . "\n");
        fwrite(STDERR, "\nArrêt. Aucune migration suivante n'a été exécutée.\n");
        exit(1);
    }
}

echo "\nTerminé : {$nbAppliquees} migration(s) appliquée(s).\n";
