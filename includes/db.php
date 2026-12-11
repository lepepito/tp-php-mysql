<?php
require __DIR__ . '/config.php';

// Connexion PDO :
// - ERRMODE_EXCEPTION : toute erreur SQL lève une exception
// - FETCH_ASSOC       : chaque ligne est un tableau associatif ['pseudo' => ..., ...]
// - EMULATE_PREPARES  : false = vraies requêtes préparées, exécutées par MySQL
$dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';

try {
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $ex) {
    http_response_code(500);
    exit('Connexion à MySQL impossible : ' . htmlspecialchars($ex->getMessage())
        . '<br>Vérifie que MySQL est démarré, que la base « ' . DB_NAME . ' » existe (database.sql)'
        . ' et les paramètres de includes/config.php.');
}
