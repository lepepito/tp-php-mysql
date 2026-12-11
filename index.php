<?php
require 'includes/fonctions.php';

// Pseudonyme déjà choisi : direction le salon
if (isset($_SESSION['pseudo'])) {
    header('Location: salon.php');
    exit;
}

$pseudo = '';
$erreur = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pseudo = trim($_POST['pseudo'] ?? '');

    // 2 à 20 caractères : lettres (accents compris), chiffres, espace, _ . -
    if (!preg_match('/^[\p{L}\p{N} _.-]{2,20}$/u', $pseudo)) {
        $erreur = 'Le pseudonyme doit faire de 2 à 20 caractères (lettres, chiffres, espace, _ . -).';
    } else {
        session_regenerate_id(true);   // nouvel identifiant de session à l'entrée dans le salon
        $_SESSION['pseudo'] = $pseudo;
        header('Location: salon.php');
        exit;
    }
}

$titre = 'Rejoindre le salon';
require 'includes/header.php';
?>

<form method="post" class="carte entree">
    <h1>Rejoindre le salon</h1>
    <p class="discret">Choisissez un pseudonyme : il s'affichera à côté de chacun de vos messages.</p>
    <label>
        <span>Pseudonyme</span>
        <input type="text" name="pseudo" value="<?= e($pseudo) ?>" maxlength="20" required autofocus autocomplete="nickname">
        <?php if ($erreur): ?>
            <small class="erreur"><?= e($erreur) ?></small>
        <?php endif; ?>
    </label>
    <button class="btn btn-primaire">Entrer dans le salon</button>
</form>

<?php require 'includes/footer.php'; ?>
