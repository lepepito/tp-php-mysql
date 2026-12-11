# TP 03 — Chat PHP / MySQL

Mini-messagerie instantanée : plusieurs utilisateurs discutent en direct dans un salon commun.

![Le salon de discussion](assets/capture.png)

## Lancer le projet

1. Copier le dossier dans `htdocs/` (XAMPP) ou `www/` (WAMP), puis démarrer **Apache** et **MySQL**.
2. phpMyAdmin → onglet **Importer** → `database.sql` : crée la base `tp_chat` avec quelques messages d'exemple.
3. Ouvrir `http://localhost/<nom-du-dossier>/`. Pour discuter à plusieurs sur le même PC : un deuxième navigateur, ou une fenêtre de navigation privée.

Identifiants MySQL : `includes/config.php` (par défaut `root`, sans mot de passe).

## Fonctionnement

| Exigence | Réalisation |
|----------|-------------|
| Pseudonyme avant d'écrire | `index.php` : 2 à 20 caractères, gardé dans `$_SESSION` ; sans pseudo, pas d'accès au salon ni d'envoi possible |
| Publication instantanée | le message part en **POST** vers `envoyer.php` (avec `fetch`, sans recharger la page) et il est enregistré par une requête préparée |
| Horodatage automatique | colonne `envoye_le DEFAULT CURRENT_TIMESTAMP` : c'est MySQL qui date chaque message |
| N derniers messages, dans l'ordre | sous-requête `ORDER BY id DESC LIMIT 30`, puis remise dans l'ordre chronologique |
| Actualisation automatique ou manuelle | toutes les 2 s (case à cocher) ou avec le bouton « Actualiser » ; `messages.php?apres=<id>` ne renvoie que les messages pas encore affichés |

Sans JavaScript, le salon reste utilisable : le formulaire s'envoie normalement et « Actualiser » recharge la page.

## Sécurité

- Requêtes préparées pour l'insertion et la lecture (le `LIMIT` est lié comme entier avec `PDO::PARAM_INT`).
- `htmlspecialchars` sur les pseudos et les messages : pas d'injection HTML/JavaScript (XSS).
- Jeton CSRF sur l'envoi, et anti-flood : une seconde minimum entre deux messages.

## Structure

```
├── index.php         choix du pseudonyme
├── salon.php         le salon : historique + zone de saisie
├── envoyer.php       publication d'un message (POST)
├── messages.php      nouveaux messages, pour l'actualisation
├── quitter.php       changer de pseudonyme
├── includes/         config, connexion PDO, fonctions, affichage d'un message, en-tête et pied de page
├── assets/           style.css, chat.js (envoi + actualisation)
└── database.sql      création de la base + messages d'exemple
```
