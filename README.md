# TP 04 — Formulaire d'inscription

Formulaire d'inscription complet : chaque champ est contrôlé et assaini côté serveur, les erreurs s'affichent sous les champs concernés, et un récapitulatif sécurisé s'affiche une fois l'inscription validée.

![Formulaire avec des erreurs ciblées et les valeurs valides conservées](assets/capture.png)

## Lancer le projet

1. Copier le dossier dans `htdocs/` (XAMPP) ou `www/` (WAMP), puis démarrer **Apache** (MySQL n'est pas nécessaire).
2. Ouvrir `http://localhost/<nom-du-dossier>/`.

## Contrôles côté serveur

| Champ | Règle | Outil |
|-------|-------|-------|
| Nom, prénom * | lettres (accents compris), espaces, tirets, apostrophes ; 2 à 50 caractères | `preg_match` |
| E-mail * | adresse valide, 100 caractères maximum | `filter_var(…, FILTER_VALIDATE_EMAIL)` |
| Téléphone | numéro marocain : 06…, 07…, 05… ou +212… | `preg_match` |
| Date de naissance * | vraie date, pas dans le futur, 16 ans minimum | `preg_match` + `checkdate` |
| Filière * | une valeur de la liste uniquement | `in_array` (liste blanche) |
| Site web | URL valide en http ou https (refuse `javascript:`) | `filter_var(…, FILTER_VALIDATE_URL)` + `preg_match` |
| Mot de passe * | 8 caractères minimum, une minuscule, une majuscule, un chiffre, un caractère spécial | une expression `preg_match` par critère |
| Confirmation * | identique au mot de passe | |
| Conditions * | case cochée | `filter_input(…, FILTER_VALIDATE_BOOLEAN)` |

Le formulaire porte l'attribut `novalidate` : le navigateur ne bloque rien, toute la vérification est faite (et visible) côté serveur.

## Assainissement

- Les champs texte sont lus avec `filter_input(INPUT_POST, …, FILTER_UNSAFE_RAW, FILTER_FLAG_STRIP_LOW)` : les caractères de contrôle sont supprimés, et un champ envoyé sous forme de tableau est traité comme vide.
- Espaces superflus retirés, e-mail mis en minuscules, nom tout en minuscules ou en majuscules remis en forme (« el idrissi » → « El Idrissi »), téléphone ramené à `+212XXXXXXXXX`.
- Les mots de passe ne sont ni modifiés ni réaffichés : seule leur empreinte `password_hash()` est gardée.

## Erreurs et récapitulatif

- Chaque message d'erreur s'affiche sous son champ ; un compteur en haut résume le nombre de champs à corriger et le curseur se place dans le premier.
- En cas d'erreur partielle, les valeurs valides sont conservées et les champs invalides sont vidés.
- Une fois l'envoi validé : redirection vers `recapitulatif.php`, où chaque donnée est affichée avec `htmlspecialchars()` (protection XSS).

## Structure

```
├── index.php                formulaire, contrôle, assainissement
├── recapitulatif.php        récapitulatif sécurisé
├── includes/fonctions.php   règles de validation, lecture assainie, échappement, CSRF
├── includes/                header.php, footer.php
└── assets/                  style.css, script.js (critères du mot de passe en direct)
```
