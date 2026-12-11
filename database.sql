-- TP 05 · Sessions PHP : création de la base et comptes de démonstration
-- phpMyAdmin : onglet « Importer » → choisir ce fichier → Exécuter
--
-- Comptes de test :  salma / Salma2026!    youssef / Youssef2026!
-- La base ne contient que les empreintes password_hash() : jamais les mots de passe en clair.

-- Le fichier est en UTF-8 : sans cette ligne, certains clients MySQL l'importent
-- en latin1 et les accents sont abîmés en base
SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS tp_session
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tp_session;

-- Repart d'une table propre à chaque import
DROP TABLE IF EXISTS utilisateurs;

CREATE TABLE utilisateurs (
    id                  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    identifiant         VARCHAR(30)  NOT NULL UNIQUE,
    mot_de_passe        VARCHAR(255) NOT NULL,   -- empreinte password_hash()
    prenom              VARCHAR(50)  NOT NULL,
    nom                 VARCHAR(50)  NOT NULL,
    email               VARCHAR(100) NOT NULL,
    role                VARCHAR(30)  NOT NULL,
    filiere             VARCHAR(50)  NULL,
    inscrit_le          DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    derniere_connexion  DATETIME     NULL
) ENGINE = InnoDB;

INSERT INTO utilisateurs (identifiant, mot_de_passe, prenom, nom, email, role, filiere, inscrit_le) VALUES
    ('salma',   '$2y$10$6IN1./bt1kIACmdP6.9.1eYyUQnrVtZoyuEbOxVyAE2DRiJ7HI4Vi',
     'Salma', 'El Idrissi', 'salma.elidrissi@example.com', 'Étudiante', 'Génie Informatique', NOW() - INTERVAL 45 DAY),
    ('youssef', '$2y$10$i7HHkG8ApFZrAyWaxYrHYO6Opd6EPS35XpCa7SaJ.D8bZndrQ8wt6',
     'Youssef', 'Amrani', 'youssef.amrani@example.com', 'Administrateur', NULL, NOW() - INTERVAL 120 DAY);
