<?php
// SRH Administration - Entrée de l'administration
require dirname(__DIR__, 2) . '/app/bootstrap.php';
rediriger(Auth::utilisateur() ? 'admin/dashboard.php' : 'admin/login.php');
