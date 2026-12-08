<?php
// SRH Administration - Connexion
require dirname(__DIR__, 2) . '/app/bootstrap.php';
(new AuthController())->connexion();
