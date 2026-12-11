<?php
session_start();
date_default_timezone_set('Africa/Casablanca');

const NB_MESSAGES    = 30;    // seuls les N messages les plus récents sont affichés
const MAX_CARACTERES = 500;   // longueur maximale d'un message
const DELAI_ENVOI    = 1.0;   // anti-flood : secondes minimum entre deux messages

// Échappe un texte avant de l'afficher dans la page (protection XSS)
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

// Jeton CSRF : prouve que le message vient bien du formulaire du salon
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

// Les N derniers messages dont l'id est supérieur à $apres, remis dans l'ordre chronologique.
// $apres = 0 : historique récent ; sinon : seulement les messages pas encore affichés.
function derniers_messages(PDO $pdo, int $apres = 0): array
{
    // La sous-requête prend les N plus récents (ORDER BY id DESC LIMIT N),
    // la requête principale les remet du plus ancien au plus récent.
    $stmt = $pdo->prepare(
        'SELECT * FROM (
             SELECT id, pseudo, contenu, envoye_le
             FROM messages
             WHERE id > :apres
             ORDER BY id DESC
             LIMIT :n
         ) AS derniers
         ORDER BY id'
    );
    $stmt->bindValue(':apres', $apres, PDO::PARAM_INT);
    $stmt->bindValue(':n', NB_MESSAGES, PDO::PARAM_INT);   // LIMIT n'accepte qu'un entier
    $stmt->execute();
    return $stmt->fetchAll();
}

// Heure d'un message : « 14:32 » s'il date d'aujourd'hui, sinon « 10/12 14:32 »
function heure(string $date): string
{
    $t = strtotime($date);
    return date('Y-m-d', $t) === date('Y-m-d') ? date('H:i', $t) : date('d/m H:i', $t);
}

// Couleur propre à chaque pseudo (teinte de 0 à 359) : même pseudo, même couleur
function teinte(string $pseudo): int
{
    return crc32($pseudo) % 360;
}
