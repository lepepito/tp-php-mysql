<?php
require 'includes/db.php';
require 'includes/fonctions.php';

// DELETE : uniquement en POST (un simple lien GET pourrait être déclenché sans le vouloir)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}
verifier_csrf();

$id = (int) ($_POST['id'] ?? 0);

// On lit le nom avant de supprimer, pour le message de confirmation
$stmt = $pdo->prepare('SELECT prenom, nom FROM etudiants WHERE id = :id');
$stmt->execute(['id' => $id]);
$etudiant = $stmt->fetch();

if ($etudiant) {
    $stmt = $pdo->prepare('DELETE FROM etudiants WHERE id = :id');
    $stmt->execute(['id' => $id]);
    flash('succes', "La fiche de {$etudiant['prenom']} {$etudiant['nom']} a été supprimée.");
} else {
    flash('erreur', 'Étudiant introuvable (déjà supprimé ?).');
}

header('Location: index.php');
exit;
