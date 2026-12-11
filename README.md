# TP 06 — Upload de fichiers

Interface pour téléverser et gérer des images et des documents sur le serveur : contrôles stricts à l'envoi, renommage unique, galerie avec aperçu, téléchargement et suppression.

![La galerie des fichiers envoyés](assets/capture.png)

## Lancer le projet

1. Copier le dossier dans `htdocs/` (XAMPP) ou `www/` (WAMP), puis démarrer **Apache** (MySQL n'est pas nécessaire).
2. Ouvrir `http://localhost/<nom-du-dossier>/`. Les fichiers sont rangés dans `uploads/`.

Le type des fichiers est lu avec l'extension **fileinfo** de PHP. Si la page affiche un avertissement : dans `php.ini`, retirer le `;` devant `extension=fileinfo`, puis redémarrer Apache.

## Contrôles à l'envoi

| Contrôle | Réalisation |
|----------|-------------|
| Extension | liste blanche : jpg, jpeg, png, gif, webp, pdf, txt, docx (le SVG est refusé : il peut contenir du JavaScript) |
| Type MIME | lu dans le contenu du fichier avec `finfo`, jamais dans `$_FILES['fichier']['type']` (que le navigateur peut falsifier) ; il doit correspondre à l'extension |
| Image | `getimagesize()` doit pouvoir la lire |
| Taille | 2 Mo maximum : champ `MAX_FILE_SIZE` + contrôle en PHP |
| Codes d'erreur | chaque code `UPLOAD_ERR_*` a son propre message, ainsi que le dépassement de `post_max_size` |

## Gestion des fichiers

- **Renommage unique** : date + 8 caractères aléatoires + nom d'origine nettoyé (ex. `20261211-173804_456620b8_montagnes.jpg`). Aucun écrasement possible, et une double extension comme `photo.php.png` ne garde pas le `.php`.
- **Galerie** : aperçu des images, icône pour les documents, lien de téléchargement avec le nom d'origine.
- **Suppression** : bouton avec confirmation (POST + jeton CSRF). Seul un nom ayant la forme donnée par l'application est accepté : impossible de viser un autre fichier du serveur avec `../`.
- `uploads/.htaccess` : aucun script ne peut s'exécuter dans ce dossier, et son contenu n'est pas listé.

## Structure

```
├── index.php                formulaire d'envoi + galerie
├── supprimer.php            suppression d'un fichier
├── includes/fonctions.php   contrôles, renommage, messages d'erreur, liste des fichiers
├── assets/                  style.css, script.js (fichier choisi, confirmation)
└── uploads/                 fichiers envoyés (+ .htaccess de sécurité)
```
