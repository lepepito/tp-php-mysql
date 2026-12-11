<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titre) ?> · TP CRUD</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="barre">
    <a href="index.php" class="logo">Gestion des étudiants</a>
    <span class="etiquette">TP 01 · CRUD PHP / MySQL</span>
</header>
<main class="page">
<?php $flash = lire_flash(); ?>
<?php if ($flash): ?>
    <div class="alerte alerte-<?= e($flash['type']) ?>" role="status"><?= e($flash['message']) ?></div>
<?php endif; ?>
