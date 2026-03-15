-- Ajout des colonnes pour la localisation GPS
ALTER TABLE articles 
ADD COLUMN latitude DECIMAL(10, 8) NULL AFTER main_image,
ADD COLUMN longitude DECIMAL(11, 8) NULL AFTER latitude,
ADD COLUMN location_name VARCHAR(255) NULL AFTER longitude;

-- Mise à jour des articles existants avec leurs coordonnées GPS

-- Lac Tanganyika
UPDATE articles SET 
    latitude = -3.3708,
    longitude = 29.3559,
    location_name = 'Lac Tanganyika, Bujumbura'
WHERE slug = 'lac-tanganyika';

-- Source du Nil
UPDATE articles SET 
    latitude = -3.9486,
    longitude = 29.8794,
    location_name = 'Rutovu, Bururi'
WHERE slug = 'source-du-nil';

-- Parc National de la Kibira
UPDATE articles SET 
    latitude = -2.8333,
    longitude = 29.5000,
    location_name = 'Parc National de la Kibira'
WHERE slug = 'parc-national-kibira';

-- Parc National de la Ruvubu
UPDATE articles SET 
    latitude = -3.1667,
    longitude = 30.2500,
    location_name = 'Parc National de la Ruvubu'
WHERE slug = 'parc-national-ruvubu';
