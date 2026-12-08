<?php
// SRH - Moteur de recherche (?q=...)
require dirname(__DIR__) . '/app/bootstrap.php';
(new RechercheController())->index();
