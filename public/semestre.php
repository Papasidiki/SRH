<?php
// SRH - Matières d'un semestre (?id=...)
require dirname(__DIR__) . '/app/bootstrap.php';
(new PublicController())->semestre();
