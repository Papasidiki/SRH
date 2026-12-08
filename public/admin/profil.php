<?php
// SRH Administration - Mon profil et mot de passe
require dirname(__DIR__, 2) . '/app/bootstrap.php';
(new ProfilController())->gerer();
