<?php
// Démarrage de la session, avec des options de sécurité :
// - cookie_httponly : le cookie de session est invisible pour JavaScript (plus dur à voler par XSS)
// - cookie_samesite : le cookie n'est pas envoyé depuis les autres sites (protège du CSRF)
// - use_strict_mode : PHP refuse un identifiant de session qu'il n'a pas créé lui-même
session_start([
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    'use_strict_mode' => true,
]);
date_default_timezone_set('Africa/Casablanca');

const DUREE_INACTIVITE = 600;                          // déconnexion automatique après 10 min sans activité
const PAGES_MEMBRE     = ['espace.php', 'profil.php'];   // pages réservées aux membres connectés

// Échappe un texte avant de l'afficher dans la page (protection XSS)
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

// Jeton CSRF : prouve que le formulaire envoyé vient bien de nos pages
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function verifier_csrf(): void
{
    if (!hash_equals(csrf_token(), $_POST['csrf'] ?? '')) {
        http_response_code(400);
        exit('Requête refusée : jeton CSRF invalide.');
    }
}

function est_connecte(): bool
{
    return isset($_SESSION['utilisateur']);
}

// À appeler tout en haut de chaque page privée.
// Visiteur non connecté → page de connexion, qui le renverra ici une fois connecté.
function exiger_connexion(): void
{
    if (!est_connecte()) {
        header('Location: connexion.php?retour=' . basename($_SERVER['SCRIPT_NAME']));
        exit;
    }
    // Trop longtemps sans activité : la session est fermée
    if (time() - $_SESSION['derniere_activite'] > DUREE_INACTIVITE) {
        deconnecter();
        header('Location: connexion.php?expire=1');
        exit;
    }
    $_SESSION['derniere_activite'] = time();
}

// Déconnexion complète : variables, session côté serveur et cookie côté navigateur
function deconnecter(): void
{
    session_unset();     // 1. vide toutes les variables de $_SESSION
    session_destroy();   // 2. supprime la session côté serveur (son fichier)

    // 3. efface le cookie de session dans le navigateur
    $cookie = session_get_cookie_params();
    setcookie(session_name(), '', [
        'expires'  => time() - 3600,
        'path'     => $cookie['path'],
        'domain'   => $cookie['domain'],
        'secure'   => $cookie['secure'],
        'httponly' => $cookie['httponly'],
        'samesite' => $cookie['samesite'],
    ]);
}

// Initiales pour l'avatar : « Salma El Idrissi » → « SE »
function initiales(string $prenom, string $nom): string
{
    return mb_strtoupper(mb_substr($prenom, 0, 1) . mb_substr($nom, 0, 1));
}

// Durée lisible depuis un horodatage : « il y a 3 min »
function depuis(int $horodatage): string
{
    $minutes = intdiv(time() - $horodatage, 60);
    return $minutes < 1 ? 'à l\'instant' : 'il y a ' . $minutes . ' min';
}
