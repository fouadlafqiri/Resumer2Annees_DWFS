CREATE DATABASE gestion_cantine;

USE gestion_cantine;

-- Table utilisateurs
CREATE TABLE utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255),
    role ENUM('user', 'admin') DEFAULT 'user'
);

-- Table plats
CREATE TABLE plats (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100),
    prix DECIMAL(5,2),
    description TEXT
);

-- Table commandes
CREATE TABLE commandes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    plat_id INT,
    quantite INT,
    date_commande DATETIME DEFAULT CURRENT_TIMESTAMP,
    status ENUM('en_cours', 'payee', 'annulee') DEFAULT 'en_cours',
    FOREIGN KEY (user_id) REFERENCES utilisateurs(id),
    FOREIGN KEY (plat_id) REFERENCES plats(id)
);

-- Insérer des données exemple
INSERT INTO plats (nom, prix, description) VALUES
('Pizza Margherita', 8.50, 'Tomate, mozzarella, basilic'),
('Burger', 10.00, 'Boeuf, fromage, salade'),
('Salade César', 7.00, 'Laitue, poulet, parmesan');