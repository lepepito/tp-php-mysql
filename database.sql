-- TP 01 · CRUD PHP / MySQL : création de la base et données de test
-- phpMyAdmin : onglet « Importer » → choisir ce fichier → Exécuter

-- Le fichier est en UTF-8 : sans cette ligne, certains clients MySQL l'importent
-- en latin1 et les accents sont abîmés en base (« Génie » devient « GÃ©nie »)
SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS tp_crud
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tp_crud;

-- Repart d'une table propre à chaque import
DROP TABLE IF EXISTS etudiants;

CREATE TABLE etudiants (
    id       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom      VARCHAR(50)  NOT NULL,
    prenom   VARCHAR(50)  NOT NULL,
    email    VARCHAR(100) NOT NULL UNIQUE,
    filiere  VARCHAR(50)  NOT NULL,
    moyenne  DECIMAL(4,2) NULL,
    cree_le  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE = InnoDB;

INSERT INTO etudiants (nom, prenom, email, filiere, moyenne, cree_le) VALUES
    ('Alaoui',     'Yasmine', 'yasmine.alaoui@example.com',  'Génie Informatique',        15.25, NOW() - INTERVAL 30 DAY),
    ('Bennani',    'Omar',    'omar.bennani@example.com',    'Génie Industriel',          12.80, NOW() - INTERVAL 27 DAY),
    ('El Idrissi', 'Salma',   'salma.elidrissi@example.com', 'Génie Informatique',        17.10, NOW() - INTERVAL 21 DAY),
    ('Tazi',       'Mehdi',   'mehdi.tazi@example.com',      'Génie Électrique',           9.75, NOW() - INTERVAL 18 DAY),
    ('Berrada',    'Imane',   'imane.berrada@example.com',   'Génie Civil',               14.00, NOW() - INTERVAL 12 DAY),
    ('Chraibi',    'Anas',    'anas.chraibi@example.com',    'Génie Télécoms et Réseaux', 11.40, NOW() - INTERVAL 9 DAY),
    ('Ouazzani',   'Kenza',   'kenza.ouazzani@example.com',  'Génie des Procédés',         NULL, NOW() - INTERVAL 5 DAY),
    ('Amrani',     'Youssef', 'youssef.amrani@example.com',  'Génie Informatique',        13.65, NOW() - INTERVAL 2 DAY);
