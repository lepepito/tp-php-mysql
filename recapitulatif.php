<?php
require 'includes/fonctions.php';

// Récapitulatif affiché une seule fois, juste après une inscription validée
$inscription = $_SESSION['inscription'] ?? null;
unset($_SESSION['inscription']);

if ($inscription === null) {
    header('Location: index.php');
    exit;
}

$naissance = new DateTime($inscription['naissance']);
$age = $naissance->diff(new DateTime('today'))->y;

$titre = 'Inscription validée';
require 'includes/header.php';
?>

<div class="alerte alerte-succes" role="status">
    Inscription validée : toutes les données ont passé les contrôles du serveur.
</div>

<section class="carte">
    <h1>Récapitulatif</h1>

    <!-- Tout ce qui vient de l'utilisateur passe par e(), c'est-à-dire htmlspecialchars (protection XSS) -->
    <dl class="recap">
        <dt>Nom</dt>
        <dd><?= e($inscription['nom']) ?></dd>

        <dt>Prénom</dt>
        <dd><?= e($inscription['prenom']) ?></dd>

        <dt>E-mail</dt>
        <dd><?= e($inscription['email']) ?></dd>

        <dt>Téléphone</dt>
        <dd>
            <?= $inscription['telephone'] !== ''
                ? e(format_tel($inscription['telephone']))
                : '<span class="discret">Non renseigné</span>' ?>
        </dd>

        <dt>Date de naissance</dt>
        <dd><?= $naissance->format('d/m/Y') ?> <span class="discret">(<?= $age ?> ans)</span></dd>

        <dt>Filière</dt>
        <dd><?= e($inscription['filiere']) ?></dd>

        <dt>Site web</dt>
        <dd>
            <?php if ($inscription['site'] !== ''): ?>
                <a href="<?= e($inscription['site']) ?>" target="_blank" rel="noopener noreferrer"><?= e($inscription['site']) ?></a>
            <?php else: ?>
                <span class="discret">Non renseigné</span>
            <?php endif; ?>
        </dd>

        <dt>Mot de passe</dt>
        <dd>
            •••••••• <span class="discret">— jamais affiché ; seule son empreinte est gardée :</span>
            <code><?= e(substr($inscription['mdp_hache'], 0, 20)) ?>…</code>
        </dd>

        <dt>Conditions</dt>
        <dd>Acceptées</dd>

        <dt>Inscrit le</dt>
        <dd><?= e($inscription['date']) ?></dd>
    </dl>

    <div class="actions-form">
        <a href="index.php" class="btn btn-primaire">Nouvelle inscription</a>
    </div>
</section>

<?php require 'includes/footer.php'; ?>
