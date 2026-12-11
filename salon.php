<?php
require 'includes/db.php';
require 'includes/fonctions.php';

// Le salon est réservé aux utilisateurs qui ont choisi un pseudonyme
if (!isset($_SESSION['pseudo'])) {
    header('Location: index.php');
    exit;
}

// Historique : les N derniers messages, du plus ancien au plus récent
$messages = derniers_messages($pdo);

// Erreur d'un envoi fait sans JavaScript (voir envoyer.php)
$erreur = $_SESSION['erreur'] ?? '';
unset($_SESSION['erreur']);

$titre = 'Salon';
require 'includes/header.php';
?>

<section class="carte salon">
    <div class="salon-entete">
        <div>
            <h1>Salon général</h1>
            <p class="discret">
                Connecté en tant que <strong><?= e($_SESSION['pseudo']) ?></strong> ·
                <a href="quitter.php">Changer de pseudo</a>
            </p>
        </div>
        <div class="outils">
            <label class="interrupteur"><input type="checkbox" id="auto" checked> Actualisation auto</label>
            <a href="salon.php" class="btn btn-petit" id="actualiser">Actualiser</a>
        </div>
    </div>

    <ol class="messages" id="messages" data-max="<?= NB_MESSAGES ?>" aria-live="polite">
        <?php foreach ($messages as $message) {
            include 'includes/message.php';
        } ?>
        <?php if (!$messages): ?>
            <li class="vide">Aucun message pour l'instant : lancez la discussion !</li>
        <?php endif; ?>
    </ol>

    <form class="saisie" id="form-message" method="post" action="envoyer.php">
        <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
        <input type="text" name="contenu" id="saisie" maxlength="<?= MAX_CARACTERES ?>"
               placeholder="Écrire un message…" autocomplete="off" required autofocus>
        <button class="btn btn-primaire">Envoyer</button>
    </form>
    <div class="pied-salon">
        <span id="etat"><?= NB_MESSAGES ?> derniers messages</span>
        <span class="erreur" id="erreur" role="alert"><?= e($erreur) ?></span>
    </div>
</section>

<script src="assets/chat.js"></script>
<?php require 'includes/footer.php'; ?>
