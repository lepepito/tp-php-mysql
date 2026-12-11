<?php
require 'includes/db.php';
require 'includes/session.php';

// Déjà connecté : inutile de revoir le formulaire
if (est_connecte()) {
    header('Location: espace.php');
    exit;
}

// Page à rouvrir après la connexion : uniquement une page de l'espace membre
// (une adresse venue de l'URL n'est jamais utilisée telle quelle : pas de redirection vers un autre site)
$retour = in_array($_GET['retour'] ?? '', PAGES_MEMBRE, true) ? $_GET['retour'] : 'espace.php';

$identifiant = '';
$erreur = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifier_csrf();
    $identifiant = trim($_POST['identifiant'] ?? '');
    $mdp = $_POST['mdp'] ?? '';

    $stmt = $pdo->prepare('SELECT * FROM utilisateurs WHERE identifiant = :identifiant');
    $stmt->execute(['identifiant' => $identifiant]);
    $utilisateur = $stmt->fetch();

    // password_verify compare le mot de passe saisi à l'empreinte stockée en base :
    // le mot de passe n'est jamais stocké ni comparé en clair
    if ($utilisateur && password_verify($mdp, $utilisateur['mot_de_passe'])) {
        // Nouvel identifiant de session à la connexion : protège contre la fixation de session
        session_regenerate_id(true);

        $_SESSION['utilisateur'] = [
            'id'          => (int) $utilisateur['id'],
            'identifiant' => $utilisateur['identifiant'],
            'prenom'      => $utilisateur['prenom'],
            'nom'         => $utilisateur['nom'],
            'role'        => $utilisateur['role'],
        ];
        $_SESSION['connecte_le'] = time();
        $_SESSION['derniere_activite'] = time();
        $_SESSION['connexion_precedente'] = $utilisateur['derniere_connexion'];

        $stmt = $pdo->prepare('UPDATE utilisateurs SET derniere_connexion = NOW() WHERE id = :id');
        $stmt->execute(['id' => $utilisateur['id']]);

        header('Location: ' . $retour);
        exit;
    }

    // Message volontairement vague : on ne révèle pas si c'est l'identifiant ou le mot de passe qui est faux
    $erreur = 'Identifiant ou mot de passe incorrect.';
}

// Message d'information selon la raison de l'arrivée sur cette page
$info = null;
if (isset($_GET['deconnecte'])) {
    $info = 'Vous êtes bien déconnecté. À bientôt !';
} elseif (isset($_GET['expire'])) {
    $info = 'Votre session a expiré après ' . (DUREE_INACTIVITE / 60) . ' minutes d\'inactivité. Reconnectez-vous.';
} elseif (isset($_GET['retour'])) {
    $info = 'Cette page est réservée aux membres : connectez-vous pour y accéder.';
}

$titre = 'Connexion';
require 'includes/header.php';
?>

<form method="post" class="carte connexion">
    <h1>Connexion</h1>
    <p class="discret">Accédez à votre espace membre.</p>

    <?php if ($info): ?>
        <div class="alerte alerte-info" role="status"><?= e($info) ?></div>
    <?php endif; ?>
    <?php if ($erreur): ?>
        <div class="alerte alerte-erreur" role="alert"><?= e($erreur) ?></div>
    <?php endif; ?>

    <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
    <label>
        <span>Identifiant</span>
        <input type="text" name="identifiant" value="<?= e($identifiant) ?>" autocomplete="username" required autofocus>
    </label>
    <label>
        <span>Mot de passe</span>
        <input type="password" name="mdp" autocomplete="current-password" required>
    </label>
    <button class="btn btn-primaire">Se connecter</button>

    <p class="demo">Comptes de démonstration : <code>salma</code> / <code>Salma2026!</code> · <code>youssef</code> / <code>Youssef2026!</code></p>
</form>

<?php require 'includes/footer.php'; ?>
