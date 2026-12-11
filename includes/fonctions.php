<?php
session_start();
date_default_timezone_set('Africa/Casablanca');

// Durée de validité d'un défi : au-delà, il faut en générer un nouveau
const CAPTCHA_DUREE = 300; // secondes

// Caractères possibles du code. On écarte ceux qui se confondent à l'œil :
// 0/O, 1/l/I, et les lettres qui ont la même forme en majuscule et en minuscule (c/C, s/S, x/X…)
const CAPTCHA_CARACTERES = 'ABDEFGHJLMNQRTYabdefghmnqrty23456789';
const CAPTCHA_LONGUEUR = 5;

// Textes affichés selon le type de défi
const CAPTCHA_TYPES = [
    'code'   => ['bouton' => 'Code',   'libelle' => 'Recopiez le code',   'aide' => 'Majuscules et minuscules comptent.'],
    'calcul' => ['bouton' => 'Calcul', 'libelle' => 'Résultat du calcul', 'aide' => 'Écrivez le résultat en chiffres.'],
];

// Échappe un texte avant de l'afficher dans la page (protection XSS)
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

// Message d'erreur d'un champ (chaîne vide s'il n'y en a pas)
function erreur(array $erreurs, string $champ): string
{
    return isset($erreurs[$champ]) ? '<small class="erreur">' . e($erreurs[$champ]) . '</small>' : '';
}

// Génère un nouveau défi aléatoire et le range en session.
// Renvoie le texte à dessiner : le navigateur ne reçoit jamais la réponse, seulement une image.
function nouveau_defi(string $type): string
{
    if ($type === 'calcul') {
        $operation = ['+', '−', '×'][random_int(0, 2)];
        switch ($operation) {
            case '+':
                $a = random_int(1, 20);
                $b = random_int(1, 20);
                $resultat = $a + $b;
                break;
            case '−':
                $a = random_int(10, 30);
                $b = random_int(1, $a);      // le résultat n'est jamais négatif
                $resultat = $a - $b;
                break;
            default: // ×
                $a = random_int(2, 9);
                $b = random_int(2, 9);
                $resultat = $a * $b;
        }
        $question = "$a $operation $b = ?";
        $reponse  = (string) $resultat;
    } else {
        $type = 'code';
        $question = '';
        for ($i = 0; $i < CAPTCHA_LONGUEUR; $i++) {
            $question .= CAPTCHA_CARACTERES[random_int(0, strlen(CAPTCHA_CARACTERES) - 1)];
        }
        $reponse = $question;
    }

    $_SESSION['captcha'] = [
        'type'     => $type,
        'question' => $question,
        'reponse'  => $reponse,
        'cree_le'  => time(),
    ];
    return $question;
}

// Vérifie la réponse saisie. Le défi est supprimé dans tous les cas :
// réussi ou raté, il ne sert qu'une fois (impossible de réessayer le même code).
// Renvoie null si la réponse est bonne, sinon le message d'erreur à afficher.
function verifier_defi(string $saisie): ?string
{
    $defi = $_SESSION['captcha'] ?? null;
    unset($_SESSION['captcha']);

    if ($defi === null) {
        return 'Vérification manquante : rechargez la page pour obtenir un défi.';
    }
    if (time() - $defi['cree_le'] > CAPTCHA_DUREE) {
        return 'Ce défi a expiré. Un nouveau vient d\'être généré.';
    }
    // Comparaison stricte : sensible à la casse, aucun arrondi.
    // hash_equals compare comme ===, mais en temps constant.
    if (!hash_equals($defi['reponse'], trim($saisie))) {
        return $defi['type'] === 'calcul'
            ? 'Résultat incorrect. Un nouveau calcul vient d\'être généré.'
            : 'Code incorrect (attention aux majuscules et minuscules). Un nouveau code vient d\'être généré.';
    }
    return null;
}
