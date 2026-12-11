<?php
require 'includes/fonctions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($_POST) && empty($_FILES) && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
        // Envoi plus gros que post_max_size : PHP vide alors entièrement $_POST et $_FILES
        flash('erreur', 'Envoi trop volumineux : il dépasse la limite du serveur (post_max_size = ' . ini_get('post_max_size') . ' dans php.ini).');
    } else {
        verifier_csrf();
        $fichier = $_FILES['fichier'] ?? null;

        // Champ absent, ou envoyé sous forme de liste (fichier[]) : on ne traite qu'un fichier à la fois
        if (!is_array($fichier) || !is_int($fichier['error'] ?? null)) {
            flash('erreur', message_erreur_envoi(UPLOAD_ERR_NO_FILE));
        } else {
            [$reussi, $message] = enregistrer_fichier($fichier);
            flash($reussi ? 'succes' : 'erreur', $message);
        }
    }
    // Redirection après l'envoi : un F5 ne renverra pas le fichier
    header('Location: index.php');
    exit;
}

$fichiers = lister_fichiers();
$tailleTotale = array_sum(array_column($fichiers, 'taille'));
$flash = lire_flash();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mes fichiers · TP Upload</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="barre">
    <a href="index.php" class="logo">Mes fichiers</a>
    <span class="etiquette">TP 06 · Upload PHP</span>
</header>

<main class="page">
<?php if (!class_exists('finfo')): ?>
    <div class="alerte alerte-erreur">
        L'extension <strong>fileinfo</strong> de PHP n'est pas activée : le type des fichiers ne peut pas être vérifié.
        Dans <code>php.ini</code>, retirez le <code>;</code> devant <code>extension=fileinfo</code>, puis redémarrez Apache.
    </div>
<?php endif; ?>

<?php if ($flash): ?>
    <div class="alerte alerte-<?= e($flash['type']) ?>" role="status"><?= e($flash['message']) ?></div>
<?php endif; ?>

<h1>Téléverser un fichier</h1>
<p class="sous-titre">
    Images (JPG, PNG, GIF, WEBP) ou documents (PDF, TXT, DOCX) · <?= taille_lisible(TAILLE_MAX) ?> maximum.
</p>

<!-- enctype="multipart/form-data" : indispensable pour envoyer le contenu d'un fichier -->
<form method="post" enctype="multipart/form-data" class="carte envoi">
    <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
    <!-- MAX_FILE_SIZE, placé avant le champ fichier : PHP refuse tout fichier plus lourd (code UPLOAD_ERR_FORM_SIZE) -->
    <input type="hidden" name="MAX_FILE_SIZE" value="<?= TAILLE_MAX ?>">

    <label class="zone-depot">
        <input type="file" name="fichier" id="fichier" required
               accept=".<?= implode(',.', array_keys(TYPES_AUTORISES)) ?>">
        <span class="zone-titre"><strong>Choisissez un fichier</strong> ou glissez-le ici</span>
        <span class="zone-detail" id="choix">Aucun fichier sélectionné</span>
    </label>
    <button class="btn btn-primaire">Envoyer</button>
</form>

<div class="entete-galerie">
    <h2>Fichiers sur le serveur</h2>
    <span class="discret"><?= count($fichiers) ?> fichier<?= count($fichiers) > 1 ? 's' : '' ?> · <?= taille_lisible($tailleTotale) ?></span>
</div>

<?php if (!$fichiers): ?>
    <p class="carte vide">Aucun fichier pour l'instant : envoyez le premier !</p>
<?php else: ?>
    <ul class="galerie">
        <?php foreach ($fichiers as $f): ?>
            <?php $url = URL_DOSSIER . rawurlencode($f['nom']); ?>
            <li class="fichier">
                <a class="apercu" href="<?= $url ?>" target="_blank" rel="noopener">
                    <?php if ($f['image']): ?>
                        <img src="<?= $url ?>" alt="<?= e($f['affiche']) ?>" loading="lazy">
                    <?php else: ?>
                        <span class="icone icone-<?= e($f['extension']) ?>"><?= e(strtoupper($f['extension'])) ?></span>
                    <?php endif; ?>
                </a>
                <div class="details">
                    <strong><?= e($f['affiche']) ?></strong>
                    <span class="discret"><?= taille_lisible($f['taille']) ?> · <?= $f['date']->format('d/m/Y H:i') ?></span>
                    <code title="Nom unique sur le serveur"><?= e($f['nom']) ?></code>
                </div>
                <div class="actions">
                    <a class="btn btn-petit" href="<?= $url ?>" download="<?= e($f['affiche']) ?>">Télécharger</a>
                    <form method="post" action="supprimer.php" class="form-suppression" data-nom="<?= e($f['affiche']) ?>">
                        <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
                        <input type="hidden" name="fichier" value="<?= e($f['nom']) ?>">
                        <button class="btn btn-petit btn-danger">Supprimer</button>
                    </form>
                </div>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
</main>

<script src="assets/script.js"></script>
</body>
</html>
