<?php
session_start();
date_default_timezone_set('Africa/Casablanca');

const DOSSIER     = __DIR__ . '/../uploads/';   // dossier des fichiers, sur le serveur
const URL_DOSSIER = 'uploads/';                 // le même dossier, vu depuis le navigateur
const TAILLE_MAX  = 2 * 1024 * 1024;            // 2 Mo

// Extensions autorisées (liste blanche) et types MIME acceptés pour chacune.
// Le type MIME est lu dans le CONTENU du fichier (finfo), jamais dans ce qu'annonce le navigateur.
const TYPES_AUTORISES = [
    'jpg'  => ['image/jpeg'],
    'jpeg' => ['image/jpeg'],
    'png'  => ['image/png'],
    'gif'  => ['image/gif'],
    'webp' => ['image/webp'],
    'pdf'  => ['application/pdf'],
    'txt'  => ['text/plain'],
    'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip'],
];
const EXTENSIONS_IMAGES = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

// Forme des noms donnés par l'application : date-heure _ 8 caractères aléatoires _ nom d'origine nettoyé . extension
const MOTIF_NOM = '/^(\d{8}-\d{6})_[a-f0-9]{8}_([a-z0-9-]+)\.([a-z0-9]+)$/';

// Échappe un texte avant de l'afficher dans la page (protection XSS)
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

// Jeton CSRF : prouve que le formulaire envoyé vient bien de notre page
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

// Message « flash » : rangé en session, affiché une seule fois après la redirection
function flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function lire_flash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

// 1 572 864 → « 1,5 Mo »
function taille_lisible(int $octets): string
{
    if ($octets < 1024) {
        return $octets . ' o';
    }
    if ($octets < 1024 * 1024) {
        return number_format($octets / 1024, 0, ',', ' ') . ' Ko';
    }
    $mo = $octets / 1024 / 1024;
    return number_format($mo, floor($mo) == $mo ? 0 : 1, ',', ' ') . ' Mo';   // « 2 Mo », « 2,5 Mo »
}

// Message clair pour chaque code d'erreur d'envoi de PHP ($_FILES['fichier']['error'])
function message_erreur_envoi(int $code): string
{
    return match ($code) {
        UPLOAD_ERR_INI_SIZE   => 'Le fichier dépasse la limite du serveur (upload_max_filesize = ' . ini_get('upload_max_filesize') . ' dans php.ini).',
        UPLOAD_ERR_FORM_SIZE  => 'Le fichier dépasse la limite du formulaire : ' . taille_lisible(TAILLE_MAX) . ' maximum.',
        UPLOAD_ERR_PARTIAL    => 'Le fichier n\'a été reçu qu\'en partie : réessayez.',
        UPLOAD_ERR_NO_FILE    => 'Aucun fichier sélectionné.',
        UPLOAD_ERR_NO_TMP_DIR => 'Erreur du serveur : dossier temporaire introuvable.',
        UPLOAD_ERR_CANT_WRITE => 'Erreur du serveur : impossible d\'écrire le fichier sur le disque.',
        UPLOAD_ERR_EXTENSION  => 'Envoi bloqué par une extension PHP du serveur.',
        default               => 'Erreur d\'envoi inconnue (code ' . $code . ').',
    };
}

// « Rapport de TP été » → « rapport-de-tp-ete » : ni accents, ni espaces, ni caractères spéciaux
function nettoyer_nom(string $nom): string
{
    $nom = strtr(mb_strtolower($nom), [
        'à' => 'a', 'â' => 'a', 'ä' => 'a', 'é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e',
        'î' => 'i', 'ï' => 'i', 'ô' => 'o', 'ö' => 'o', 'ù' => 'u', 'û' => 'u', 'ü' => 'u', 'ç' => 'c',
    ]);
    $nom = trim(preg_replace('/[^a-z0-9]+/', '-', $nom), '-');
    return rtrim(substr($nom, 0, 40), '-') ?: 'fichier';
}

// Contrôle puis enregistrement d'un fichier reçu. Renvoie [réussi ?, message à afficher].
function enregistrer_fichier(array $fichier): array
{
    // 1. Code d'erreur donné par PHP
    if ($fichier['error'] !== UPLOAD_ERR_OK) {
        return [false, message_erreur_envoi($fichier['error'])];
    }

    // 2. Taille maximale
    if ($fichier['size'] > TAILLE_MAX) {
        return [false, 'Fichier trop lourd (' . taille_lisible($fichier['size']) . ') : ' . taille_lisible(TAILLE_MAX) . ' maximum.'];
    }

    // 3. Extension : uniquement celles de la liste blanche
    $extension = strtolower(pathinfo($fichier['name'], PATHINFO_EXTENSION));
    if (!isset(TYPES_AUTORISES[$extension])) {
        $formats = implode(', ', array_keys(TYPES_AUTORISES));
        return [false, ($extension === '' ? 'Fichier sans extension' : 'Extension .' . $extension . ' refusée')
                       . '. Formats acceptés : ' . $formats . '.'];
    }

    // 4. Type MIME réel, lu dans le contenu du fichier (le type annoncé par le navigateur peut être faux)
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($fichier['tmp_name']);
    if (!in_array($mime, TYPES_AUTORISES[$extension], true)) {
        return [false, 'Le contenu du fichier (' . $mime . ') ne correspond pas à son extension .' . $extension . '.'];
    }

    // 5. Une image doit en plus pouvoir être lue comme une image
    if (in_array($extension, EXTENSIONS_IMAGES, true) && getimagesize($fichier['tmp_name']) === false) {
        return [false, 'Ce fichier n\'est pas une image valide.'];
    }

    // 6. Nom unique : date + 8 caractères aléatoires + nom d'origine nettoyé → aucun écrasement possible
    $nouveauNom = date('Ymd-His') . '_' . bin2hex(random_bytes(4)) . '_'
                . nettoyer_nom(pathinfo($fichier['name'], PATHINFO_FILENAME)) . '.' . $extension;

    if (!is_dir(DOSSIER)) {
        mkdir(DOSSIER, 0755, true);
    }
    // move_uploaded_file vérifie aussi que le fichier vient bien d'un envoi HTTP
    if (!move_uploaded_file($fichier['tmp_name'], DOSSIER . $nouveauNom)) {
        return [false, 'Impossible d\'enregistrer le fichier sur le serveur.'];
    }

    return [true, 'Fichier « ' . $fichier['name'] . ' » envoyé et enregistré sous le nom ' . $nouveauNom . '.'];
}

// Fichiers du dossier, du plus récent au plus ancien (seuls ceux nommés par l'application)
function lister_fichiers(): array
{
    $chemins = glob(DOSSIER . '*') ?: [];
    rsort($chemins);   // les noms commencent par la date : tri inverse = plus récents d'abord

    $fichiers = [];
    foreach ($chemins as $chemin) {
        $nom = basename($chemin);
        if (!preg_match(MOTIF_NOM, $nom, $m)) {
            continue;
        }
        $fichiers[] = [
            'nom'       => $nom,                    // nom sur le serveur
            'affiche'   => $m[2] . '.' . $m[3],     // nom d'origine nettoyé
            'extension' => $m[3],
            'image'     => in_array($m[3], EXTENSIONS_IMAGES, true),
            'taille'    => filesize($chemin),
            'date'      => DateTime::createFromFormat('Ymd-His', $m[1]),
        ];
    }
    return $fichiers;
}
