<?php
// SRH Administration - Déconnexion (POST)
require dirname(__DIR__, 2) . '/app/bootstrap.php';
(new AuthController())->deconnexion();
