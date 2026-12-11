CREATE DATABASE IF NOT EXISTS tp1_crud CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tp1_crud;

CREATE TABLE IF NOT EXISTS produits (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    categorie VARCHAR(100) NOT NULL,
    prix DECIMAL(10, 2) NOT NULL,
    stock INT UNSIGNED NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO produits (nom, categorie, prix, stock) VALUES
('Clavier mécanique', 'Informatique', 79.90, 12),
('Casque audio', 'Audio', 49.50, 8),
('Souris sans fil', 'Informatique', 29.99, 25);
