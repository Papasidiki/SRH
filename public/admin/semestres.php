<?php
// SRH Administration - Gestion des semestres (super administrateur)
require dirname(__DIR__, 2) . '/app/bootstrap.php';
(new SemestreAdminController())->gerer();
