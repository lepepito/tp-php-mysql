<?php
require 'includes/session.php';
exiger_connexion();   // visiteur non connecté → renvoyé vers connexion.php

$u = $_SESSION['utilisateur'];
$salutation = (int) date('G') < 18 ? 'Bonjour' : 'Bonsoir';

// Copie de $_SESSION pour l'affichage pédagogique, avec le jeton CSRF masqué
$session = $_SESSION;
if (isset($session['csrf'])) {
    $session['csrf'] = substr($session['csrf'], 0, 8) . '…';
}

$titre = 'Espace membre';
require 'includes/header.php';
?>

<h1><?= $salutation ?> <?= e($u['prenom']) ?> 👋</h1>
<p class="sous-titre">Bienvenue dans votre espace membre, réservé aux utilisateurs connectés.</p>

<div class="colonnes">
    <section class="carte">
        <h2>Votre session</h2>
        <dl class="infos">
            <dt>Connecté en tant que</dt>
            <dd><?= e($u['identifiant']) ?> <span class="badge"><?= e($u['role']) ?></span></dd>

            <dt>Connecté depuis</dt>
            <dd><?= date('H:i', $_SESSION['connecte_le']) ?> <span class="discret">(<?= depuis($_SESSION['connecte_le']) ?>)</span></dd>

            <dt>Connexion précédente</dt>
            <dd>
                <?= $_SESSION['connexion_precedente']
                    ? date('d/m/Y à H:i', strtotime($_SESSION['connexion_precedente']))
                    : 'C\'est votre première connexion' ?>
            </dd>

            <dt>Identifiant de session</dt>
            <dd><code><?= e(substr(session_id(), 0, 10)) ?>…</code> <span class="discret">(changé à chaque connexion)</span></dd>

            <dt>Déconnexion automatique</dt>
            <dd>après <?= DUREE_INACTIVITE / 60 ?> min sans activité</dd>
        </dl>
    </section>

    <section class="carte">
        <h2>Contenu de <code>$_SESSION</code></h2>
        <pre><?= e(print_r($session, true)) ?></pre>
    </section>
</div>

<?php require 'includes/footer.php'; ?>
