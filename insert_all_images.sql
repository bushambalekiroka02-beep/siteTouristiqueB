-- Insertion de toutes les images dans la table article_images
-- Les images secondaires seront affichées dans une galerie sur chaque page de site

-- Lac Tanganyika (ID = 1)
INSERT INTO article_images (article_id, filename, caption, display_order) VALUES
(1, 'lac-tanganyika.jpg', 'Vue panoramique du Lac Tanganyika', 1),
(1, 'lac-tanganyika2.jpg', 'Plage du Lac Tanganyika', 2),
(1, 'lac-tanganyika3.jpg', 'Coucher de soleil sur le lac', 3),
(1, 'lac-tanganyika4.jpg', 'Activités nautiques', 4);

-- Source du Nil (ID = 2)
INSERT INTO article_images (article_id, filename, caption, display_order) VALUES
(2, 'source-du-nil.jpg', 'Monument de la Source du Nil', 1),
(2, 'source-du-nil2.jpg', 'La source historique', 2),
(2, 'source-du-nil3.jpg', 'Sentiers de randonnée', 3),
(2, 'source-du-nil4.jpg', 'Végétation luxuriante', 4);

-- Parc National de la Kibira (ID = 3)
INSERT INTO article_images (article_id, filename, caption, display_order) VALUES
(3, 'parc-kibira.jpg', 'Forêt tropicale de la Kibira', 1),
(3, 'parc-kibira2.jpg', 'Faune du parc', 2),
(3, 'parc-kibira3.jpg', 'Sentiers dans la forêt', 3);

-- Parc National de la Ruvubu (ID = 4)
INSERT INTO article_images (article_id, filename, caption, display_order) VALUES
(4, 'parc-ruvubu.jpg', 'Paysage du Parc de la Ruvubu', 1),
(4, 'parc-ruvubu2.jpg', 'Animaux sauvages', 2),
(4, 'parc-ruvubu3.jpg', 'Rivière Ruvubu', 3);

-- Vérification
SELECT a.title, ai.filename, ai.caption 
FROM article_images ai 
JOIN articles a ON ai.article_id = a.id 
ORDER BY ai.article_id, ai.display_order;
