<?php
require 'includes/db.php';
require 'includes/fonctions.php';

// Publication d'un message : uniquement en POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: salon.php');
    exit;
}

$contenu = trim($_POST['contenu'] ?? '');
$erreur  = null;

if (!isset($_SESSION['pseudo'])) {
    $erreur = 'Choisissez d\'abord un pseudonyme.';
} elseif (!hash_equals(csrf_token(), $_POST['csrf'] ?? '')) {
    $erreur = 'Session expirée : rechargez la page.';
} elseif ($contenu === '' || mb_strlen($contenu) > MAX_CARACTERES) {
    $erreur = 'Un message contient de 1 à ' . MAX_CARACTERES . ' caractères.';
} elseif (microtime(true) - ($_SESSION['dernier_envoi'] ?? 0) < DELAI_ENVOI) {
    $erreur = 'Doucement ! Attendez une seconde entre deux messages.';
}

if ($erreur === null) {
    // L'heure d'envoi est ajoutée par MySQL (colonne envoye_le, DEFAULT CURRENT_TIMESTAMP)
    $stmt = $pdo->prepare('INSERT INTO messages (pseudo, contenu) VALUES (:pseudo, :contenu)');
    $stmt->execute(['pseudo' => $_SESSION['pseudo'], 'contenu' => $contenu]);
    $_SESSION['dernier_envoi'] = microtime(true);
}

// Envoi par JavaScript (fetch) : réponse JSON. Envoi classique (sans JS) : retour au salon.
if (str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')) {
    http_response_code($erreur === null ? 201 : 400);
    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode($erreur === null ? ['ok' => true] : ['erreur' => $erreur], JSON_UNESCAPED_UNICODE);
} else {
    if ($erreur !== null) {
        $_SESSION['erreur'] = $erreur;
    }
    header('Location: salon.php');
}
