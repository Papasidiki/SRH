<?php
// SRH - Choix du semestre d'un niveau (?id=...)
require dirname(__DIR__) . '/app/bootstrap.php';
(new PublicController())->niveau();
