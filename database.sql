-- ============================================================================
-- Script de Création de Base de Données - Site Web Touristique du Burundi
-- ============================================================================
-- Version: 1.0
-- Date: 2024
-- Description: Création des tables, index, contraintes et données initiales
-- ============================================================================

-- Suppression de la base de données si elle existe (pour réinitialisation)
DROP DATABASE IF EXISTS burundi_tourism;

-- Création de la base de données avec encodage UTF-8
CREATE DATABASE burundi_tourism 
    CHARACTER SET utf8mb4 
    COLLATE utf8mb4_unicode_ci;

-- Sélection de la base de données
USE burundi_tourism;

-- ============================================================================
-- TABLE: users
-- Description: Stockage des comptes utilisateurs (membres et administrateurs)
-- ============================================================================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) UNIQUE NOT NULL,
    username VARCHAR(100) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('membre', 'admin') DEFAULT 'membre',
    status ENUM('actif', 'desactive') DEFAULT 'actif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    -- Index pour optimiser les recherches
    INDEX idx_email (email),
    INDEX idx_role (role),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- TABLE: categories
-- Description: Catégories des sites touristiques
-- ============================================================================
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) UNIQUE NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    -- Index pour optimiser les recherches par slug
    INDEX idx_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- TABLE: articles
-- Description: Articles touristiques décrivant les sites du Burundi
-- ============================================================================
CREATE TABLE articles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    description TEXT NOT NULL,
    category_id INT NOT NULL,
    main_image VARCHAR(255),
    latitude DECIMAL(10, 8) NULL,
    longitude DECIMAL(11, 8) NULL,
    location_name VARCHAR(255) NULL,
    status ENUM('brouillon', 'publie') DEFAULT 'publie',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    -- Contrainte d'intégrité référentielle
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT,
    
    -- Index pour optimiser les recherches
    INDEX idx_category (category_id),
    INDEX idx_status (status),
    INDEX idx_slug (slug),
    
    -- Index fulltext pour la recherche textuelle
    FULLTEXT INDEX idx_search (title, description)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- TABLE: article_images
-- Description: Images associées aux articles touristiques
-- ============================================================================
CREATE TABLE article_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    article_id INT NOT NULL,
    filename VARCHAR(255) NOT NULL,
    caption VARCHAR(255),
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    -- Contrainte d'intégrité référentielle avec suppression en cascade
    FOREIGN KEY (article_id) REFERENCES articles(id) ON DELETE CASCADE,
    
    -- Index pour optimiser les recherches par article
    INDEX idx_article (article_id),
    INDEX idx_display_order (display_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- TABLE: comments
-- Description: Commentaires publiés par les membres sur les articles
-- ============================================================================
CREATE TABLE comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    article_id INT NOT NULL,
    user_id INT NOT NULL,
    content TEXT NOT NULL,
    status ENUM('en_attente', 'approuve', 'rejete') DEFAULT 'approuve',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    -- Contraintes d'intégrité référentielle avec suppression en cascade
    FOREIGN KEY (article_id) REFERENCES articles(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    
    -- Index pour optimiser les recherches
    INDEX idx_article (article_id),
    INDEX idx_user (user_id),
    INDEX idx_status (status),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- TABLE: contact_messages
-- Description: Messages envoyés via le formulaire de contact
-- ============================================================================
CREATE TABLE contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL,
    subject VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    status ENUM('non_lu', 'lu', 'archive') DEFAULT 'non_lu',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    -- Index pour optimiser les recherches
    INDEX idx_status (status),
    INDEX idx_created (created_at),
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- TABLE: sessions
-- Description: Gestion avancée des sessions utilisateur (optionnel)
-- ============================================================================
CREATE TABLE sessions (
    id VARCHAR(128) PRIMARY KEY,
    user_id INT,
    data TEXT,
    last_activity TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    -- Contrainte d'intégrité référentielle avec suppression en cascade
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    
    -- Index pour optimiser le nettoyage des sessions expirées
    INDEX idx_last_activity (last_activity),
    INDEX idx_user (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- DONNÉES INITIALES
-- ============================================================================

-- ============================================================================
-- DONNÉES INITIALES EN FRANÇAIS
-- ============================================================================

-- Insertion des catégories de sites touristiques
INSERT INTO categories (name, slug, description) VALUES
('Lacs et Plages', 'lacs-et-plages', 'Découvrez les magnifiques lacs et plages du Burundi, dont le célèbre Lac Tanganyika'),
('Parcs Nationaux', 'parcs-nationaux', 'Explorez les parcs nationaux et réserves naturelles abritant une faune et flore exceptionnelles'),
('Sites Historiques', 'sites-historiques', 'Visitez les monuments et sites d''importance historique du Burundi'),
('Sites Naturels', 'sites-naturels', 'Admirez les merveilles naturelles et paysages exceptionnels du pays'),
('Culture et Patrimoine', 'culture-et-patrimoine', 'Découvrez la richesse culturelle et le patrimoine burundais');

-- Insertion du compte administrateur par défaut
-- Mot de passe: Admin@2024 (À CHANGER IMMÉDIATEMENT après le premier déploiement!)
-- Hash généré avec password_hash('Admin@2024', PASSWORD_DEFAULT)
INSERT INTO users (email, username, password_hash, role, status) VALUES
('admin@burundi-tourism.bi', 'Administrateur', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'active');

-- ============================================================================
-- ARTICLES TOURISTIQUES INITIAUX EN FRANÇAIS
-- ============================================================================

-- Article 1: Lac Tanganyika
INSERT INTO articles (title, slug, description, category_id, latitude, longitude, location_name, status) VALUES
('Lac Tanganyika', 'lac-tanganyika', 
'Le Lac Tanganyika est l''un des plus grands lacs d''Afrique et le deuxième lac le plus profond au monde. Situé à l''ouest du Burundi, ce joyau naturel offre des plages magnifiques, des eaux cristallines et une biodiversité exceptionnelle. 

Activités disponibles:
• Baignade et détente sur les plages de sable fin
• Plongée et snorkeling pour découvrir la faune aquatique unique
• Excursions en bateau pour admirer les paysages
• Observation des oiseaux et de la faune locale
• Dégustation de poissons frais dans les restaurants au bord du lac

Le Lac Tanganyika est un lieu idéal pour se ressourcer et profiter de la beauté naturelle du Burundi. Les couchers de soleil sur le lac sont absolument spectaculaires et offrent des moments inoubliables.', 
1, -3.3731, 29.3600, 'Bujumbura, Burundi', 'publie');

-- Article 2: Source du Nil
INSERT INTO articles (title, slug, description, category_id, latitude, longitude, location_name, status) VALUES
('Source du Nil', 'source-du-nil',
'La Source du Nil, située à Rutovu dans la province de Bururi, est l''une des sources les plus méridionales du plus long fleuve du monde. Ce site historique et naturel revêt une importance capitale tant sur le plan géographique que culturel.

Points d''intérêt:
• Monument commémoratif marquant la source
• Sentiers de randonnée à travers la forêt
• Paysages verdoyants et cascades naturelles
• Aire de pique-nique aménagée
• Centre d''information sur l''histoire du Nil

La visite de la Source du Nil est une expérience unique qui permet de se connecter avec l''histoire et la géographie africaine. Le site est entouré d''une végétation luxuriante et offre un cadre paisible pour la contemplation et la découverte.', 
4, -3.9375, 29.9167, 'Rutovu, Bururi, Burundi', 'publie');

-- Article 3: Parc National de la Kibira
INSERT INTO articles (title, slug, description, category_id, latitude, longitude, location_name, status) VALUES
('Parc National de la Kibira', 'parc-national-kibira',
'Le Parc National de la Kibira est l''une des dernières forêts tropicales de montagne d''Afrique centrale. S''étendant sur plus de 40 000 hectares, ce parc abrite une biodiversité remarquable et des paysages à couper le souffle.

Faune et Flore:
• Singes colobes et chimpanzés
• Plus de 200 espèces d''oiseaux, dont plusieurs endémiques
• Orchidées rares et plantes médicinales
• Arbres centenaires et bambous géants

Activités:
• Randonnées guidées à travers la forêt
• Observation de la faune et des oiseaux
• Découverte des plantations de thé environnantes
• Camping et hébergement en écolodge
• Visites culturelles dans les villages avoisinants

Le Parc de la Kibira offre une expérience immersive dans la nature sauvage burundaise, idéale pour les amoureux de l''écotourisme et de l''aventure.', 
2, -2.8500, 29.5000, 'Province de Bubanza, Burundi', 'publie');

-- Article 4: Parc National de la Ruvubu
INSERT INTO articles (title, slug, description, category_id, latitude, longitude, location_name, status) VALUES
('Parc National de la Ruvubu', 'parc-national-ruvubu',
'Le Parc National de la Ruvubu est le plus grand parc national du Burundi, s''étendant le long de la rivière Ruvubu. Ce sanctuaire de la faune sauvage offre des paysages de savane, de forêts galeries et de zones humides.

Animaux à observer:
• Hippopotames dans la rivière Ruvubu
• Crocodiles du Nil
• Buffles et antilopes
• Phacochères et babouins
• Nombreuses espèces d''oiseaux aquatiques

Expériences proposées:
• Safaris en 4x4 avec guides expérimentés
• Observation de la faune depuis des points de vue aménagés
• Excursions en bateau sur la rivière
• Pêche sportive (avec permis)
• Photographie animalière

Le Parc de la Ruvubu est une destination incontournable pour découvrir la faune africaine dans son habitat naturel. Les safaris au lever et au coucher du soleil offrent les meilleures opportunités d''observation.', 
2, -3.1667, 30.2500, 'Province de Ruyigi, Burundi', 'publie');

-- ============================================================================
-- VUES UTILES (Optionnel)
-- ============================================================================

-- Vue pour les articles avec informations de catégorie
CREATE VIEW v_articles_with_category AS
SELECT 
    a.id,
    a.title,
    a.slug,
    a.description,
    a.main_image,
    a.status,
    a.created_at,
    a.updated_at,
    c.id AS category_id,
    c.name AS category_name,
    c.slug AS category_slug
FROM articles a
INNER JOIN categories c ON a.category_id = c.id;

-- Vue pour les commentaires avec informations utilisateur et article
CREATE VIEW v_comments_with_details AS
SELECT 
    co.id,
    co.content,
    co.status,
    co.created_at,
    u.id AS user_id,
    u.username,
    u.email AS user_email,
    a.id AS article_id,
    a.title AS article_title,
    a.slug AS article_slug
FROM comments co
INNER JOIN users u ON co.user_id = u.id
INNER JOIN articles a ON co.article_id = a.id;

-- ============================================================================
-- PROCÉDURES STOCKÉES UTILES (Optionnel)
-- ============================================================================

DELIMITER //

-- Procédure pour nettoyer les sessions expirées (plus de 24 heures)
CREATE PROCEDURE clean_expired_sessions()
BEGIN
    DELETE FROM sessions 
    WHERE last_activity < DATE_SUB(NOW(), INTERVAL 24 HOUR);
END //

-- Procédure pour obtenir les statistiques du site
CREATE PROCEDURE get_site_statistics()
BEGIN
    SELECT 
        (SELECT COUNT(*) FROM users WHERE role = 'member') AS total_members,
        (SELECT COUNT(*) FROM articles WHERE status = 'published') AS total_articles,
        (SELECT COUNT(*) FROM comments WHERE status = 'approved') AS total_comments,
        (SELECT COUNT(*) FROM contact_messages WHERE status = 'unread') AS unread_messages,
        (SELECT COUNT(*) FROM article_images) AS total_images;
END //

DELIMITER ;

-- ============================================================================
-- ÉVÉNEMENTS PLANIFIÉS (Optionnel - nécessite l'activation de l'event scheduler)
-- ============================================================================

-- Activer le scheduler d'événements
-- SET GLOBAL event_scheduler = ON;

-- Événement pour nettoyer automatiquement les sessions expirées chaque jour
-- CREATE EVENT IF NOT EXISTS clean_sessions_daily
-- ON SCHEDULE EVERY 1 DAY
-- STARTS CURRENT_TIMESTAMP
-- DO
--     CALL clean_expired_sessions();

-- ============================================================================
-- NOTES DE SÉCURITÉ
-- ============================================================================
-- 1. Changer le mot de passe administrateur après le premier déploiement
-- 2. Créer un utilisateur MySQL dédié avec privilèges limités pour l'application
-- 3. Ne jamais utiliser le compte root MySQL en production
-- 4. Sauvegarder régulièrement la base de données
-- 5. Activer les logs binaires pour la récupération en cas de problème
-- ============================================================================

-- Affichage d'un message de confirmation
SELECT 'Base de données créée avec succès!' AS message,
       'Compte admin: admin@burundi-tourism.bi' AS admin_email,
       'Mot de passe: Admin@2024 (À CHANGER!)' AS admin_password;
