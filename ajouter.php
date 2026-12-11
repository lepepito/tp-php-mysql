<?php
require 'includes/db.php';
require 'includes/fonctions.php';

$etudiant = ['nom' => '', 'prenom' => '', 'email' => '', 'filiere' => '', 'moyenne' => ''];
$erreurs = [];

// CREATE : le formulaire est renvoyé en POST sur cette même page
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifier_csrf();
    [$etudiant, $erreurs] = valider_etudiant($_POST);

    if (!$erreurs) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO etudiants (nom, prenom, email, filiere, moyenne)
                 VALUES (:nom, :prenom, :email, :filiere, :moyenne)'
            );
            $stmt->execute($etudiant);

            // Redirection après le POST : un F5 sur la liste ne renverra pas le formulaire
            flash('succes', "La fiche de {$etudiant['prenom']} {$etudiant['nom']} a été créée.");
            header('Location: index.php');
            exit;
        } catch (PDOException $ex) {
            // Code MySQL 1062 = doublon sur une colonne UNIQUE (ici, l'e-mail)
            if ($ex->errorInfo[1] !== 1062) {
                throw $ex;
            }
            $erreurs['email'] = 'Cet e-mail est déjà utilisé.';
        }
    }
}

$titre = 'Ajouter un étudiant';
require 'includes/header.php';
?>

<h1>Ajouter un étudiant</h1>

<form method="post" class="carte">
    <?php require 'includes/formulaire.php'; ?>
    <div class="actions-form">
        <a href="index.php" class="btn">Annuler</a>
        <button class="btn btn-primaire">Ajouter</button>
    </div>
</form>

<?php require 'includes/footer.php'; ?>
