# TP 01 — CRUD PHP / MySQL

Gestion d'étudiants : ajout, liste avec recherche et tri, modification et suppression.
Toutes les requêtes passent par **PDO** et des **requêtes préparées**.

![Liste des étudiants](assets/capture.png)

## Lancer le projet

1. Copier le dossier dans `htdocs/` (XAMPP) ou `www/` (WAMP), puis démarrer **Apache** et **MySQL**.
2. phpMyAdmin → onglet **Importer** → `database.sql` : crée la base `tp_crud` avec 8 étudiants de test.
3. Ouvrir `http://localhost/<nom-du-dossier>/`.

Identifiants MySQL : `includes/config.php` (par défaut `root`, sans mot de passe).

## Fonctionnalités

| Opération | Page | Requêtes |
|-----------|------|----------|
| **Create** | `ajouter.php` : formulaire, puis message de confirmation sur la liste | `INSERT` |
| **Read** | `index.php` : tableau, barre de recherche, tri en cliquant sur une colonne | `SELECT … LIKE … ORDER BY` |
| **Update** | `modifier.php` : formulaire pré-rempli | `SELECT … WHERE id`, puis `UPDATE` |
| **Delete** | `supprimer.php` : après confirmation dans une boîte de dialogue | `SELECT`, puis `DELETE` |

## Sécurité

- **Requêtes préparées** partout : pas d'injection SQL. `ORDER BY` ne pouvant pas être préparé, les colonnes de tri acceptées sont limitées à une liste blanche.
- **`htmlspecialchars`** sur tout ce qui est affiché : pas d'injection HTML/JavaScript (XSS).
- **Jeton CSRF** sur les formulaires POST ; la suppression n'est possible qu'en POST.
- **Validation côté serveur** : champs obligatoires, format de l'e-mail, moyenne entre 0 et 20, e-mail unique (contrainte `UNIQUE` en base).

## Structure

```
├── index.php            liste, recherche, tri
├── ajouter.php          ajout
├── modifier.php         modification
├── supprimer.php        suppression
├── includes/
│   ├── config.php       paramètres MySQL
│   ├── db.php           connexion PDO
│   ├── fonctions.php    échappement, messages, CSRF, validation, tri
│   ├── formulaire.php   champs communs à l'ajout et à la modification
│   ├── header.php
│   └── footer.php
├── assets/              style.css, script.js (boîte de confirmation)
└── database.sql         création de la base + données de test
```
