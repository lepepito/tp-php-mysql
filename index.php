<?php
require 'includes/db.php';
require 'includes/fonctions.php';

// Colonnes affichées et triables.
// ORDER BY n'accepte pas de paramètre préparé : on ne laisse passer que les noms
// de cette liste blanche (sinon, injection SQL possible via l'URL).
$colonnes = [
    'nom'     => 'Nom',
    'prenom'  => 'Prénom',
    'email'   => 'E-mail',
    'filiere' => 'Filière',
    'moyenne' => 'Moyenne',
    'cree_le' => 'Ajouté le',
];
$tri  = array_key_exists($_GET['tri'] ?? '', $colonnes) ? $_GET['tri'] : 'cree_le';
$sens = ($_GET['sens'] ?? 'desc') === 'asc' ? 'asc' : 'desc';
$q    = trim($_GET['q'] ?? '');

// READ : SELECT avec une recherche facultative sur plusieurs colonnes à la fois
$sql = 'SELECT * FROM etudiants';
$params = [];
if ($q !== '') {
    $sql .= " WHERE CONCAT_WS(' ', prenom, nom, email, filiere) LIKE :q";
    $params['q'] = '%' . addcslashes($q, '%_\\') . '%';   // les % et _ saisis restent des caractères normaux
}
$sql .= " ORDER BY $tri $sens, id $sens";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$etudiants = $stmt->fetchAll();
$nb = count($etudiants);

$titre = 'Liste des étudiants';
require 'includes/header.php';
?>

<div class="entete">
    <div>
        <h1>Étudiants</h1>
        <p class="sous-titre">
            <?= $nb ?> résultat<?= $nb > 1 ? 's' : '' ?><?= $q !== '' ? ' pour « ' . e($q) . ' »' : '' ?>
        </p>
    </div>
    <a href="ajouter.php" class="btn btn-primaire">+ Ajouter un étudiant</a>
</div>

<form class="recherche" method="get">
    <input type="search" name="q" value="<?= e($q) ?>" placeholder="Rechercher un nom, un e-mail, une filière…">
    <input type="hidden" name="tri" value="<?= e($tri) ?>">
    <input type="hidden" name="sens" value="<?= e($sens) ?>">
    <button class="btn">Rechercher</button>
    <?php if ($q !== ''): ?>
        <a href="index.php" class="btn btn-discret">Effacer</a>
    <?php endif; ?>
</form>

<div class="tableau">
    <table>
        <thead>
            <tr>
                <?php foreach ($colonnes as $colonne => $libelle): ?>
                    <th><?= lien_tri($colonne, $libelle, $tri, $sens, $q) ?></th>
                <?php endforeach; ?>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($etudiants as $etudiant): ?>
                <tr>
                    <td><?= e($etudiant['nom']) ?></td>
                    <td><?= e($etudiant['prenom']) ?></td>
                    <td><?= e($etudiant['email']) ?></td>
                    <td><span class="badge"><?= e($etudiant['filiere']) ?></span></td>
                    <td class="nombre">
                        <?= $etudiant['moyenne'] === null ? '<span class="discret">—</span>' : number_format($etudiant['moyenne'], 2, ',', '') ?>
                    </td>
                    <td><?= date('d/m/Y', strtotime($etudiant['cree_le'])) ?></td>
                    <td>
                        <div class="actions">
                            <a href="modifier.php?id=<?= $etudiant['id'] ?>" class="btn btn-petit">Modifier</a>
                            <form method="post" action="supprimer.php" class="form-suppression"
                                  data-nom="<?= e($etudiant['prenom'] . ' ' . $etudiant['nom']) ?>">
                                <input type="hidden" name="id" value="<?= $etudiant['id'] ?>">
                                <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
                                <button class="btn btn-petit btn-danger">Supprimer</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>

            <?php if ($nb === 0): ?>
                <tr><td colspan="7" class="aucun">Aucun étudiant trouvé.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Boîte de confirmation de suppression (ouverte par assets/script.js) -->
<dialog id="confirmation">
    <h2>Supprimer cet étudiant ?</h2>
    <p>La fiche de <strong id="confirmation-nom"></strong> sera définitivement supprimée.</p>
    <div class="actions-form">
        <button type="button" class="btn" id="confirmation-annuler">Annuler</button>
        <button type="button" class="btn btn-danger-plein" id="confirmation-ok">Supprimer</button>
    </div>
</dialog>
<script src="assets/script.js"></script>

<?php require 'includes/footer.php'; ?>
