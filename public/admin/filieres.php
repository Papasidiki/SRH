<?php
// SRH Administration - Gestion des filières (super administrateur)
require dirname(__DIR__, 2) . '/app/bootstrap.php';
(new FiliereAdminController())->gerer();
