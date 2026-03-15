# Guide de Téléchargement des Images - Site Touristique du Burundi

## Images Requises

Pour que le site fonctionne correctement, vous devez télécharger et placer les images suivantes dans les dossiers appropriés.

### 1. Lac Tanganyika
**Dossier**: `images/sites/`
**Nom du fichier**: `lac-tanganyika.jpg`
**Sources recommandées**:
- Recherche Google Images: "Lac Tanganyika Burundi"
- Unsplash: https://unsplash.com/s/photos/lake-tanganyika
- Pixabay: https://pixabay.com/images/search/burundi/
- Wikimedia Commons: https://commons.wikimedia.org/wiki/Category:Lake_Tanganyika

**Description**: Le Lac Tanganyika est le deuxième lac le plus profond au monde et borde le Burundi à l'ouest.

### 2. Source du Nil
**Dossier**: `images/sites/`
**Nom du fichier**: `source-du-nil.jpg`
**Sources recommandées**:
- Recherche: "Source du Nil Burundi" ou "Nile Source Burundi"
- La source la plus méridionale du Nil se trouve à Rutovu, Burundi

### 3. Parc National de la Kibira
**Dossier**: `images/sites/`
**Nom du fichier**: `parc-kibira.jpg`
**Sources recommandées**:
- Recherche: "Kibira National Park Burundi"
- Images de forêt tropicale montagnarde
- Faune: singes, oiseaux endémiques

### 4. Parc National de la Ruvubu
**Dossier**: `images/sites/`
**Nom du fichier**: `parc-ruvubu.jpg`
**Sources recommandées**:
- Recherche: "Ruvubu National Park Burundi"
- Images de savane, hippopotames, crocodiles

### 5. Image Hero (Page d'accueil)
**Dossier**: `images/assets/`
**Nom du fichier**: `hero-burundi.jpg`
**Description**: Image panoramique du Burundi (paysage, lac, ou montagne)
**Dimensions recommandées**: 1920x800px

### 6. Logo/Drapeau
**Dossier**: `images/assets/`
**Nom du fichier**: `burundi-flag.png`
**Source**: Drapeau du Burundi (🇧🇮)

## Instructions de Téléchargement

### Méthode 1: Téléchargement Manuel
1. Visitez les sites recommandés ci-dessus
2. Téléchargez les images (vérifiez les licences - préférez les images libres de droits)
3. Renommez les fichiers selon les noms indiqués
4. Placez-les dans les dossiers appropriés

### Méthode 2: Images Placeholder
Si vous voulez tester rapidement le site, utilisez des images placeholder:
- https://placehold.co/800x600/2E7D32/FFFFFF/png?text=Lac+Tanganyika
- https://placehold.co/800x600/1976D2/FFFFFF/png?text=Source+du+Nil
- https://placehold.co/800x600/388E3C/FFFFFF/png?text=Parc+Kibira
- https://placehold.co/800x600/689F38/FFFFFF/png?text=Parc+Ruvubu

### Méthode 3: Utiliser des APIs d'images gratuites
```bash
# Exemple avec curl (à adapter)
curl -o images/sites/lac-tanganyika.jpg "https://source.unsplash.com/800x600/?lake,africa"
curl -o images/sites/source-du-nil.jpg "https://source.unsplash.com/800x600/?river,africa"
curl -o images/sites/parc-kibira.jpg "https://source.unsplash.com/800x600/?forest,africa"
curl -o images/sites/parc-ruvubu.jpg "https://source.unsplash.com/800x600/?savanna,africa"
```

## Optimisation des Images

Après téléchargement, optimisez les images:

1. **Redimensionner**: Maximum 1200px de largeur
2. **Compresser**: Utilisez TinyPNG ou ImageOptim
3. **Format**: JPEG pour photos, PNG pour logos
4. **Qualité**: 80-85% pour un bon compromis taille/qualité

## Commandes d'optimisation (optionnel)

Si vous avez ImageMagick installé:
```bash
# Redimensionner et optimiser
mogrify -resize 1200x -quality 85 images/sites/*.jpg
mogrify -resize 1920x800 -quality 85 images/assets/hero-burundi.jpg
```

## Vérification

Après avoir ajouté les images, vérifiez:
- [ ] Les 4 images des sites touristiques sont dans `images/sites/`
- [ ] L'image hero est dans `images/assets/`
- [ ] Les images s'affichent correctement sur le site
- [ ] La taille totale des images est raisonnable (< 5 Mo au total)

## Note Importante sur les Droits d'Auteur

⚠️ **Attention**: Assurez-vous d'avoir le droit d'utiliser les images que vous téléchargez.

Sources d'images libres de droits recommandées:
- Unsplash (licence gratuite)
- Pixabay (licence gratuite)
- Pexels (licence gratuite)
- Wikimedia Commons (vérifier la licence de chaque image)

Évitez d'utiliser des images protégées par copyright sans autorisation.
