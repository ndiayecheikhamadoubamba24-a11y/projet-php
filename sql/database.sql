-- ============================================================
--  TechParts - Base de données MariaDB
--  Import :  sudo mariadb < sql/database.sql
--  (supprime et recrée la base : à relancer pour remettre à zéro)
-- ============================================================

SET NAMES utf8mb4;

DROP DATABASE IF EXISTS techparts;
CREATE DATABASE techparts CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE USER IF NOT EXISTS 'techparts'@'localhost' IDENTIFIED BY 'techparts';
GRANT ALL PRIVILEGES ON techparts.* TO 'techparts'@'localhost';
FLUSH PRIVILEGES;

USE techparts;

-- ---------- Tables ----------

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    icone VARCHAR(10) NOT NULL DEFAULT '📦'
) ENGINE=InnoDB;

CREATE TABLE produits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    categorie_id INT NOT NULL,
    nom VARCHAR(150) NOT NULL,
    marque VARCHAR(80) NOT NULL,
    description TEXT,
    prix DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    CONSTRAINT fk_produit_categorie FOREIGN KEY (categorie_id) REFERENCES categories(id)
) ENGINE=InnoDB;

CREATE TABLE utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    role ENUM('client', 'admin') NOT NULL DEFAULT 'client',
    cree_le TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE commandes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id INT NOT NULL,
    adresse TEXT NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    statut ENUM('En préparation', 'Expédiée', 'Livrée', 'Annulée') NOT NULL DEFAULT 'En préparation',
    cree_le TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_commande_utilisateur FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id)
) ENGINE=InnoDB;

CREATE TABLE commande_lignes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    commande_id INT NOT NULL,
    produit_id INT NOT NULL,
    quantite INT NOT NULL,
    prix_unitaire DECIMAL(10,2) NOT NULL,
    CONSTRAINT fk_ligne_commande FOREIGN KEY (commande_id) REFERENCES commandes(id) ON DELETE CASCADE,
    CONSTRAINT fk_ligne_produit FOREIGN KEY (produit_id) REFERENCES produits(id)
) ENGINE=InnoDB;

-- ---------- Données de démonstration ----------

INSERT INTO categories (nom, icone) VALUES
    ('Processeurs', '🧠'),
    ('Cartes graphiques', '🎮'),
    ('Mémoire RAM', '💾'),
    ('Stockage', '🗄️'),
    ('Cartes mères', '🔌'),
    ('Alimentations', '⚡'),
    ('Boîtiers', '🖥️'),
    ('Périphériques', '⌨️');

INSERT INTO produits (categorie_id, nom, marque, description, prix, stock) VALUES
    (1, 'Ryzen 7 7800X3D', 'AMD', '8 cœurs / 16 threads, 4,2 GHz (5,0 GHz boost), cache 3D V-Cache 96 Mo. Le roi du gaming.', 389.99, 12),
    (1, 'Core i5-14600K', 'Intel', '14 cœurs (6P + 8E), jusqu''à 5,3 GHz, socket LGA1700, débloqué.', 299.9, 20),
    (1, 'Ryzen 5 7600', 'AMD', '6 cœurs / 12 threads, socket AM5, ventirad fourni.', 189, 30),
    (2, 'GeForce RTX 4070 Super 12 Go', 'NVIDIA', '12 Go GDDR6X, DLSS 3, ray tracing. Idéale pour le 1440p.', 619, 8),
    (2, 'Radeon RX 7800 XT 16 Go', 'AMD', '16 Go GDDR6, excellent rapport performances/prix en 1440p.', 529, 10),
    (2, 'GeForce RTX 4060 8 Go', 'NVIDIA', '8 Go GDDR6, faible consommation, parfaite pour le 1080p.', 309.99, 25),
    (3, 'Vengeance DDR5 32 Go (2x16) 6000 MHz', 'Corsair', 'Kit DDR5 CL30, compatible AMD EXPO et Intel XMP 3.0.', 119.9, 40),
    (3, 'Fury Beast DDR4 16 Go (2x8) 3200 MHz', 'Kingston', 'Kit DDR4 CL16, dissipateur bas profil.', 44.9, 50),
    (4, 'SSD 990 Pro 2 To NVMe', 'Samsung', 'PCIe 4.0, jusqu''à 7450 Mo/s en lecture.', 179.99, 18),
    (4, 'SSD SN770 1 To NVMe', 'Western Digital', 'PCIe 4.0, 5150 Mo/s, sans DRAM, excellent prix.', 69.9, 35),
    (4, 'Disque dur Barracuda 4 To', 'Seagate', '3,5 pouces, 5400 tr/min, idéal pour le stockage de masse.', 89, 22),
    (5, 'B650 Tomahawk WiFi', 'MSI', 'Socket AM5, DDR5, PCIe 5.0 M.2, Wi-Fi 6E, 2,5 GbE.', 209.9, 9),
    (5, 'Z790 Aorus Elite AX', 'Gigabyte', 'Socket LGA1700, DDR5, 4x M.2, Wi-Fi 6E.', 239, 7),
    (6, 'RM850e 850 W 80+ Gold', 'Corsair', 'Entièrement modulaire, ATX 3.0, connecteur 12VHPWR natif.', 129.9, 15),
    (6, 'Pure Power 12 M 650 W', 'be quiet!', '80+ Gold, modulaire, très silencieuse.', 94.9, 20),
    (7, 'North Mesh', 'Fractal Design', 'Moyen tour ATX, façade mesh et bois, 2 ventilateurs inclus.', 139, 6),
    (7, 'H5 Flow', 'NZXT', 'Moyen tour ATX, flux d''air optimisé, verre trempé.', 94.99, 11),
    (8, 'Clavier mécanique K70 RGB', 'Corsair', 'Switchs Cherry MX Red, rétroéclairage RGB, repose-poignet.', 149.9, 14),
    (8, 'Souris G502 X', 'Logitech', 'Capteur HERO 25K, 13 boutons programmables.', 79.99, 28),
    (8, 'Écran 27" QHD 165 Hz', 'Dell', 'Dalle IPS 2560x1440, 1 ms, FreeSync Premium.', 279, 9);

-- Compte administrateur : admin@techparts.local / admin123
INSERT INTO utilisateurs (nom, email, mot_de_passe, role) VALUES
    ('Administrateur', 'admin@techparts.local', '$2y$10$P4q4j/n6QAjT0VDcDZcWOugp4w842amWYDv9ccafWaQitmL6jevwy', 'admin');
