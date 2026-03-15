# Ajout des Cartes Google Maps

## Modifications effectuées

### 1. Base de données
- ✅ Ajout de 3 colonnes à la table `articles`:
  - `latitude` (DECIMAL 10,8) - Latitude GPS
  - `longitude` (DECIMAL 11,8) - Longitude GPS
  - `location_name` (VARCHAR 255) - Nom de la localisation

### 2. Coordonnées GPS ajoutées

| Site Touristique | Latitude | Longitude | Localisation |
|------------------|----------|-----------|--------------|
| Lac Tanganyika | -3.3731 | 29.3600 | Bujumbura, Burundi |
| Source du Nil | -3.9375 | 29.9167 | Rutovu, Bururi, Burundi |
| Parc National de la Kibira | -2.8500 | 29.5000 | Province de Bubanza, Burundi |
| Parc National de la Ruvubu | -3.1667 | 30.2500 | Province de Ruyigi, Burundi |

### 3. Pages modifiées

#### `index.php` (Page d'accueil)
- Ajout d'une carte interactive du Burundi
- Lien vers Google Maps pour explorer le pays

#### `pages/site-detail.php` (Détail d'un site)
- Affichage de la carte Google Maps avec la localisation exacte
- Coordonnées GPS affichées
- Bouton "Obtenir l'itinéraire" qui ouvre Google Maps avec directions

#### `css/style.css`
- Styles pour les cartes (`.location-section`, `.map-container`, `.burundi-map`)
- Design responsive pour mobile

## Installation

### Si vous avez déjà créé la base de données:

1. Ouvrez phpMyAdmin
2. Sélectionnez la base `burundi_tourism`
3. Allez dans l'onglet "SQL"
4. Copiez et exécutez le contenu du fichier `update_add_maps.sql`

### Si vous créez une nouvelle base de données:

1. Supprimez l'ancienne base (si elle existe)
2. Importez le fichier `database.sql` mis à jour
3. Les coordonnées GPS seront automatiquement incluses

## Fonctionnalités

### Sur la page d'accueil:
- 🗺️ Carte interactive du Burundi
- Lien pour explorer sur Google Maps

### Sur chaque page de site touristique:
- 📍 Carte Google Maps intégrée avec la localisation exacte
- 🧭 Coordonnées GPS affichées
- 🚗 Bouton "Obtenir l'itinéraire" pour la navigation

## Personnalisation

Pour ajouter des coordonnées GPS à un nouveau site:

```sql
INSERT INTO articles (title, slug, description, category_id, latitude, longitude, location_name, status) 
VALUES (
    'Nom du site',
    'nom-du-site',
    'Description...',
    1,
    -3.1234,  -- Latitude
    29.5678,  -- Longitude
    'Ville, Province, Burundi',
    'publie'
);
```

## Notes

- Les cartes utilisent Google Maps Embed (gratuit, pas besoin d'API key)
- Les cartes sont responsive et s'adaptent aux mobiles
- Le bouton "Obtenir l'itinéraire" ouvre Google Maps avec la navigation GPS
