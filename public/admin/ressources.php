<?php
// SRH Administration - Cours, exercices, annales et compétences (?categorie=...)
require dirname(__DIR__, 2) . '/app/bootstrap.php';
(new PublicationAdminController())->gerer();
