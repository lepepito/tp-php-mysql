<?php
require 'includes/session.php';

// La déconnexion n'accepte que le bouton du site (POST + jeton CSRF)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}
verifier_csrf();

// session_unset() + session_destroy() + suppression du cookie (voir includes/session.php)
deconnecter();

header('Location: connexion.php?deconnecte=1');
