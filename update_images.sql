-- Mise à jour des images des articles avec les images du dossier images/sites
-- Note: Les images doivent être copiées de images/sites vers images/uploads

-- Lac Tanganyika
UPDATE articles SET main_image = 'lac-tanganyika.jpg' WHERE slug = 'lac-tanganyika';

-- Source du Nil
UPDATE articles SET main_image = 'source-du-nil.jpg' WHERE slug = 'source-du-nil';

-- Parc National de la Kibira
UPDATE articles SET main_image = 'parc-kibira.jpg' WHERE slug = 'parc-national-kibira';

-- Parc National de la Ruvubu
UPDATE articles SET main_image = 'parc-ruvubu.jpg' WHERE slug = 'parc-national-ruvubu';

-- Vérification
SELECT id, title, main_image FROM articles;
