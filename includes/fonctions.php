<?php
session_start();

// Filières proposées dans la liste déroulante du formulaire
const FILIERES = [
    'Génie Informatique',
    'Génie Industriel',
    'Génie Électrique',
    'Génie Civil',
    'Génie des Procédés',
    'Génie Télécoms et Réseaux',
];

// Échappe un texte avant de l'afficher dans la page (protection contre le XSS)
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

// Message « flash » : enregistré en session, affiché une seule fois sur la page suivante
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

// Jeton CSRF : prouve que le formulaire reçu a bien été envoyé depuis une page de l'application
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

// Nettoie et valide les champs envoyés par le formulaire.
// Renvoie [données nettoyées, erreurs] ; les erreurs sont indexées par nom de champ.
function valider_etudiant(array $post): array
{
    $donnees = [
        'nom'     => trim($post['nom'] ?? ''),
        'prenom'  => trim($post['prenom'] ?? ''),
        'email'   => trim($post['email'] ?? ''),
        'filiere' => $post['filiere'] ?? '',
        'moyenne' => str_replace(',', '.', trim($post['moyenne'] ?? '')),
    ];
    $erreurs = [];

    if ($donnees['nom'] === '' || mb_strlen($donnees['nom']) > 50) {
        $erreurs['nom'] = 'Le nom est obligatoire (50 caractères max).';
    }
    if ($donnees['prenom'] === '' || mb_strlen($donnees['prenom']) > 50) {
        $erreurs['prenom'] = 'Le prénom est obligatoire (50 caractères max).';
    }
    if (!filter_var($donnees['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($donnees['email']) > 100) {
        $erreurs['email'] = 'Adresse e-mail invalide.';
    }
    if (!in_array($donnees['filiere'], FILIERES, true)) {
        $erreurs['filiere'] = 'Choisis une filière dans la liste.';
    }
    if ($donnees['moyenne'] === '') {
        $donnees['moyenne'] = null;   // champ facultatif : NULL en base
    } elseif (!is_numeric($donnees['moyenne']) || $donnees['moyenne'] < 0 || $donnees['moyenne'] > 20) {
        $erreurs['moyenne'] = 'La moyenne doit être un nombre entre 0 et 20.';
    }

    return [$donnees, $erreurs];
}

// Message d'erreur d'un champ du formulaire (chaîne vide s'il n'y en a pas)
function erreur(array $erreurs, string $champ): string
{
    return isset($erreurs[$champ]) ? '<small class="erreur">' . e($erreurs[$champ]) . '</small>' : '';
}

// En-tête de colonne cliquable : 1er clic = tri croissant, 2e clic = décroissant
function lien_tri(string $colonne, string $libelle, string $tri, string $sens, string $q): string
{
    $actif = ($colonne === $tri);
    $url = '?' . http_build_query([
        'q'    => $q,
        'tri'  => $colonne,
        'sens' => ($actif && $sens === 'asc') ? 'desc' : 'asc',
    ]);
    $fleche = $actif ? ($sens === 'asc' ? ' ▲' : ' ▼') : '';

    return '<a href="' . e($url) . '">' . e($libelle) . $fleche . '</a>';
}
