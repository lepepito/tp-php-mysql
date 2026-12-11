<?php
require 'includes/db.php';
require 'includes/fonctions.php';

// Actualisation du fil : renvoie, en HTML, les messages plus récents que le dernier affiché
if (!isset($_SESSION['pseudo'])) {
    http_response_code(403);
    exit;
}

$apres = (int) ($_GET['apres'] ?? 0);

header('Cache-Control: no-store');
foreach (derniers_messages($pdo, $apres) as $message) {
    include 'includes/message.php';
}
