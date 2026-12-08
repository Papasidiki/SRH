<?php
// SRH Administration - Gestion des comptes (super administrateur)
require dirname(__DIR__, 2) . '/app/bootstrap.php';
(new AdministrateurAdminController())->gerer();
