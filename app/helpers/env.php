<?php
/**
 * Lecture du fichier .env
 *
 * Le fichier .env contient des lignes CLE=valeur.
 * Les lignes vides et celles qui commencent par # sont ignorées.
 * Les valeurs peuvent être entourées de guillemets.
 */

function env_charger(string $chemin): void
{
    if (!is_file($chemin)) {
        return;
    }

    $lignes = file($chemin, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($lignes as $ligne) {
        $ligne = trim($ligne);

        if ($ligne === '' || str_starts_with($ligne, '#') || !str_contains($ligne, '=')) {
            continue;
        }

        [$cle, $valeur] = explode('=', $ligne, 2);
        $cle    = trim($cle);
        $valeur = trim($valeur);

        // Retire les guillemets autour de la valeur : "abc" ou 'abc'
        if (strlen($valeur) >= 2 && ($valeur[0] === '"' || $valeur[0] === "'") && $valeur[-1] === $valeur[0]) {
            $valeur = substr($valeur, 1, -1);
        }

        $_ENV[$cle] = $valeur;
    }
}

/**
 * Renvoie une valeur de configuration, ou $defaut si elle n'existe pas.
 * "true" / "false" sont convertis en booléens.
 */
function env(string $cle, mixed $defaut = null): mixed
{
    if (!array_key_exists($cle, $_ENV)) {
        return $defaut;
    }

    $valeur = $_ENV[$cle];

    return match (strtolower($valeur)) {
        'true'  => true,
        'false' => false,
        default => $valeur,
    };
}
