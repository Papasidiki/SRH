<?php
// SRH Administration - Gestion des matières (super administrateur)
require dirname(__DIR__, 2) . '/app/bootstrap.php';
(new MatiereAdminController())->gerer();
