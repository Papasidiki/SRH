<?php
// SRH - Seule porte d'accès aux documents (?source=...&id=...)
require dirname(__DIR__) . '/app/bootstrap.php';
(new TelechargementController())->telecharger();
