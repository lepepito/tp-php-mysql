<?php
require 'includes/session.php';

// Point d'entrée : l'espace membre si l'on est connecté, sinon la page de connexion
header('Location: ' . (est_connecte() ? 'espace.php' : 'connexion.php'));
