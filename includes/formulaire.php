<?php // Champs communs à ajouter.php et modifier.php (utilise $etudiant et $erreurs) ?>
<input type="hidden" name="csrf" value="<?= csrf_token() ?>">

<div class="grille">
    <label>
        <span>Nom</span>
        <input type="text" name="nom" value="<?= e($etudiant['nom']) ?>" maxlength="50" required>
        <?= erreur($erreurs, 'nom') ?>
    </label>

    <label>
        <span>Prénom</span>
        <input type="text" name="prenom" value="<?= e($etudiant['prenom']) ?>" maxlength="50" required>
        <?= erreur($erreurs, 'prenom') ?>
    </label>

    <label class="large">
        <span>E-mail</span>
        <input type="email" name="email" value="<?= e($etudiant['email']) ?>" maxlength="100" required>
        <?= erreur($erreurs, 'email') ?>
    </label>

    <label>
        <span>Filière</span>
        <select name="filiere" required>
            <option value="">— Choisir —</option>
            <?php foreach (FILIERES as $filiere): ?>
                <option value="<?= e($filiere) ?>" <?= $filiere === $etudiant['filiere'] ? 'selected' : '' ?>><?= e($filiere) ?></option>
            <?php endforeach; ?>
        </select>
        <?= erreur($erreurs, 'filiere') ?>
    </label>

    <label>
        <span>Moyenne <small class="discret">(facultatif)</small></span>
        <input type="number" name="moyenne" value="<?= e($etudiant['moyenne']) ?>" min="0" max="20" step="0.01" placeholder="sur 20">
        <?= erreur($erreurs, 'moyenne') ?>
    </label>
</div>
