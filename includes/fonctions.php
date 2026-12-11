<?php
session_start();
date_default_timezone_set('Africa/Casablanca');

// Filières proposées (liste blanche : aucune autre valeur n'est acceptée)
const FILIERES = [
    'Génie Informatique',
    'Génie Industriel',
    'Génie Électrique',
    'Génie Civil',
    'Génie des Procédés',
    'Génie Télécoms et Réseaux',
];

const AGE_MIN = 16;

// Robustesse du mot de passe : une longueur minimale + une expression régulière par critère
const MDP_LONGUEUR_MIN = 8;
const MDP_CRITERES = [
    '/[a-z]/'        => 'une minuscule',
    '/[A-Z]/'        => 'une majuscule',
    '/[0-9]/'        => 'un chiffre',
    '/[^a-zA-Z0-9]/' => 'un caractère spécial',
];

// Échappe un texte avant de l'afficher dans la page (protection XSS)
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

// Message d'erreur d'un champ, affiché juste sous ce champ (chaîne vide s'il n'y en a pas)
function erreur(array $erreurs, string $champ): string
{
    return isset($erreurs[$champ]) ? '<small class="erreur">' . e($erreurs[$champ]) . '</small>' : '';
}

// Jeton CSRF : prouve que le formulaire reçu a bien été envoyé depuis notre page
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

// Lit un champ texte du formulaire et l'assainit :
// - filter_input + FILTER_FLAG_STRIP_LOW supprime les caractères de contrôle (codes ASCII < 32) ;
// - les espaces répétés deviennent un seul espace, ceux du début et de la fin disparaissent.
// Un champ absent, envoyé sous forme de tableau ou mal encodé donne une chaîne vide.
function lire(string $champ): string
{
    $valeur = filter_input(INPUT_POST, $champ, FILTER_UNSAFE_RAW, FILTER_FLAG_STRIP_LOW);
    if (!is_string($valeur)) {
        return '';
    }
    return trim(preg_replace('/\s+/u', ' ', $valeur) ?? '');
}

// « el idrissi » ou « EL IDRISSI » → « El Idrissi ». Une casse mixte (« McDonald ») est gardée telle quelle.
function normaliser_nom(string $nom): string
{
    if ($nom === mb_strtolower($nom) || $nom === mb_strtoupper($nom)) {
        return mb_convert_case($nom, MB_CASE_TITLE, 'UTF-8');
    }
    return $nom;
}

// ['a', 'b', 'c'] → « a, b et c »
function liste_fr(array $elements): string
{
    $dernier = array_pop($elements);
    return $elements ? implode(', ', $elements) . ' et ' . $dernier : $dernier;
}

// +212612345678 → +212 6 12 34 56 78
function format_tel(string $tel): string
{
    return preg_replace('/^\+212(\d)(\d{2})(\d{2})(\d{2})(\d{2})$/', '+212 $1 $2 $3 $4 $5', $tel);
}

// Contrôle complet du formulaire.
// Renvoie [données assainies, erreurs indexées par nom de champ].
function valider_inscription(): array
{
    $d = [
        'nom'        => lire('nom'),
        'prenom'     => lire('prenom'),
        'email'      => mb_strtolower(lire('email')),
        'telephone'  => lire('telephone'),
        'naissance'  => lire('naissance'),
        'filiere'    => lire('filiere'),
        'site'       => lire('site'),
        // Case à cocher : « on » (ou 1, yes, true) → true ; case absente → false
        'conditions' => filter_input(INPUT_POST, 'conditions', FILTER_VALIDATE_BOOLEAN) === true,
    ];
    // Les mots de passe sont lus tels quels : aucun nettoyage, chaque caractère compte
    $mdp          = filter_input(INPUT_POST, 'mdp', FILTER_UNSAFE_RAW);
    $confirmation = filter_input(INPUT_POST, 'confirmation', FILTER_UNSAFE_RAW);
    $mdp          = is_string($mdp) ? $mdp : '';
    $confirmation = is_string($confirmation) ? $confirmation : '';

    $erreurs = [];

    // 1. Champs obligatoires
    foreach (['nom', 'prenom', 'email', 'naissance', 'filiere'] as $champ) {
        if ($d[$champ] === '') {
            $erreurs[$champ] = 'Ce champ est obligatoire.';
        }
    }
    if ($mdp === '') {
        $erreurs['mdp'] = 'Ce champ est obligatoire.';
    }
    if ($confirmation === '') {
        $erreurs['confirmation'] = 'Ce champ est obligatoire.';
    }
    if (!$d['conditions']) {
        $erreurs['conditions'] = 'Vous devez accepter les conditions d\'utilisation.';
    }

    // 2. Nom et prénom : lettres (accents compris), espaces, tirets, apostrophes ; 2 à 50 caractères
    foreach (['nom', 'prenom'] as $champ) {
        if (isset($erreurs[$champ])) {
            continue;
        }
        if (preg_match("/^\p{L}[\p{L}' -]{0,48}\p{L}$/u", $d[$champ])) {
            $d[$champ] = normaliser_nom($d[$champ]);
        } else {
            $erreurs[$champ] = 'Lettres, espaces, tirets et apostrophes uniquement (2 à 50 caractères).';
        }
    }

    // 3. E-mail : filtre de validation de PHP
    if (!isset($erreurs['email'])
        && (mb_strlen($d['email']) > 100 || !filter_var($d['email'], FILTER_VALIDATE_EMAIL))) {
        $erreurs['email'] = 'Adresse e-mail invalide (exemple : prenom.nom@domaine.com).';
    }

    // 4. Téléphone (facultatif) : numéro marocain, ramené à la forme +212XXXXXXXXX
    if ($d['telephone'] !== '') {
        $numero = preg_replace('/[\s.\-()]/', '', $d['telephone']);
        if (preg_match('/^(?:\+212|00212|0)([5-7]\d{8})$/', $numero, $m)) {
            $d['telephone'] = '+212' . $m[1];
        } else {
            $erreurs['telephone'] = 'Numéro marocain attendu, par exemple 06 12 34 56 78 ou +212 6 12 34 56 78.';
        }
    }

    // 5. Date de naissance : vraie date au format AAAA-MM-JJ, pas dans le futur, AGE_MIN ans minimum
    if (!isset($erreurs['naissance'])) {
        if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $d['naissance'], $m)
            || !checkdate((int) $m[2], (int) $m[3], (int) $m[1])) {
            $erreurs['naissance'] = 'Date invalide.';
        } else {
            $naissance  = new DateTime($d['naissance']);
            $aujourdhui = new DateTime('today');
            $age        = $naissance->diff($aujourdhui)->y;
            if ($naissance > $aujourdhui) {
                $erreurs['naissance'] = 'La date de naissance ne peut pas être dans le futur.';
            } elseif ($age < AGE_MIN) {
                $erreurs['naissance'] = 'Il faut avoir au moins ' . AGE_MIN . ' ans pour s\'inscrire.';
            } elseif ($age > 100) {
                $erreurs['naissance'] = 'Date de naissance peu plausible.';
            }
        }
    }

    // 6. Filière : uniquement une valeur de la liste (liste blanche)
    if (!isset($erreurs['filiere']) && !in_array($d['filiere'], FILIERES, true)) {
        $erreurs['filiere'] = 'Choisissez une filière dans la liste.';
    }

    // 7. Site web (facultatif) : URL valide, en http ou https uniquement (refuse « javascript: »…)
    if ($d['site'] !== ''
        && (mb_strlen($d['site']) > 200
            || !filter_var($d['site'], FILTER_VALIDATE_URL)
            || !preg_match('#^https?://#i', $d['site']))) {
        $erreurs['site'] = 'Adresse invalide : elle doit commencer par http:// ou https://.';
    }

    // 8. Robustesse du mot de passe : on liste précisément ce qui manque
    if (!isset($erreurs['mdp'])) {
        $manque = [];
        if (mb_strlen($mdp) < MDP_LONGUEUR_MIN) {
            $manque[] = MDP_LONGUEUR_MIN . ' caractères minimum';
        }
        foreach (MDP_CRITERES as $regex => $critere) {
            if (!preg_match($regex, $mdp)) {
                $manque[] = $critere;
            }
        }
        if ($manque) {
            $erreurs['mdp'] = 'Mot de passe trop faible, il lui manque : ' . liste_fr($manque) . '.';
        } elseif (mb_strlen($mdp) > 64) {
            $erreurs['mdp'] = '64 caractères maximum.';
        }
    }

    // 9. Confirmation identique au mot de passe
    if (!isset($erreurs['confirmation']) && !isset($erreurs['mdp']) && $confirmation !== $mdp) {
        $erreurs['confirmation'] = 'Les deux mots de passe ne correspondent pas.';
    }

    // Tout est valide : du mot de passe, on ne garde que son empreinte (jamais le texte en clair)
    if (!$erreurs) {
        $d['mdp_hache'] = password_hash($mdp, PASSWORD_DEFAULT);
    }

    return [$d, $erreurs];
}
