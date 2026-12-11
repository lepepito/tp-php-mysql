# TP 02 — CAPTCHA PHP

Formulaire de contact protégé par un CAPTCHA fait maison : le message n'est traité que si la vérification anti-robot est réussie.

![Formulaire de contact avec le CAPTCHA](assets/capture.png)

## Lancer le projet

1. Copier le dossier dans `htdocs/` (XAMPP) ou `www/` (WAMP), puis démarrer **Apache** (MySQL n'est pas nécessaire).
2. Ouvrir `http://localhost/<nom-du-dossier>/`.

L'image est dessinée avec l'extension **GD** de PHP. Si la page affiche un avertissement : dans `php.ini`, retirer le `;` devant `extension=gd`, puis redémarrer Apache.

## Fonctionnement

| Exigence | Réalisation |
|----------|-------------|
| Génération aléatoire | `random_int` : code de 5 caractères (sans les caractères ambigus comme 0/O ou 1/l) ou calcul (`+`, `−`, `×`), au choix |
| Stockage en `$_SESSION` | la réponse reste sur le serveur ; le navigateur ne reçoit qu'une image PNG (`captcha.php`), brouillée : bruit, angles, tailles et couleurs aléatoires |
| Rafraîchissement | bouton ↻ : recharge l'image, donc un nouveau défi, sans recharger la page ni perdre la saisie |
| Vérification stricte | avant tout traitement du formulaire, avec `hash_equals` : sensible à la casse pour le code, résultat exact pour le calcul |
| Échec | message d'erreur + nouveau défi : un défi ne sert qu'une fois (pas de second essai) et expire après 5 minutes |

## Un robot est bloqué

Un script qui envoie le formulaire directement, sans afficher l'image, n'a aucun défi en session :

```bash
curl -d "nom=Bot&email=bot@example.com&message=Spam+spam+spam&captcha=AB3de" http://localhost/<nom-du-dossier>/
```

La page répond « Vérification manquante » et le message n'est pas traité. (Sous PowerShell, écrire `curl.exe`.)

## Structure

```
├── index.php                formulaire, vérification, traitement
├── captcha.php              crée le défi et dessine l'image (GD)
├── includes/fonctions.php   génération, vérification, échappement
└── assets/                  style.css, script.js (↻ et choix code/calcul), police DejaVu (libre)
```
