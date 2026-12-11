<?php
require 'includes/db.php';
require 'includes/fonctions.php';

// 1. On charge l'étudiant à modifier (l'id arrive dans l'URL : modifier.php?id=3)
$id = (int) ($_GET['id'] ?? 0);

$stmt = $pdo->prepare('SELECT * FROM etudiants WHERE id = :id');
$stmt->execute(['id' => $id]);
$etudiant = $stmt->fetch();

if (!$etudiant) {
    flash('erreur', 'Étudiant introuvable.');
    header('Location: index.php');
    exit;
}

$titre = 'Modifier ' . $etudiant['prenom'] . ' ' . $etudiant['nom'];
$erreurs = [];

// 2. UPDATE : enregistrement des modifications envoyées par le formulaire pré-rempli
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifier_csrf();
    [$donnees, $erreurs] = valider_etudiant($_POST);
    $etudiant = array_merge($etudiant, $donnees);   // en cas d'erreur, on réaffiche la saisie

    if (!$erreurs) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE etudiants
                 SET nom = :nom, prenom = :prenom, email = :email, filiere = :filiere, moyenne = :moyenne
                 WHERE id = :id'
            );
            $stmt->execute($donnees + ['id' => $id]);

            flash('succes', "La fiche de {$donnees['prenom']} {$donnees['nom']} a été mise à jour.");
            header('Location: index.php');
            exit;
        } catch (PDOException $ex) {
            if ($ex->errorInfo[1] !== 1062) {
                throw $ex;
            }
            $erreurs['email'] = 'Cet e-mail est déjà utilisé par un autre étudiant.';
        }
    }
}

require 'includes/header.php';
?>

<h1><?= e($titre) ?></h1>

<form method="post" class="carte">
    <?php require 'includes/formulaire.php'; ?>
    <div class="actions-form">
        <a href="index.php" class="btn">Annuler</a>
        <button class="btn btn-primaire">Enregistrer</button>
    </div>
</form>

<?php require 'includes/footer.php'; ?>
