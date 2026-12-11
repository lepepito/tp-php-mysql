<?php
require 'includes/fonctions.php';

$donnees = ['nom' => '', 'email' => '', 'message' => ''];
$erreurs = [];
// Type du défi en cours (code ou calcul), conservé d'un affichage à l'autre
$type = $_SESSION['captcha']['type'] ?? 'code';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $donnees = [
        'nom'     => trim($_POST['nom'] ?? ''),
        'email'   => trim($_POST['email'] ?? ''),
        'message' => trim($_POST['message'] ?? ''),
    ];

    // 1. Vérification anti-robot AVANT tout traitement du formulaire
    $erreurCaptcha = verifier_defi($_POST['captcha'] ?? '');

    if ($erreurCaptcha !== null) {
        $erreurs['captcha'] = $erreurCaptcha;
    } else {
        // 2. Validation des champs
        if ($donnees['nom'] === '') {
            $erreurs['nom'] = 'Le nom est obligatoire.';
        }
        if (!filter_var($donnees['email'], FILTER_VALIDATE_EMAIL)) {
            $erreurs['email'] = 'Adresse e-mail invalide.';
        }
        if (mb_strlen($donnees['message']) < 10) {
            $erreurs['message'] = 'Le message doit contenir au moins 10 caractères.';
        }

        // 3. Traitement (ici : on garde le message pour l'afficher), puis redirection
        if (!$erreurs) {
            $_SESSION['envoi'] = $donnees + ['date' => date('d/m/Y à H:i')];
            header('Location: index.php');
            exit;
        }
    }
}

// Message traité, affiché une seule fois après la redirection
$envoi = $_SESSION['envoi'] ?? null;
unset($_SESSION['envoi']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contact · TP CAPTCHA</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="barre">
    <a href="index.php" class="logo">Formulaire de contact</a>
    <span class="etiquette">TP 02 · CAPTCHA PHP</span>
</header>

<main class="page">
<?php if (!function_exists('imagettftext')): ?>
    <div class="alerte alerte-erreur">
        L'extension <strong>GD</strong> de PHP n'est pas activée : l'image du CAPTCHA ne peut pas s'afficher.
        Dans <code>php.ini</code>, retirez le <code>;</code> devant <code>extension=gd</code>, puis redémarrez Apache.
    </div>
<?php endif; ?>

<?php if ($envoi): ?>
    <div class="alerte alerte-succes" role="status">
        Vérification anti-robot réussie : votre message a bien été envoyé.
    </div>
    <section class="carte">
        <h2>Récapitulatif</h2>
        <dl class="recap">
            <dt>Nom</dt>     <dd><?= e($envoi['nom']) ?></dd>
            <dt>E-mail</dt>  <dd><?= e($envoi['email']) ?></dd>
            <dt>Message</dt> <dd><?= nl2br(e($envoi['message'])) ?></dd>
            <dt>Reçu le</dt> <dd><?= e($envoi['date']) ?></dd>
        </dl>
        <div class="actions-form">
            <a href="index.php" class="btn btn-primaire">Envoyer un autre message</a>
        </div>
    </section>
<?php else: ?>
    <h1>Nous contacter</h1>
    <p class="sous-titre">Le message n'est traité qu'après la vérification anti-robot.</p>

    <form method="post" class="carte">
        <div class="grille">
            <label>
                <span>Nom</span>
                <input type="text" name="nom" value="<?= e($donnees['nom']) ?>" maxlength="50" required>
                <?= erreur($erreurs, 'nom') ?>
            </label>
            <label>
                <span>E-mail</span>
                <input type="email" name="email" value="<?= e($donnees['email']) ?>" maxlength="100" required>
                <?= erreur($erreurs, 'email') ?>
            </label>
            <label class="large">
                <span>Message</span>
                <textarea name="message" rows="5" required><?= e($donnees['message']) ?></textarea>
                <?= erreur($erreurs, 'message') ?>
            </label>
        </div>

        <fieldset class="captcha">
            <legend>Vérification anti-robot</legend>

            <div class="captcha-defi">
                <img src="captcha.php?type=<?= e($type) ?>" id="captcha-image" width="240" height="80" alt="Image de vérification">
                <button type="button" class="btn btn-icone" id="captcha-nouveau" title="Nouveau défi" aria-label="Générer un nouveau défi">↻</button>
                <div class="choix-type" role="group" aria-label="Type de défi">
                    <?php foreach (CAPTCHA_TYPES as $cle => $textes): ?>
                        <button type="button" data-type="<?= $cle ?>"
                                data-libelle="<?= e($textes['libelle']) ?>" data-aide="<?= e($textes['aide']) ?>"
                                aria-pressed="<?= $cle === $type ? 'true' : 'false' ?>"><?= e($textes['bouton']) ?></button>
                    <?php endforeach; ?>
                </div>
            </div>

            <label>
                <span id="captcha-libelle"><?= e(CAPTCHA_TYPES[$type]['libelle']) ?></span>
                <input type="text" name="captcha" id="captcha-saisie" required
                       autocomplete="off" autocapitalize="off" spellcheck="false"
                       inputmode="<?= $type === 'calcul' ? 'numeric' : 'text' ?>"
                       <?= isset($erreurs['captcha']) ? 'autofocus' : '' ?>>
                <small class="discret" id="captcha-aide"><?= e(CAPTCHA_TYPES[$type]['aide']) ?></small>
                <?= erreur($erreurs, 'captcha') ?>
            </label>
        </fieldset>

        <div class="actions-form">
            <button class="btn btn-primaire">Envoyer</button>
        </div>
    </form>
    <script src="assets/script.js"></script>
<?php endif; ?>
</main>
</body>
</html>
