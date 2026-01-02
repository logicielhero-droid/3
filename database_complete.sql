-- =============================================
-- BASE DE DONNÉES COMPLÈTE POUR SITE WEB
-- =============================================

-- Création de la base de données
CREATE DATABASE IF NOT EXISTS site_web CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE site_web;

-- =============================================
-- TABLE DES UTILISATEURS
-- =============================================
CREATE TABLE utilisateurs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL,
    telephone VARCHAR(20),
    date_naissance DATE,
    photo_profil VARCHAR(255),
    role ENUM('admin', 'utilisateur', 'moderateur') DEFAULT 'utilisateur',
    statut ENUM('actif', 'inactif', 'banni') DEFAULT 'actif',
    date_inscription DATETIME DEFAULT CURRENT_TIMESTAMP,
    derniere_connexion DATETIME,
    token_validation VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- =============================================
-- TABLE DES CATÉGORIES
-- =============================================
CREATE TABLE categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    slug VARCHAR(100) UNIQUE NOT NULL,
    description TEXT,
    image VARCHAR(255),
    parent_id INT NULL,
    ordre INT DEFAULT 0,
    statut ENUM('actif', 'inactif') DEFAULT 'actif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (parent_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- =============================================
-- TABLE DES ARTICLES/BLOG
-- =============================================
CREATE TABLE articles (
    id INT PRIMARY KEY AUTO_INCREMENT,
    titre VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    contenu LONGTEXT NOT NULL,
    resume TEXT,
    image VARCHAR(255),
    auteur_id INT NOT NULL,
    categorie_id INT,
    tags VARCHAR(255),
    statut ENUM('brouillon', 'publie', 'archive') DEFAULT 'brouillon',
    commentaires_autorises BOOLEAN DEFAULT TRUE,
    nombre_vues INT DEFAULT 0,
    date_publication DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (auteur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    FOREIGN KEY (categorie_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- =============================================
-- TABLE DES PRODUITS (si site e-commerce)
-- =============================================
CREATE TABLE produits (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    description LONGTEXT,
    description_courte TEXT,
    prix DECIMAL(10, 2) NOT NULL,
    prix_promo DECIMAL(10, 2),
    reference VARCHAR(100) UNIQUE,
    sku VARCHAR(100),
    stock INT DEFAULT 0,
    stock_min INT DEFAULT 5,
    poids DECIMAL(8, 2),
    dimensions VARCHAR(50),
    image_principale VARCHAR(255),
    images_galerie JSON,
    categorie_id INT,
    marque VARCHAR(100),
    statut ENUM('actif', 'inactif', 'en_solde') DEFAULT 'actif',
    featured BOOLEAN DEFAULT FALSE,
    nombre_ventes INT DEFAULT 0,
    note_moyenne DECIMAL(3, 2) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (categorie_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- =============================================
-- TABLE DES COMMANDES
-- =============================================
CREATE TABLE commandes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    numero_commande VARCHAR(50) UNIQUE NOT NULL,
    utilisateur_id INT NOT NULL,
    montant_total DECIMAL(10, 2) NOT NULL,
    montant_ht DECIMAL(10, 2),
    tva DECIMAL(10, 2),
    frais_livraison DECIMAL(10, 2) DEFAULT 0,
    statut ENUM('en_attente', 'confirmee', 'en_preparation', 'expediee', 'livree', 'annulee') DEFAULT 'en_attente',
    methode_paiement VARCHAR(50),
    statut_paiement ENUM('en_attente', 'paye', 'rembourse') DEFAULT 'en_attente',
    adresse_livraison JSON,
    adresse_facturation JSON,
    notes TEXT,
    date_commande DATETIME DEFAULT CURRENT_TIMESTAMP,
    date_livraison_prevue DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE
);

-- =============================================
-- TABLE DÉTAILS COMMANDE
-- =============================================
CREATE TABLE commande_details (
    id INT PRIMARY KEY AUTO_INCREMENT,
    commande_id INT NOT NULL,
    produit_id INT NOT NULL,
    quantite INT NOT NULL,
    prix_unitaire DECIMAL(10, 2) NOT NULL,
    prix_total DECIMAL(10, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (commande_id) REFERENCES commandes(id) ON DELETE CASCADE,
    FOREIGN KEY (produit_id) REFERENCES produits(id) ON DELETE CASCADE
);

-- =============================================
-- TABLE DES COMMENTAIRES
-- =============================================
CREATE TABLE commentaires (
    id INT PRIMARY KEY AUTO_INCREMENT,
    contenu TEXT NOT NULL,
    auteur_id INT NOT NULL,
    article_id INT NULL,
    produit_id INT NULL,
    parent_id INT NULL,
    statut ENUM('en_attente', 'approuve', 'rejete') DEFAULT 'en_attente',
    note INT CHECK (note >= 1 AND note <= 5),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (auteur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    FOREIGN KEY (article_id) REFERENCES articles(id) ON DELETE CASCADE,
    FOREIGN KEY (produit_id) REFERENCES produits(id) ON DELETE CASCADE,
    FOREIGN KEY (parent_id) REFERENCES commentaires(id) ON DELETE CASCADE
);

-- =============================================
-- TABLE DES CONTACTS
-- =============================================
CREATE TABLE contacts (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    sujet VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    telephone VARCHAR(20),
    statut ENUM('nouveau', 'en_cours', 'traite') DEFAULT 'nouveau',
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- =============================================
-- TABLE DES NEWSLETTERS
-- =============================================
CREATE TABLE newsletters (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(150) UNIQUE NOT NULL,
    nom VARCHAR(100),
    statut ENUM('actif', 'inactif', 'desinscrit') DEFAULT 'actif',
    token_desinscription VARCHAR(255),
    date_inscription DATETIME DEFAULT CURRENT_TIMESTAMP,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- =============================================
-- TABLE DES PARAMÈTRES DU SITE
-- =============================================
CREATE TABLE parametres (
    id INT PRIMARY KEY AUTO_INCREMENT,
    cle VARCHAR(100) UNIQUE NOT NULL,
    valeur TEXT,
    description TEXT,
    type ENUM('texte', 'nombre', 'boolean', 'json') DEFAULT 'texte',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- =============================================
-- TABLE DES MÉDIAS
-- =============================================
CREATE TABLE medias (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom_fichier VARCHAR(255) NOT NULL,
    nom_original VARCHAR(255),
    type_fichier VARCHAR(50),
    taille_fichier INT,
    chemin VARCHAR(500),
    alt_text VARCHAR(255),
    description TEXT,
    auteur_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (auteur_id) REFERENCES utilisateurs(id) ON DELETE SET NULL
);

-- =============================================
-- INSERTION DES DONNÉES INITIALES
-- =============================================

-- Utilisateur admin par défaut
INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role, statut) VALUES
('Admin', 'Super', 'admin@site.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'actif');

-- Catégories principales
INSERT INTO categories (nom, slug, description, ordre) VALUES
('Actualités', 'actualites', 'Dernières actualités et nouveautés', 1),
('Tutoriels', 'tutoriels', 'Guides et tutoriels pratiques', 2),
('Produits', 'produits', 'Nos produits et services', 3),
('À propos', 'a-propos', 'Informations sur notre entreprise', 4);

-- Paramètres du site
INSERT INTO parametres (cle, valeur, description, type) VALUES
('nom_site', 'Mon Site Web', 'Nom du site', 'texte'),
('description_site', 'Description du site pour les moteurs de recherche', 'texte'),
('email_contact', 'contact@site.com', 'Email de contact principal', 'texte'),
('telephone_contact', '+33 1 23 45 67 89', 'Téléphone de contact', 'texte'),
('adresse', '123 Rue de la République, 75001 Paris', 'Adresse postale', 'texte'),
('maintenance', 'false', 'Site en maintenance', 'boolean'),
('enregistrement_autorise', 'true', 'Autoriser les nouveaux utilisateurs', 'boolean'),
('commentaires_modération', 'true', 'Modérer les commentaires avant publication', 'boolean');

-- Articles exemples
INSERT INTO articles (titre, slug, contenu, resume, auteur_id, categorie_id, statut, date_publication) VALUES
('Bienvenue sur notre site', 'bienvenue-sur-notre-site', 
'Ceci est le premier article de notre site. Nous sommes ravis de vous accueillir et de partager avec vous nos dernières actualités.',
'Article de bienvenue présentant notre site web', 1, 1, 'publie', NOW()),
('Comment utiliser notre plateforme', 'comment-utiliser-notre-plateforme',
'Découvrez comment tirer le meilleur parti de notre plateforme avec ce guide complet.',
'Guide complet pour débutants', 1, 2, 'publie', NOW());

-- Produits exemples (si e-commerce)
INSERT INTO produits (nom, slug, description, description_courte, prix, reference, stock, categorie_id, statut) VALUES
('Produit Premium', 'produit-premium', 
'Description complète du produit premium avec toutes ses caractéristiques et avantages.',
'Produit de haute qualité', 99.99, 'PROD001', 50, 3, 'actif'),
('Produit Standard', 'produit-standard',
'Description du produit standard, idéal pour un usage quotidien.',
'Produit abordable et fiable', 49.99, 'PROD002', 100, 3, 'actif');

-- =============================================
-- INDEX POUR AMÉLIORER LES PERFORMANCES
-- =============================================

-- Index pour les recherches fréquentes
CREATE INDEX idx_articles_titre ON articles(titre);
CREATE INDEX idx_articles_slug ON articles(slug);
CREATE INDEX idx_articles_statut ON articles(statut);
CREATE INDEX idx_articles_auteur ON articles(auteur_id);
CREATE INDEX idx_articles_categorie ON articles(categorie_id);

CREATE INDEX idx_produits_nom ON produits(nom);
CREATE INDEX idx_produits_slug ON produits(slug);
CREATE INDEX idx_produits_categorie ON produits(categorie_id);
CREATE INDEX idx_produits_statut ON produits(statut);
CREATE INDEX idx_produits_prix ON produits(prix);

CREATE INDEX idx_utilisateurs_email ON utilisateurs(email);
CREATE INDEX idx_utilisateurs_statut ON utilisateurs(statut);

CREATE INDEX idx_commandes_utilisateur ON commandes(utilisateur_id);
CREATE INDEX idx_commandes_statut ON commandes(statut);
CREATE INDEX idx_commandes_date ON commandes(date_commande);

CREATE INDEX idx_commentaires_article ON commentaires(article_id);
CREATE INDEX idx_commentaires_produit ON commentaires(produit_id);
CREATE INDEX idx_commentaires_statut ON commentaires(statut);

-- =============================================
-- VUES UTILES
-- =============================================

-- Vue pour les articles avec informations de l'auteur
CREATE VIEW v_articles_complets AS
SELECT 
    a.id, a.titre, a.slug, a.resume, a.image, a.statut, 
    a.date_publication, a.nombre_vues,
    u.nom as auteur_nom, u.prenom as auteur_prenom,
    c.nom as categorie_nom
FROM articles a
LEFT JOIN utilisateurs u ON a.auteur_id = u.id
LEFT JOIN categories c ON a.categorie_id = c.id;

-- Vue pour les commandes avec détails utilisateur
CREATE VIEW v_commandes_completes AS
SELECT 
    co.id, co.numero_commande, co.montant_total, co.statut, 
    co.date_commande, co.methode_paiement,
    u.nom as client_nom, u.prenom as client_prenom, u.email as client_email
FROM commandes co
JOIN utilisateurs u ON co.utilisateur_id = u.id;

-- =============================================
-- PROCÉDURES STOCKÉES UTILES
-- =============================================

DELIMITER //

-- Procédure pour créer un nouvel utilisateur
CREATE PROCEDURE creer_utilisateur(
    IN p_nom VARCHAR(100),
    IN p_prenom VARCHAR(100),
    IN p_email VARCHAR(150),
    IN p_mot_de_passe VARCHAR(255),
    IN p_role VARCHAR(20)
)
BEGIN
    INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role)
    VALUES (p_nom, p_prenom, p_email, p_mot_de_passe, p_role);
    SELECT LAST_INSERT_ID() as nouvel_id;
END //

-- Procédure pour mettre à jour le stock d'un produit
CREATE PROCEDURE mettre_jour_stock(
    IN p_produit_id INT,
    IN p_quantite INT,
    IN p_operation VARCHAR(10) -- 'ajouter' ou 'retirer'
)
BEGIN
    IF p_operation = 'ajouter' THEN
        UPDATE produits SET stock = stock + p_quantite WHERE id = p_produit_id;
    ELSEIF p_operation = 'retirer' THEN
        UPDATE produits SET stock = stock - p_quantite WHERE id = p_produit_id;
    END IF;
END //

DELIMITER ;

-- =============================================
-- DÉCLENCHEURS (TRIGGERS)
-- =============================================

-- Trigger pour mettre à jour la date de dernière connexion
DELIMITER //
CREATE TRIGGER avant_mise_jour_utilisateur 
BEFORE UPDATE ON utilisateurs 
FOR EACH ROW
BEGIN
    IF OLD.derniere_connexion != NEW.derniere_connexion THEN
        SET NEW.updated_at = CURRENT_TIMESTAMP;
    END IF;
END //
DELIMITER ;

-- =============================================
-- FIN DU SCRIPT SQL
-- =============================================
