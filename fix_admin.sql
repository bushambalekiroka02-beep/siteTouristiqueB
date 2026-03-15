-- Correction du compte administrateur
-- Le problème: le statut est 'active' au lieu de 'actif'

-- Supprimer l'ancien compte admin s'il existe
DELETE FROM users WHERE email = 'admin@burundi-tourism.bi';

-- Créer un nouveau compte admin avec le bon statut
-- Mot de passe: Admin@2024
INSERT INTO users (email, username, password_hash, role, status) VALUES
('admin@burundi-tourism.bi', 'Administrateur', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'actif');

-- Vérification
SELECT * FROM users WHERE email = 'admin@burundi-tourism.bi';
