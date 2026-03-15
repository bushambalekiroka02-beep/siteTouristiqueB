# Configuration des Permissions

## Permissions Requises

### Sur Linux/Unix/Mac

Pour configurer les permissions appropriées sur un système Linux/Unix :

```bash
# Permissions pour les dossiers (755 - rwxr-xr-x)
find . -type d -exec chmod 755 {} \;

# Permissions pour les fichiers (644 - rw-r--r--)
find . -type f -exec chmod 644 {} \;

# Permissions spéciales pour les dossiers d'écriture
chmod 775 logs/
chmod 775 cache/
chmod 775 images/uploads/
```

### Sur Windows

Sur Windows, les permissions sont gérées via NTFS. Assurez-vous que :

- Le serveur web (Apache/IIS) a les droits de lecture sur tous les fichiers
- Le serveur web a les droits d'écriture sur les dossiers suivants :
  - `/logs/` - pour l'écriture des fichiers de log
  - `/cache/` - pour la mise en cache
  - `/images/uploads/` - pour l'upload d'images

### Vérification des Permissions

Après configuration, vérifiez que :

1. ✓ Les dossiers sont accessibles en lecture et exécution (755)
2. ✓ Les fichiers sont accessibles en lecture (644)
3. ✓ Les dossiers logs/, cache/ et images/uploads/ sont accessibles en écriture
4. ✓ Le serveur web peut lire tous les fichiers PHP
5. ✓ Le serveur web peut écrire dans les dossiers spécifiés

## Structure des Dossiers

```
/site-tourisme-burundi/
├── /css/                    [755] Feuilles de style
├── /js/                     [755] Scripts JavaScript
├── /images/                 [755] Images
│   ├── /sites/             [755] Images des sites touristiques
│   ├── /uploads/           [775] Images uploadées (écriture requise)
│   └── /assets/            [755] Images du design
├── /includes/              [755] Fichiers PHP réutilisables
├── /pages/                 [755] Pages du site
│   └── /admin/            [755] Pages d'administration
├── /logs/                  [775] Fichiers de logs (écriture requise)
└── /cache/                 [775] Fichiers de cache (écriture requise)
```

## Notes de Sécurité

- Ne jamais donner les permissions 777 (lecture/écriture/exécution pour tous)
- Limiter les permissions d'écriture aux dossiers strictement nécessaires
- S'assurer que les fichiers de configuration ne sont pas accessibles publiquement
- Protéger le dossier /includes/ via .htaccess si nécessaire
