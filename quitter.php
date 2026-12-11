<?php
require 'includes/fonctions.php';

// On oublie le pseudonyme : retour à l'écran de choix
unset($_SESSION['pseudo']);
header('Location: index.php');
