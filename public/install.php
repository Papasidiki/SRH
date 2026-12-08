<?php
// SRH - Création du premier super administrateur (désactivée après usage)
require dirname(__DIR__) . '/app/bootstrap.php';
(new InstallController())->installer();
