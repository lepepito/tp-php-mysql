-- TP 03 · Chat PHP / MySQL : création de la base et messages d'exemple
-- phpMyAdmin : onglet « Importer » → choisir ce fichier → Exécuter

-- Le fichier est en UTF-8 : sans cette ligne, certains clients MySQL l'importent
-- en latin1 et les accents sont abîmés en base
SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS tp_chat
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tp_chat;

-- Repart d'une table vide à chaque import
DROP TABLE IF EXISTS messages;

CREATE TABLE messages (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    pseudo     VARCHAR(20)  NOT NULL,
    contenu    VARCHAR(500) NOT NULL,
    envoye_le  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP   -- horodatage automatique
) ENGINE = InnoDB;

INSERT INTO messages (pseudo, contenu, envoye_le) VALUES
    ('Yasmine', 'Salut tout le monde !', NOW() - INTERVAL 12 MINUTE),
    ('Omar',    'Salut Yasmine 👋 Quelqu''un a commencé le TP 3 ?', NOW() - INTERVAL 10 MINUTE),
    ('Yasmine', 'Oui : un salon de discussion en PHP/MySQL, avec actualisation automatique.', NOW() - INTERVAL 9 MINUTE),
    ('Salma',   'Pensez aux requêtes préparées pour enregistrer les messages 😉', NOW() - INTERVAL 4 MINUTE);
