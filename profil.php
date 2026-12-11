<?php
require 'includes/db.php';
require 'includes/session.php';
exiger_connexion();   // visiteur non connecté → renvoyé vers connexion.php

// Profil à jour, lu en base grâce à l'id gardé en session
$stmt = $pdo->prepare(
    'SELECT identifiant, prenom, nom, email, role, filiere, inscrit_le, derniere_connexion
     FROM utilisateurs WHERE id = :id'
);
$stmt->execute(['id' => $_SESSION['utilisateur']['id']]);
$profil = $stmt->fetch();

// Compte supprimé entre-temps : on ferme la session
if (!$profil) {
    deconnecter();
    header('Location: connexion.php');
    exit;
}

$titre = 'Mon profil';
require 'includes/header.php';
?>

<section class="carte profil">
    <div class="profil-entete">
        <span class="avatar avatar-grand"><?= e(initiales($profil['prenom'], $profil['nom'])) ?></span>
        <div>
            <h1><?= e($profil['prenom'] . ' ' . $profil['nom']) ?></h1>
            <span class="badge"><?= e($profil['role']) ?></span>
        </div>
    </div>

    <dl class="infos">
        <dt>Identifiant</dt>
        <dd><?= e($profil['identifiant']) ?></dd>

        <dt>E-mail</dt>
        <dd><?= e($profil['email']) ?></dd>

        <dt>Filière</dt>
        <dd><?= $profil['filiere'] ? e($profil['filiere']) : '<span class="discret">—</span>' ?></dd>

        <dt>Membre depuis</dt>
        <dd><?= date('d/m/Y', strtotime($profil['inscrit_le'])) ?></dd>

        <dt>Dernière connexion</dt>
        <dd><?= date('d/m/Y à H:i', strtotime($profil['derniere_connexion'])) ?></dd>
    </dl>
</section>

<?php require 'includes/footer.php'; ?>
