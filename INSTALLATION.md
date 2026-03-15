# Guide d'Installation - Site Touristique du Burundi

## Prérequis

- **Serveur Web**: Apache 2.4+ ou Nginx
- **PHP**: Version 7.4 ou supérieure
- **MySQL**: Version 5.7 ou supérieure
- **Extensions PHP requises**:
  - PDO
  - pdo_mysql
  - gd (pour manipulation d'images)
  - fileinfo
  - mbstring

## Installation Étape par Étape

### 1. Télécharger le Projet

Placez tous les fichiers du projet dans votre répertoire web (par exemple: `/var/www/html/burundi-tourism/` ou `C:\xampp\htdocs\burundi-tourism\`)

### 2. Configurer la Base de Données

#### A. Créer la base de données

```bash
mysql -u root -p < database.sql
```

Ou via phpMyAdmin:
1. Ouvrez phpMyAdmin
2. Cliquez sur "Importer"
3. Sélectionnez le fichier `database.sql`
4. Cliquez sur "Exécuter"

#### B. Configurer les identifiants

Éditez le fichier `config.php` et modifiez les constantes de connexion:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'burundi_tourism');
define('DB_USER', 'votre_utilisateur');
define('DB_PASS', 'votre_mot_de_passe');
```

### 3. Configurer les Permissions

#### Sur Linux/Mac:

```bash
# Permissions des dossiers
chmod 755 css js images includes pages cache logs

# Permissions des fichiers
chmod 644 *.php includes/*.php pages/*.php

# Permissions d'écriture pour uploads et logs
chmod 775 images/uploads logs cache
chmod 664 logs/*.log
```

#### Sur Windows:

Donnez les permissions d'écriture aux dossiers:
- `images/uploads`
- `logs`
- `cache`

### 4. Télécharger les Images

Suivez le guide dans `IMAGES_GUIDE.md` pour télécharger et placer les images des sites touristiques.

### 5. Configuration Apache

Assurez-vous que le fichier `.htaccess` est activé. Dans votre configuration Apache:

```apache
<Directory "/var/www/html/burundi-tourism">
    AllowOverride All
    Require all granted
</Directory>
```

Activez mod_rewrite:
```bash
sudo a2enmod rewrite
sudo systemctl restart apache2
```

### 6. Tester l'Installation

1. Ouvrez votre navigateur
2. Accédez à: `http://localhost/burundi-tourism/`
3. Vous devriez voir la page d'accueil

### 7. Connexion Administrateur

**Email**: admin@burundi-tourism.bi  
**Mot de passe**: Admin@2024

⚠️ **IMPORTANT**: Changez ce mot de passe immédiatement après la première connexion!

## Configuration pour la Production

### 1. Modifier config.php

```php
define('ENVIRONMENT', 'production');
```

### 2. Sécuriser les Fichiers Sensibles

```bash
chmod 600 config.php
chmod 600 database.sql
```

### 3. Activer HTTPS

Obtenez un certificat SSL (Let's Encrypt recommandé) et configurez Apache/Nginx pour HTTPS.

### 4. Configurer les Sauvegardes

Créez un script de sauvegarde automatique de la base de données:

```bash
#!/bin/bash
mysqldump -u root -p burundi_tourism > backup_$(date +%Y%m%d).sql
```

### 5. Optimiser les Performances

- Activez le cache PHP (OPcache)
- Configurez la compression Gzip (déjà dans .htaccess)
- Optimisez les images
- Configurez un CDN si nécessaire

## Dépannage

### Erreur de connexion à la base de données

- Vérifiez les identifiants dans `config.php`
- Assurez-vous que MySQL est démarré
- Vérifiez que l'utilisateur a les permissions nécessaires

### Images ne s'affichent pas

- Vérifiez les permissions du dossier `images/`
- Vérifiez que les images existent dans les bons dossiers
- Consultez `IMAGES_GUIDE.md`

### Erreur 500

- Vérifiez les logs Apache: `/var/log/apache2/error.log`
- Vérifiez les logs PHP dans `logs/errors.log`
- Assurez-vous que toutes les extensions PHP sont installées

### Le menu ne fonctionne pas sur mobile

- Vérifiez que les fichiers JavaScript sont chargés
- Ouvrez la console du navigateur pour voir les erreurs
- Vérifiez que `js/main.js` est accessible

## Support

Pour toute question ou problème:
1. Consultez la documentation dans le dossier du projet
2. Vérifiez les logs d'erreurs
3. Contactez l'administrateur système

## Mise à Jour

Pour mettre à jour le site:
1. Sauvegardez la base de données
2. Sauvegardez les fichiers uploadés (`images/uploads/`)
3. Remplacez les fichiers du projet
4. Exécutez les scripts de migration si nécessaire
5. Testez toutes les fonctionnalités

---

**Version**: 1.0.0  
**Date**: 2024
