<?php
// SRH Administration - Tableau de bord
require dirname(__DIR__, 2) . '/app/bootstrap.php';
(new DashboardController())->index();
