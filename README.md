# TP 05 — Sessions PHP : espace membre

Système d'authentification complet : connexion avec un mot de passe haché, pages privées protégées, profil personnalisé et déconnexion qui détruit la session.

![L'espace membre et le contenu de $_SESSION](assets/capture.png)

## Lancer le projet

1. Copier le dossier dans `htdocs/` (XAMPP) ou `www/` (WAMP), puis démarrer **Apache** et **MySQL**.
2. phpMyAdmin → onglet **Importer** → `database.sql` : crée la base `tp_session` avec deux comptes de test.
3. Ouvrir `http://localhost/<nom-du-dossier>/`.

Comptes de test : `salma` / `Salma2026!` (étudiante) et `youssef` / `Youssef2026!` (administrateur).
Identifiants MySQL : `includes/config.php` (par défaut `root`, sans mot de passe).

## Fonctionnement

| Exigence | Réalisation |
|----------|-------------|
| Connexion avec mot de passe haché | `connexion.php` : requête préparée sur l'identifiant, puis `password_verify()` contre l'empreinte `password_hash()` stockée en base ; en cas d'erreur, un message volontairement vague |
| Redirection des non-connectés | `exiger_connexion()` en haut de chaque page privée renvoie vers `connexion.php`, qui ramène ensuite à la page demandée |
| Profil et nom personnalisés | « Bonjour Salma », nom et avatar dans le menu, profil lu en base, contenu de `$_SESSION` affiché |
| Déconnexion | bouton (POST + jeton CSRF) : `session_unset()`, `session_destroy()` et suppression du cookie de session |

## Sécurité

- `session_start()` avec un cookie `HttpOnly` et `SameSite=Lax`, et `use_strict_mode` (PHP refuse un identifiant de session qu'il n'a pas créé).
- `session_regenerate_id(true)` à la connexion, contre la fixation de session.
- Déconnexion automatique après 10 minutes d'inactivité.
- Après la connexion, retour uniquement vers une page de l'espace membre : jamais vers un autre site.

## Structure

```
├── index.php               renvoie vers l'espace membre ou la connexion
├── connexion.php           formulaire de connexion
├── espace.php              accueil de l'espace membre (privé)
├── profil.php              profil de l'utilisateur (privé)
├── deconnexion.php         fin de session
├── includes/session.php    démarrage sécurisé, exiger_connexion(), deconnecter()
├── includes/               config, connexion PDO, en-tête, pied de page
├── assets/style.css
└── database.sql            table utilisateurs + comptes de test
```
