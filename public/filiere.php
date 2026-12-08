<?php
// SRH - Choix du niveau d'une filière (?id=...)
require dirname(__DIR__) . '/app/bootstrap.php';
(new PublicController())->filiere();
