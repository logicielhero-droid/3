-- =============================================
-- CODE SQL SIMPLE À COPIER DANS PHPMYADMIN
-- =============================================

-- Création de la base de données
CREATE DATABASE IF NOT EXISTS site_web CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE site_web;

-- Table des utilisateurs
CREATE TABLE utilisateurs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL,
    role ENUM('admin', 'utilisateur') DEFAULT 'utilisateur',
    date_inscription DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Table des articles
CREATE TABLE articles (
    id INT PRIMARY KEY AUTO_INCREMENT,
    titre VARCHAR(255) NOT NULL,
    contenu TEXT NOT NULL,
    auteur_id INT NOT NULL,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (auteur_id) REFERENCES utilisateurs(id)
);

-- Table des catégories
CREATE TABLE categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    description TEXT
);

-- Table des commentaires
CREATE TABLE commentaires (
    id INT PRIMARY KEY AUTO_INCREMENT,
    contenu TEXT NOT NULL,
    auteur_id INT NOT NULL,
    article_id INT NOT NULL,
    date_commentaire DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (auteur_id) REFERENCES utilisateurs(id),
    FOREIGN KEY (article_id) REFERENCES articles(id)
);

-- Insertion de l'admin par défaut
INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role) 
VALUES ('Admin', 'Super', 'admin@site.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Insertion de catégories exemples
INSERT INTO categories (nom, description) VALUES 
('Actualités', 'Dernières actualités du site'),
('Tutoriels', 'Guides et astuces'),
('À propos', 'Informations sur le site');

-- Insertion d'un article exemple
INSERT INTO articles (titre, contenu, auteur_id) VALUES 
('Bienvenue sur notre site', 'Ceci est le premier article de notre site web. Nous sommes contents de vous accueillir !', 1);
