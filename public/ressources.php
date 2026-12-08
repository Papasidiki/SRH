<?php
// SRH - Toutes les ressources publiées
require dirname(__DIR__) . '/app/bootstrap.php';
(new PublicController())->ressources();
