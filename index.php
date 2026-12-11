<?php
require 'includes/fonctions.php';

// Valeurs réaffichées dans le formulaire (vides au premier affichage)
$valeurs = [
    'nom' => '', 'prenom' => '', 'email' => '', 'telephone' => '',
    'naissance' => '', 'filiere' => '', 'site' => '', 'conditions' => false,
];
$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifier_csrf();
    [$donnees, $erreurs] = valider_inscription();

    if (!$erreurs) {
        // Envoi validé : données gardées pour le récapitulatif, puis redirection (un F5 ne renvoie rien)
        $_SESSION['inscription'] = $donnees + ['date' => date('d/m/Y à H:i')];
        header('Location: recapitulatif.php');
        exit;
    }

    // Erreur partielle : seules les valeurs valides sont réaffichées, les champs en erreur sont vidés.
    // Les mots de passe ne sont jamais renvoyés au navigateur.
    foreach ($valeurs as $champ => $vide) {
        $valeurs[$champ] = isset($erreurs[$champ]) ? $vide : $donnees[$champ];
    }
}

$titre = 'Inscription';
require 'includes/header.php';
?>

<h1>Créer un compte</h1>
<p class="sous-titre">Les champs marqués d'un <span class="requis">*</span> sont obligatoires.</p>

<?php if ($erreurs): ?>
    <div class="alerte alerte-erreur" role="alert">
        <?= count($erreurs) ?> champ<?= count($erreurs) > 1 ? 's' : '' ?> à corriger.
        Les valeurs valides ont été conservées.
    </div>
<?php endif; ?>

<!-- novalidate : le navigateur ne bloque rien, toute la vérification est faite (et visible) côté serveur -->
<form method="post" class="carte" novalidate>
    <input type="hidden" name="csrf" value="<?= csrf_token() ?>">

    <div class="grille">
        <label>
            <span>Nom <span class="requis">*</span></span>
            <input type="text" name="nom" value="<?= e($valeurs['nom']) ?>" maxlength="50" autocomplete="family-name" required>
            <?= erreur($erreurs, 'nom') ?>
        </label>

        <label>
            <span>Prénom <span class="requis">*</span></span>
            <input type="text" name="prenom" value="<?= e($valeurs['prenom']) ?>" maxlength="50" autocomplete="given-name" required>
            <?= erreur($erreurs, 'prenom') ?>
        </label>

        <label class="large">
            <span>E-mail <span class="requis">*</span></span>
            <input type="email" name="email" value="<?= e($valeurs['email']) ?>" maxlength="100" autocomplete="email" required>
            <?= erreur($erreurs, 'email') ?>
        </label>

        <label>
            <span>Téléphone <small class="discret">(facultatif)</small></span>
            <input type="tel" name="telephone" value="<?= e($valeurs['telephone']) ?>" placeholder="06 12 34 56 78" autocomplete="tel">
            <?= erreur($erreurs, 'telephone') ?>
        </label>

        <label>
            <span>Date de naissance <span class="requis">*</span></span>
            <input type="date" name="naissance" value="<?= e($valeurs['naissance']) ?>" required>
            <?= erreur($erreurs, 'naissance') ?>
        </label>

        <label>
            <span>Filière <span class="requis">*</span></span>
            <select name="filiere" required>
                <option value="">— Choisir —</option>
                <?php foreach (FILIERES as $filiere): ?>
                    <option value="<?= e($filiere) ?>" <?= $filiere === $valeurs['filiere'] ? 'selected' : '' ?>><?= e($filiere) ?></option>
                <?php endforeach; ?>
            </select>
            <?= erreur($erreurs, 'filiere') ?>
        </label>

        <label>
            <span>Site web ou GitHub <small class="discret">(facultatif)</small></span>
            <input type="url" name="site" value="<?= e($valeurs['site']) ?>" maxlength="200" placeholder="https://">
            <?= erreur($erreurs, 'site') ?>
        </label>

        <div>
            <label>
                <span>Mot de passe <span class="requis">*</span></span>
                <input type="password" name="mdp" id="mdp" autocomplete="new-password" required>
                <?= erreur($erreurs, 'mdp') ?>
            </label>
            <ul class="criteres">
                <li data-min="<?= MDP_LONGUEUR_MIN ?>"><?= MDP_LONGUEUR_MIN ?> caractères minimum</li>
                <?php foreach (MDP_CRITERES as $regex => $critere): ?>
                    <li data-regex="<?= e(trim($regex, '/')) ?>"><?= e(ucfirst($critere)) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>

        <label>
            <span>Confirmation du mot de passe <span class="requis">*</span></span>
            <input type="password" name="confirmation" autocomplete="new-password" required>
            <?= erreur($erreurs, 'confirmation') ?>
        </label>

        <label class="large case">
            <span>
                <input type="checkbox" name="conditions" <?= $valeurs['conditions'] ? 'checked' : '' ?>>
                <span>J'accepte les conditions d'utilisation <span class="requis">*</span></span>
            </span>
            <?= erreur($erreurs, 'conditions') ?>
        </label>
    </div>

    <div class="actions-form">
        <button class="btn btn-primaire">Créer mon compte</button>
    </div>
</form>

<script src="assets/script.js"></script>
<?php require 'includes/footer.php'; ?>
