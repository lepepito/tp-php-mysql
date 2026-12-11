<?php $page = basename($_SERVER['SCRIPT_NAME']); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titre) ?> · TP Session</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="barre">
    <a href="index.php" class="logo">Espace membre</a>

    <?php if (est_connecte()): ?>
        <?php $u = $_SESSION['utilisateur']; ?>
        <nav class="menu">
            <a href="espace.php" <?= $page === 'espace.php' ? 'aria-current="page"' : '' ?>>Accueil</a>
            <a href="profil.php" <?= $page === 'profil.php' ? 'aria-current="page"' : '' ?>>Mon profil</a>
            <span class="moi">
                <span class="avatar"><?= e(initiales($u['prenom'], $u['nom'])) ?></span>
                <?= e($u['prenom'] . ' ' . $u['nom']) ?>
            </span>
            <!-- Déconnexion en POST avec jeton CSRF : un simple lien pourrait être déclenché par un autre site -->
            <form method="post" action="deconnexion.php">
                <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
                <button class="btn btn-petit">Se déconnecter</button>
            </form>
        </nav>
    <?php else: ?>
        <span class="etiquette">TP 05 · Sessions PHP</span>
    <?php endif; ?>
</header>
<main class="page">
