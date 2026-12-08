<?php
/**
 * Messages "flash" : affichés une seule fois, après une redirection.
 * Exemple : flash('succes', 'La matière a été ajoutée.'); rediriger('admin/matieres.php');
 */

function flash(string $type, string $message): void
{
    $_SESSION['_flash'][] = ['type' => $type, 'message' => $message];
}

/** Récupère puis efface les messages en attente. */
function flashs(): array
{
    $messages = $_SESSION['_flash'] ?? [];
    unset($_SESSION['_flash']);
    return $messages;
}
