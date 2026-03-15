# Guide de Démarrage Rapide

## 🚀 Installation en 5 Étapes

### Étape 1: Vérifier la Configuration
Visitez: `http://localhost/siteTouristiqueB/verify_setup.php`

Cette page vous montrera ce qui manque.

### Étape 2: Exécuter les Scripts SQL

Dans phpMyAdmin, exécutez dans cet ordre:

1. **database.sql** - Crée toute la base de données
2. **update_add_maps.sql** - Ajoute les coordonnées GPS
3. **update_images.sql** - Associe les images principales
4. **insert_all_images.sql** - Ajoute toutes les images de galerie

### Étape 3: Créer un Compte Admin

**Option A: Utiliser la page web**
- Visitez: `http://localhost/siteTouristiqueB/create_admin.php`
- Remplissez le formulaire
- ⚠️ Supprimez le fichier `create_admin.php` après utilisation!

**Option B: Utiliser le script SQL**
- Exécutez `fix_admin.sql` dans phpMyAdmin
- Email: `admin@burundi-tourism.bi`
- Mot de passe: `Admin@2024`

### Étape 4: Vérifier à Nouveau
Retournez sur `verify_setup.php` - tout devrait être ✅

### Étape 5: Tester le Site

1. **Page d'accueil**: `http://localhost/siteTouristiqueB/`
2. **Sites touristiques**: Cliquez sur "Explorer les Sites"
3. **Détails d'un site**: Cliquez sur un site pour voir:
   - La description
   - La galerie de photos
   - La carte GPS
   - Les commentaires
4. **Connexion admin**: `http://localhost/siteTouristiqueB/connexion.php`
5. **Dashboard admin**: `http://localhost/siteTouristiqueB/pages/admin/dashboard.php`

## 📁 Fichiers Utiles

- `verify_setup.php` - Vérifier la configuration
- `create_admin.php` - Créer un administrateur
- `test.php` - Tester la base de données

## ❓ Problèmes Courants

### "Je ne vois pas les images"
- Vérifiez que les images sont dans `images/uploads/`
- Exécutez: `cp images/sites/*.jpg images/uploads/`

### "Je ne peux pas me connecter en admin"
- Vérifiez que le statut est 'actif' (pas 'active')
- Utilisez `create_admin.php` pour créer un nouveau compte

### "Les cartes GPS ne s'affichent pas"
- Exécutez `update_add_maps.sql`
- Vérifiez que les colonnes latitude/longitude existent

### "La galerie est vide"
- Exécutez `insert_all_images.sql`
- Vérifiez la table `article_images`

## 🎯 Fonctionnalités

✅ 4 sites touristiques avec descriptions
✅ 14 images dans les galeries
✅ Cartes GPS interactives
✅ Système de commentaires
✅ Formulaire de contact
✅ Interface d'administration
✅ Gestion des articles

## 🔒 Sécurité

Après l'installation:
1. Supprimez `create_admin.php`
2. Supprimez `verify_setup.php`
3. Supprimez `test.php`
4. Changez le mot de passe admin
5. Mettez `ENVIRONMENT` à 'production' dans `config.php`
