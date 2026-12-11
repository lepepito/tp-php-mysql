<?php
require 'includes/fonctions.php';

// Suppression uniquement en POST, avec le jeton CSRF
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}
verifier_csrf();

$nom = $_POST['fichier'] ?? '';

// Le nom doit avoir exactement la forme donnée par l'application :
// aucun « ../ » ni chemin possible, donc impossible de supprimer un autre fichier du serveur
if (is_string($nom) && preg_match(MOTIF_NOM, $nom, $m) && is_file(DOSSIER . $nom)) {
    unlink(DOSSIER . $nom);
    flash('succes', 'Fichier « ' . $m[2] . '.' . $m[3] . ' » supprimé du serveur.');
} else {
    flash('erreur', 'Fichier introuvable : rien n\'a été supprimé.');
}

header('Location: index.php');
