# Document de Conception Technique - Site Web Touristique du Burundi

## Vue d'Ensemble

Le site web touristique du Burundi est une application web dynamique construite avec PHP et MySQL qui permet aux visiteurs de découvrir les attractions touristiques du pays. Le système offre une interface publique pour consulter les sites touristiques et une zone membre pour publier des commentaires. Les administrateurs disposent d'outils de gestion de contenu et de modération.

### Objectifs de Conception

- Architecture modulaire avec séparation claire des responsabilités
- Sécurité renforcée contre les vulnérabilités web courantes (SQL injection, XSS, CSRF)
- Interface responsive adaptée aux mobiles, tablettes et ordinateurs
- Performance optimisée avec mise en cache et optimisation des requêtes
- Code maintenable suivant les bonnes pratiques PHP

### Technologies

- **Frontend**: HTML5, CSS3, JavaScript vanilla
- **Backend**: PHP 7.4+ (orienté procédural avec includes modulaires)
- **Base de données**: MySQL 5.7+
- **Serveur web**: Apache avec mod_rewrite

## Architecture

### Architecture Globale

Le système suit une architecture en couches avec séparation des préoccupations:

```
┌─────────────────────────────────────────────────────────┐
│                    Couche Présentation                   │
│  (Pages PHP: index.php, connexion.php, inscription.php) │
└─────────────────────────────────────────────────────────┘
                            │
┌─────────────────────────────────────────────────────────┐
│                   Couche Logique Métier                  │
│     (Includes: auth.php, comments.php, articles.php)    │
└─────────────────────────────────────────────────────────┘
                            │
┌─────────────────────────────────────────────────────────┐
│                    Couche Accès Données                  │
│              (database.php, requêtes SQL)                │
└─────────────────────────────────────────────────────────┘
                            │
┌─────────────────────────────────────────────────────────┐
│                    Base de Données MySQL                 │
└─────────────────────────────────────────────────────────┘
```

### Structure des Répertoires

```
/site-tourisme-burundi/
├── index.php                 # Page d'accueil
├── connexion.php             # Page de connexion
├── inscription.php           # Page d'inscription
├── deconnexion.php          # Script de déconnexion
├── config.php               # Configuration globale
├── database.sql             # Script de création de la base
│
├── /css/
│   ├── style.css            # Styles principaux
│   └── responsive.css       # Styles responsive
│
├── /js/
│   ├── main.js              # Scripts principaux
│   └── validation.js        # Validation côté client
│
├── /images/
│   ├── /sites/              # Images des sites touristiques
│   ├── /uploads/            # Images uploadées par admin
│   └── /assets/             # Images du design
│
├── /includes/
│   ├── header.php           # En-tête commun
│   ├── footer.php           # Pied de page commun
│   ├── nav.php              # Menu de navigation
│   ├── database.php         # Connexion base de données
│   ├── auth.php             # Fonctions d'authentification
│   ├── security.php         # Fonctions de sécurité
│   ├── comments.php         # Gestion des commentaires
│   └── articles.php         # Gestion des articles
│
└── /pages/
    ├── sites.php            # Liste des sites touristiques
    ├── site-detail.php      # Détail d'un site
    ├── galerie.php          # Galerie photos
    ├── contact.php          # Formulaire de contact
    └── /admin/
        ├── dashboard.php    # Tableau de bord admin
        ├── articles.php     # Gestion des articles
        ├── comments.php     # Modération des commentaires
        ├── users.php        # Gestion des utilisateurs
        └── messages.php     # Messages de contact
```

### Flux de Traitement des Requêtes

1. **Requête entrante** → Apache reçoit la requête HTTP
2. **Routage** → Le fichier PHP approprié est chargé
3. **Initialisation** → Inclusion de config.php et démarrage de session
4. **Authentification** → Vérification de la session utilisateur si nécessaire
5. **Traitement** → Exécution de la logique métier (includes/)
6. **Accès données** → Requêtes SQL via PDO avec requêtes préparées
7. **Rendu** → Génération HTML avec header.php et footer.php
8. **Réponse** → Envoi de la page HTML au navigateur

## Composants et Interfaces

### 1. Système d'Authentification (auth.php)

**Fonctions principales:**

```php
// Inscription d'un nouvel utilisateur
function register_user($email, $username, $password)
// Retourne: ['success' => bool, 'message' => string, 'user_id' => int]

// Connexion d'un utilisateur
function login_user($email, $password)
// Retourne: ['success' => bool, 'message' => string, 'user' => array]

// Vérification de session active
function is_logged_in()
// Retourne: bool

// Récupération de l'utilisateur courant
function get_current_user()
// Retourne: array|null

// Vérification des privilèges admin
function is_admin()
// Retourne: bool

// Déconnexion
function logout_user()
// Retourne: void
```

**Flux d'authentification:**

```
Inscription:
Utilisateur → Formulaire → Validation → Hash password (password_hash) 
→ Insertion DB → Création session → Redirection

Connexion:
Utilisateur → Formulaire → Validation → Vérification password (password_verify)
→ Création session → Redirection

Vérification:
Chaque page protégée → is_logged_in() → Autorisation/Redirection
```

### 2. Gestion des Commentaires (comments.php)

**Fonctions principales:**

```php
// Ajouter un commentaire
function add_comment($article_id, $user_id, $content)
// Retourne: ['success' => bool, 'message' => string, 'comment_id' => int]

// Récupérer les commentaires d'un article
function get_comments_by_article($article_id, $limit = 50)
// Retourne: array de commentaires

// Supprimer un commentaire (admin)
function delete_comment($comment_id)
// Retourne: ['success' => bool, 'message' => string]

// Récupérer tous les commentaires (admin)
function get_all_comments($page = 1, $per_page = 20)
// Retourne: ['comments' => array, 'total' => int, 'pages' => int]
```

### 3. Gestion des Articles (articles.php)

**Fonctions principales:**

```php
// Créer un article (admin)
function create_article($title, $description, $category, $images)
// Retourne: ['success' => bool, 'message' => string, 'article_id' => int]

// Modifier un article (admin)
function update_article($article_id, $title, $description, $category, $images)
// Retourne: ['success' => bool, 'message' => string]

// Supprimer un article (admin)
function delete_article($article_id)
// Retourne: ['success' => bool, 'message' => string]

// Récupérer tous les articles
function get_all_articles($category = null)
// Retourne: array d'articles

// Récupérer un article par ID
function get_article_by_id($article_id)
// Retourne: array|null

// Upload d'image
function upload_article_image($file)
// Retourne: ['success' => bool, 'message' => string, 'filename' => string]
```

### 4. Sécurité (security.php)

**Fonctions principales:**

```php
// Génération de token CSRF
function generate_csrf_token()
// Retourne: string

// Validation de token CSRF
function validate_csrf_token($token)
// Retourne: bool

// Nettoyage des entrées utilisateur
function sanitize_input($data)
// Retourne: string

// Validation d'email
function validate_email($email)
// Retourne: bool

// Validation de mot de passe (min 8 caractères)
function validate_password($password)
// Retourne: ['valid' => bool, 'message' => string]

// Échappement HTML pour affichage
function escape_html($data)
// Retourne: string
```

### 5. Connexion Base de Données (database.php)

**Fonctions principales:**

```php
// Obtenir la connexion PDO
function get_db_connection()
// Retourne: PDO

// Exécuter une requête préparée
function execute_query($sql, $params = [])
// Retourne: PDOStatement|false

// Récupérer une ligne
function fetch_one($sql, $params = [])
// Retourne: array|false

// Récupérer plusieurs lignes
function fetch_all($sql, $params = [])
// Retourne: array
```

## Modèles de Données

### Schéma de Base de Données

```sql
-- Table des utilisateurs
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) UNIQUE NOT NULL,
    username VARCHAR(100) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('member', 'admin') DEFAULT 'member',
    status ENUM('active', 'disabled') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des catégories
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) UNIQUE NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des articles touristiques
CREATE TABLE articles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    description TEXT NOT NULL,
    category_id INT NOT NULL,
    main_image VARCHAR(255),
    status ENUM('draft', 'published') DEFAULT 'published',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT,
    INDEX idx_category (category_id),
    INDEX idx_status (status),
    FULLTEXT idx_search (title, description)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des images d'articles
CREATE TABLE article_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    article_id INT NOT NULL,
    filename VARCHAR(255) NOT NULL,
    caption VARCHAR(255),
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (article_id) REFERENCES articles(id) ON DELETE CASCADE,
    INDEX idx_article (article_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des commentaires
CREATE TABLE comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    article_id INT NOT NULL,
    user_id INT NOT NULL,
    content TEXT NOT NULL,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'approved',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (article_id) REFERENCES articles(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_article (article_id),
    INDEX idx_user (user_id),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des messages de contact
CREATE TABLE contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL,
    subject VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    status ENUM('unread', 'read', 'archived') DEFAULT 'unread',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_status (status),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des sessions (optionnel, pour gestion avancée)
CREATE TABLE sessions (
    id VARCHAR(128) PRIMARY KEY,
    user_id INT,
    data TEXT,
    last_activity TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_last_activity (last_activity)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### Relations entre Entités

```
users (1) ──────< (N) comments
articles (1) ────< (N) comments
categories (1) ──< (N) articles
articles (1) ────< (N) article_images
```

### Contraintes d'Intégrité

- **users.email**: UNIQUE, format email valide
- **users.password_hash**: Haché avec password_hash() (bcrypt)
- **articles.slug**: UNIQUE, généré depuis le titre
- **comments**: CASCADE DELETE si article ou user supprimé
- **article_images**: CASCADE DELETE si article supprimé
- **categories**: RESTRICT DELETE si articles associés existent


## Propriétés de Correction

*Une propriété est une caractéristique ou un comportement qui doit être vrai pour toutes les exécutions valides d'un système - essentiellement, une déclaration formelle sur ce que le système doit faire. Les propriétés servent de pont entre les spécifications lisibles par l'homme et les garanties de correction vérifiables par machine.*

### Réflexion sur les Propriétés

Après analyse des critères d'acceptation, plusieurs propriétés peuvent être consolidées pour éviter la redondance:

- **Propriétés 2.3 et 2.4** (enregistrement et affichage des commentaires) peuvent être combinées en une propriété de round-trip
- **Propriétés 3.2 et 3.3** (suppression de commentaire en base et masquage) peuvent être combinées car la suppression implique le masquage
- **Propriétés 4.4 et 10.4** (suppression en cascade) suivent le même pattern et peuvent être généralisées
- **Propriétés 11.2 et 11.3** (protection SQL injection et XSS) sont des propriétés de sécurité distinctes mais complémentaires

### Propriété 1: Round-trip inscription utilisateur

*Pour tout* email valide, nom d'utilisateur et mot de passe, après inscription, l'utilisateur doit pouvoir se connecter avec ces identifiants et retrouver son nom d'utilisateur.

**Valide: Exigences 1.2, 1.5**

### Propriété 2: Unicité des emails

*Pour tout* email déjà enregistré dans le système, toute tentative d'inscription avec cet email doit échouer avec un message d'erreur.

**Valide: Exigences 1.3**

### Propriété 3: Sécurité des mots de passe

*Pour tout* utilisateur créé, le mot de passe stocké en base de données ne doit jamais être identique au mot de passe en clair fourni lors de l'inscription.

**Valide: Exigences 1.7**

### Propriété 4: Échec de connexion avec identifiants invalides

*Pour tout* couple email/mot de passe où le mot de passe ne correspond pas à l'email, la tentative de connexion doit échouer et aucune session ne doit être créée.

**Valide: Exigences 1.6**

### Propriété 5: Round-trip session utilisateur

*Pour tout* utilisateur connecté, après déconnexion, la vérification de session doit retourner false et l'utilisateur ne doit plus avoir accès aux fonctionnalités membres.

**Valide: Exigences 1.8**

### Propriété 6: Visibilité conditionnelle du formulaire de commentaire

*Pour tout* article touristique, le formulaire de commentaire doit être visible si et seulement si l'utilisateur possède une session active.

**Valide: Exigences 2.1, 2.2**

### Propriété 7: Round-trip commentaire

*Pour tout* commentaire valide soumis par un membre connecté sur un article, le commentaire doit être enregistré en base avec l'ID du membre et l'horodatage, puis être récupérable et affiché sous l'article correspondant.

**Valide: Exigences 2.3, 2.4**

### Propriété 8: Affichage complet des métadonnées de commentaire

*Pour tout* commentaire affiché, le rendu HTML doit contenir le nom d'utilisateur de l'auteur et la date de publication.

**Valide: Exigences 2.5**

### Propriété 9: Ordre chronologique inverse des commentaires

*Pour tout* ensemble de commentaires d'un article, les commentaires doivent être affichés dans l'ordre chronologique inverse (le plus récent en premier).

**Valide: Exigences 2.6**

### Propriété 10: Suppression de commentaire par administrateur

*Pour tout* commentaire existant, lorsqu'un administrateur le supprime, le commentaire ne doit plus exister en base de données ni être affiché sur le site.

**Valide: Exigences 3.2, 3.3**

### Propriété 11: Round-trip article touristique

*Pour tout* article touristique créé par un administrateur avec titre, description, catégorie et images, l'article doit être enregistré en base avec tous ses attributs et être récupérable avec les mêmes valeurs.

**Valide: Exigences 4.2**

### Propriété 12: Mise à jour d'article

*Pour tout* article existant, après modification de ses attributs par un administrateur, la récupération de l'article doit retourner les nouvelles valeurs modifiées.

**Valide: Exigences 4.3**

### Propriété 13: Suppression en cascade d'article

*Pour tout* article avec commentaires associés, la suppression de l'article par un administrateur doit également supprimer tous les commentaires associés de la base de données.

**Valide: Exigences 4.4**

### Propriété 14: Validation du format d'image

*Pour tout* fichier uploadé, si le format n'est pas JPEG, PNG ou GIF, l'upload doit échouer avec un message d'erreur.

**Valide: Exigences 4.6, 11.6**

### Propriété 15: Validation de la taille d'image

*Pour tout* fichier uploadé, si la taille dépasse 5 mégaoctets, l'upload doit échouer avec un message d'erreur.

**Valide: Exigences 4.6, 11.5**

### Propriété 16: Affichage complet des détails d'article

*Pour tout* article touristique, la page de détail doit afficher le titre, la description complète et toutes les images associées.

**Valide: Exigences 5.2**

### Propriété 17: Organisation par catégories

*Pour tout* ensemble d'articles affichés, les articles de même catégorie doivent être groupés ensemble.

**Valide: Exigences 5.5**

### Propriété 18: Organisation des photos par site

*Pour toute* photo dans la galerie, elle doit être associée et affichée sous le nom du site touristique correspondant.

**Valide: Exigences 6.2, 6.4**

### Propriété 19: Round-trip message de contact

*Pour tout* message de contact valide soumis avec nom, email valide, sujet et message, le message doit être enregistré en base et une confirmation doit être affichée à l'utilisateur.

**Valide: Exigences 7.2, 7.4**

### Propriété 20: Validation d'email dans formulaire de contact

*Pour tout* email invalide soumis dans le formulaire de contact, la soumission doit échouer avec un message d'erreur.

**Valide: Exigences 7.3**

### Propriété 21: Présence du menu sur toutes les pages

*Pour toute* page du site, le menu de navigation doit être présent dans le HTML rendu.

**Valide: Exigences 9.2**

### Propriété 22: Adaptation du menu selon l'état de session

*Pour toute* page, si un utilisateur est connecté, le menu doit afficher "Déconnexion", sinon il doit afficher "Connexion".

**Valide: Exigences 9.3**

### Propriété 23: Indication visuelle de la page active

*Pour toute* page, l'élément de menu correspondant à cette page doit avoir une classe CSS ou un attribut indiquant qu'il est actif.

**Valide: Exigences 9.4**

### Propriété 24: Blocage de connexion pour compte désactivé

*Pour tout* compte utilisateur désactivé par un administrateur, toute tentative de connexion avec les identifiants de ce compte doit échouer.

**Valide: Exigences 10.3**

### Propriété 25: Suppression en cascade d'utilisateur

*Pour tout* utilisateur avec commentaires associés, la suppression du compte par un administrateur doit également supprimer tous les commentaires de cet utilisateur de la base de données.

**Valide: Exigences 10.4**

### Propriété 26: Nettoyage des entrées utilisateur

*Pour toute* entrée de formulaire contenant des caractères spéciaux HTML (<, >, &, ", '), ces caractères doivent être échappés ou nettoyés avant traitement.

**Valide: Exigences 11.1**

### Propriété 27: Protection contre injection SQL

*Pour toute* entrée utilisateur utilisée dans une requête SQL, une tentative d'injection SQL (ex: ' OR '1'='1) ne doit pas modifier le comportement attendu de la requête.

**Valide: Exigences 11.2**

### Propriété 28: Protection contre XSS

*Pour tout* contenu généré par l'utilisateur affiché sur le site, les balises script et autres code JavaScript ne doivent pas être exécutés par le navigateur.

**Valide: Exigences 11.3**

### Propriété 29: Présence de token CSRF

*Pour tout* formulaire du site, le HTML rendu doit contenir un champ caché avec un token CSRF valide.

**Valide: Exigences 11.4**

### Propriété 30: En-têtes de cache pour ressources statiques

*Pour toute* requête vers un fichier CSS ou JavaScript, la réponse HTTP doit contenir des en-têtes de cache appropriés (Cache-Control ou Expires).

**Valide: Exigences 12.3**

### Propriété 31: Limitation des requêtes base de données

*Pour toute* page du site, le nombre de requêtes SQL exécutées ne doit pas dépasser 10.

**Valide: Exigences 12.4**


## Gestion des Erreurs

### Stratégie Globale

Le système implémente une gestion d'erreurs à plusieurs niveaux:

1. **Validation côté client** (JavaScript): Feedback immédiat avant soumission
2. **Validation côté serveur** (PHP): Validation complète et sécurisée
3. **Gestion des exceptions base de données**: Try-catch sur toutes les opérations PDO
4. **Messages d'erreur utilisateur**: Messages clairs et localisés en français
5. **Logging des erreurs**: Enregistrement des erreurs système dans des fichiers logs

### Types d'Erreurs et Traitement

#### Erreurs d'Authentification

```php
// Erreurs possibles
- Email déjà existant lors de l'inscription
- Format d'email invalide
- Mot de passe trop court (< 8 caractères)
- Identifiants de connexion incorrects
- Session expirée

// Traitement
- Affichage de message d'erreur spécifique
- Maintien des données du formulaire (sauf mot de passe)
- Redirection vers formulaire avec message
```

#### Erreurs de Validation de Données

```php
// Erreurs possibles
- Champs obligatoires vides
- Format de données incorrect
- Longueur de texte dépassée
- Caractères non autorisés

// Traitement
- Validation avec filter_var() et expressions régulières
- Messages d'erreur par champ
- Retour au formulaire avec données pré-remplies
```

#### Erreurs d'Upload de Fichiers

```php
// Erreurs possibles
- Fichier trop volumineux (> 5MB)
- Format non autorisé (pas JPEG/PNG/GIF)
- Erreur d'upload PHP
- Permissions d'écriture insuffisantes

// Traitement
- Vérification de $_FILES['error']
- Validation MIME type avec finfo_file()
- Vérification de la taille avec filesize()
- Message d'erreur explicite
```

#### Erreurs Base de Données

```php
// Erreurs possibles
- Connexion échouée
- Requête SQL invalide
- Violation de contrainte d'intégrité
- Timeout de requête

// Traitement
try {
    // Opération base de données
} catch (PDOException $e) {
    // Log de l'erreur technique
    error_log($e->getMessage());
    // Message générique à l'utilisateur
    return ['success' => false, 'message' => 'Erreur système. Veuillez réessayer.'];
}
```

#### Erreurs d'Autorisation

```php
// Erreurs possibles
- Accès à une page admin sans privilèges
- Tentative de modification de contenu d'un autre utilisateur
- Session expirée pendant une action

// Traitement
- Vérification systématique des permissions
- Redirection vers page de connexion
- Message "Accès non autorisé"
```

### Codes de Retour Standards

Toutes les fonctions critiques retournent un tableau structuré:

```php
[
    'success' => bool,           // true si opération réussie
    'message' => string,         // Message pour l'utilisateur
    'data' => mixed,            // Données retournées (optionnel)
    'errors' => array           // Détails des erreurs (optionnel)
]
```

### Logging

```php
// Configuration dans config.php
define('LOG_ERRORS', true);
define('LOG_FILE', __DIR__ . '/logs/errors.log');

// Fonction de logging
function log_error($message, $context = []) {
    if (LOG_ERRORS) {
        $timestamp = date('Y-m-d H:i:s');
        $log_message = "[$timestamp] $message";
        if (!empty($context)) {
            $log_message .= ' | Context: ' . json_encode($context);
        }
        error_log($log_message . PHP_EOL, 3, LOG_FILE);
    }
}
```

## Stratégie de Test

### Approche Duale de Test

Le projet utilise une approche combinant tests unitaires et tests basés sur les propriétés:

- **Tests unitaires**: Vérifient des exemples spécifiques, cas limites et conditions d'erreur
- **Tests basés sur propriétés**: Vérifient les propriétés universelles sur de nombreuses entrées générées

Ces deux approches sont complémentaires et nécessaires pour une couverture complète.

### Tests Basés sur les Propriétés

**Bibliothèque**: Nous utiliserons **Eris** (https://github.com/giorgiosironi/eris), une bibliothèque de property-based testing pour PHP.

**Configuration**:
- Minimum 100 itérations par test de propriété
- Chaque test doit référencer la propriété du document de conception
- Format de tag: `@group Feature: site-tourisme-burundi, Property X: [texte de la propriété]`

**Exemple de test de propriété**:

```php
use Eris\Generator;
use Eris\TestTrait;

class AuthenticationPropertyTest extends PHPUnit\Framework\TestCase
{
    use TestTrait;
    
    /**
     * @group Feature: site-tourisme-burundi, Property 1: Round-trip inscription utilisateur
     */
    public function testUserRegistrationRoundTrip()
    {
        $this->forAll(
            Generator\email(),
            Generator\string()->withMinSize(3)->withMaxSize(50),
            Generator\string()->withMinSize(8)->withMaxSize(100)
        )
        ->then(function ($email, $username, $password) {
            // Inscription
            $result = register_user($email, $username, $password);
            $this->assertTrue($result['success']);
            
            // Connexion avec les mêmes identifiants
            $login = login_user($email, $password);
            $this->assertTrue($login['success']);
            $this->assertEquals($username, $login['user']['username']);
            
            // Nettoyage
            delete_user($result['user_id']);
        });
    }
}
```

### Tests Unitaires

Les tests unitaires se concentrent sur:

1. **Exemples spécifiques**: Vérification des sites touristiques requis (Lac Tanganyika, etc.)
2. **Cas limites**: Chaînes vides, valeurs nulles, limites de taille
3. **Conditions d'erreur**: Emails invalides, fichiers corrompus, SQL malformé
4. **Intégration**: Points de connexion entre composants

**Structure des tests**:

```
/tests/
├── Unit/
│   ├── AuthTest.php
│   ├── CommentsTest.php
│   ├── ArticlesTest.php
│   └── SecurityTest.php
├── Property/
│   ├── AuthenticationPropertyTest.php
│   ├── CommentsPropertyTest.php
│   ├── ArticlesPropertyTest.php
│   └── SecurityPropertyTest.php
└── Integration/
    ├── UserFlowTest.php
    └── AdminFlowTest.php
```

### Couverture de Test

**Objectifs**:
- Couverture de code: minimum 80%
- Toutes les propriétés de correction doivent avoir un test de propriété correspondant
- Tous les cas d'erreur critiques doivent avoir un test unitaire
- Tous les flux utilisateur principaux doivent avoir un test d'intégration

**Priorités de test**:
1. Sécurité (authentification, validation, protection XSS/SQL injection)
2. Intégrité des données (CRUD, contraintes, cascade)
3. Logique métier (commentaires, articles, permissions)
4. Interface utilisateur (affichage, navigation, responsive)

### Environnement de Test

```php
// Configuration test dans phpunit.xml
<phpunit>
    <testsuites>
        <testsuite name="Unit">
            <directory>tests/Unit</directory>
        </testsuite>
        <testsuite name="Property">
            <directory>tests/Property</directory>
        </testsuite>
    </testsuites>
    <php>
        <env name="DB_HOST" value="localhost"/>
        <env name="DB_NAME" value="burundi_tourism_test"/>
        <env name="DB_USER" value="test_user"/>
        <env name="DB_PASS" value="test_pass"/>
    </php>
</phpunit>
```

**Base de données de test**:
- Base séparée pour les tests
- Réinitialisation avant chaque test
- Utilisation de transactions pour isolation


## Sécurité

### Protection contre les Injections SQL

**Méthode**: Utilisation exclusive de requêtes préparées PDO

```php
// MAUVAIS - Vulnérable à l'injection SQL
$sql = "SELECT * FROM users WHERE email = '$email'";
$result = mysqli_query($conn, $sql);

// BON - Requête préparée sécurisée
$sql = "SELECT * FROM users WHERE email = :email";
$stmt = $pdo->prepare($sql);
$stmt->execute(['email' => $email]);
$result = $stmt->fetch();
```

**Règles**:
- Jamais de concaténation de variables dans les requêtes SQL
- Toujours utiliser des paramètres nommés ou positionnels
- Validation des types de données avant exécution

### Protection contre XSS (Cross-Site Scripting)

**Méthode**: Échappement systématique des données affichées

```php
// Fonction d'échappement
function escape_html($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

// Utilisation dans les vues
<p><?php echo escape_html($comment['content']); ?></p>
<input type="text" value="<?php echo escape_html($user['username']); ?>">
```

**Règles**:
- Échapper toutes les données utilisateur avant affichage
- Utiliser ENT_QUOTES pour échapper les guillemets simples et doubles
- Spécifier l'encodage UTF-8
- Ne jamais afficher de HTML brut provenant d'utilisateurs

### Protection CSRF (Cross-Site Request Forgery)

**Méthode**: Tokens CSRF pour tous les formulaires

```php
// Génération du token (security.php)
function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Validation du token
function validate_csrf_token($token) {
    return isset($_SESSION['csrf_token']) && 
           hash_equals($_SESSION['csrf_token'], $token);
}

// Dans les formulaires
<input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">

// Validation lors de la soumission
if (!validate_csrf_token($_POST['csrf_token'])) {
    die('Token CSRF invalide');
}
```

**Règles**:
- Token CSRF dans tous les formulaires POST
- Validation avant tout traitement de formulaire
- Utiliser hash_equals() pour éviter les timing attacks
- Régénérer le token après connexion

### Validation et Nettoyage des Entrées

**Méthode**: Validation multi-niveaux

```php
// Nettoyage de base
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    return $data;
}

// Validation d'email
function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// Validation de mot de passe
function validate_password($password) {
    if (strlen($password) < 8) {
        return ['valid' => false, 'message' => 'Le mot de passe doit contenir au moins 8 caractères'];
    }
    return ['valid' => true, 'message' => ''];
}

// Validation de fichier uploadé
function validate_upload($file) {
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
    $max_size = 5 * 1024 * 1024; // 5MB
    
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    if (!in_array($mime, $allowed_types)) {
        return ['valid' => false, 'message' => 'Format de fichier non autorisé'];
    }
    
    if ($file['size'] > $max_size) {
        return ['valid' => false, 'message' => 'Fichier trop volumineux (max 5MB)'];
    }
    
    return ['valid' => true, 'message' => ''];
}
```

### Gestion Sécurisée des Sessions

**Configuration** (config.php):

```php
// Configuration sécurisée des sessions
ini_set('session.cookie_httponly', 1);  // Empêche l'accès JavaScript aux cookies
ini_set('session.cookie_secure', 1);    // HTTPS uniquement (en production)
ini_set('session.use_strict_mode', 1);  // Refuse les IDs de session non initialisés
ini_set('session.cookie_samesite', 'Strict'); // Protection CSRF

session_start();

// Régénération de l'ID de session après connexion
function regenerate_session() {
    session_regenerate_id(true);
}
```

### Hachage des Mots de Passe

**Méthode**: Utilisation de password_hash() et password_verify()

```php
// Lors de l'inscription
$password_hash = password_hash($password, PASSWORD_DEFAULT);

// Lors de la connexion
if (password_verify($password, $stored_hash)) {
    // Mot de passe correct
    
    // Vérifier si le hash doit être mis à jour
    if (password_needs_rehash($stored_hash, PASSWORD_DEFAULT)) {
        $new_hash = password_hash($password, PASSWORD_DEFAULT);
        // Mettre à jour en base
    }
}
```

**Avantages**:
- Utilise bcrypt par défaut (algorithme robuste)
- Salt automatique et unique par mot de passe
- Coût adaptatif (augmente avec la puissance des processeurs)

### Permissions et Contrôle d'Accès

**Hiérarchie des rôles**:
- **Visiteur**: Lecture seule (articles, galerie)
- **Membre**: Lecture + commentaires
- **Administrateur**: Toutes les permissions

**Vérifications**:

```php
// Vérification de connexion
function require_login() {
    if (!is_logged_in()) {
        header('Location: connexion.php');
        exit;
    }
}

// Vérification admin
function require_admin() {
    require_login();
    if (!is_admin()) {
        header('Location: index.php');
        exit;
    }
}

// Utilisation dans les pages protégées
// En haut de pages/admin/dashboard.php
require_admin();
```

### Sécurité des Uploads

**Mesures**:

1. **Validation du type MIME**: Utiliser finfo_file() plutôt que l'extension
2. **Limitation de taille**: Maximum 5MB
3. **Renommage des fichiers**: Éviter d'utiliser le nom original
4. **Stockage hors webroot**: Si possible, stocker hors du répertoire web
5. **Permissions restrictives**: chmod 644 pour les fichiers uploadés

```php
function secure_upload($file, $destination_dir) {
    // Validation
    $validation = validate_upload($file);
    if (!$validation['valid']) {
        return $validation;
    }
    
    // Génération d'un nom unique
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid('img_', true) . '.' . $extension;
    $destination = $destination_dir . '/' . $filename;
    
    // Déplacement du fichier
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        chmod($destination, 0644);
        return ['success' => true, 'filename' => $filename];
    }
    
    return ['success' => false, 'message' => 'Erreur lors de l\'upload'];
}
```

## Optimisations de Performance

### Optimisation des Requêtes Base de Données

**1. Indexation stratégique**:

```sql
-- Index sur les colonnes fréquemment recherchées
CREATE INDEX idx_email ON users(email);
CREATE INDEX idx_article_category ON articles(category_id);
CREATE INDEX idx_comment_article ON comments(article_id);
CREATE INDEX idx_comment_created ON comments(created_at);

-- Index fulltext pour la recherche
CREATE FULLTEXT INDEX idx_search ON articles(title, description);
```

**2. Limitation des résultats**:

```php
// Pagination des commentaires
function get_comments_by_article($article_id, $page = 1, $per_page = 20) {
    $offset = ($page - 1) * $per_page;
    $sql = "SELECT c.*, u.username 
            FROM comments c 
            JOIN users u ON c.user_id = u.id 
            WHERE c.article_id = :article_id 
            ORDER BY c.created_at DESC 
            LIMIT :limit OFFSET :offset";
    // ...
}
```

**3. Requêtes optimisées avec JOINs**:

```php
// Une seule requête au lieu de N+1
$sql = "SELECT a.*, c.name as category_name, 
               COUNT(co.id) as comment_count
        FROM articles a
        LEFT JOIN categories c ON a.category_id = c.id
        LEFT JOIN comments co ON a.id = co.article_id
        WHERE a.status = 'published'
        GROUP BY a.id";
```

### Mise en Cache

**1. Cache des ressources statiques** (.htaccess):

```apache
<IfModule mod_expires.c>
    ExpiresActive On
    
    # Images
    ExpiresByType image/jpeg "access plus 1 year"
    ExpiresByType image/png "access plus 1 year"
    ExpiresByType image/gif "access plus 1 year"
    
    # CSS et JavaScript
    ExpiresByType text/css "access plus 1 month"
    ExpiresByType application/javascript "access plus 1 month"
</IfModule>

<IfModule mod_headers.c>
    # Cache-Control pour les ressources statiques
    <FilesMatch "\.(jpg|jpeg|png|gif|css|js)$">
        Header set Cache-Control "max-age=31536000, public"
    </FilesMatch>
</IfModule>
```

**2. Cache de session PHP**:

```php
// Mise en cache des données utilisateur en session
function get_current_user() {
    if (isset($_SESSION['user_data'])) {
        return $_SESSION['user_data'];
    }
    
    if (isset($_SESSION['user_id'])) {
        $user = fetch_one("SELECT * FROM users WHERE id = :id", 
                         ['id' => $_SESSION['user_id']]);
        $_SESSION['user_data'] = $user;
        return $user;
    }
    
    return null;
}
```

**3. Cache de requêtes fréquentes**:

```php
// Cache simple en fichier pour les catégories
function get_categories_cached() {
    $cache_file = __DIR__ . '/cache/categories.json';
    $cache_time = 3600; // 1 heure
    
    if (file_exists($cache_file) && 
        (time() - filemtime($cache_file)) < $cache_time) {
        return json_decode(file_get_contents($cache_file), true);
    }
    
    $categories = fetch_all("SELECT * FROM categories ORDER BY name");
    file_put_contents($cache_file, json_encode($categories));
    
    return $categories;
}
```

### Optimisation des Images

**1. Redimensionnement automatique**:

```php
function resize_image($source, $destination, $max_width = 1200, $max_height = 800) {
    list($width, $height, $type) = getimagesize($source);
    
    // Calculer les nouvelles dimensions
    $ratio = min($max_width / $width, $max_height / $height);
    if ($ratio >= 1) {
        copy($source, $destination);
        return;
    }
    
    $new_width = (int)($width * $ratio);
    $new_height = (int)($height * $ratio);
    
    // Créer l'image source
    switch ($type) {
        case IMAGETYPE_JPEG:
            $image = imagecreatefromjpeg($source);
            break;
        case IMAGETYPE_PNG:
            $image = imagecreatefrompng($source);
            break;
        case IMAGETYPE_GIF:
            $image = imagecreatefromgif($source);
            break;
    }
    
    // Redimensionner
    $new_image = imagecreatetruecolor($new_width, $new_height);
    imagecopyresampled($new_image, $image, 0, 0, 0, 0, 
                      $new_width, $new_height, $width, $height);
    
    // Sauvegarder
    imagejpeg($new_image, $destination, 85);
    imagedestroy($image);
    imagedestroy($new_image);
}
```

**2. Génération de miniatures**:

```php
function create_thumbnail($source, $destination, $size = 300) {
    resize_image($source, $destination, $size, $size);
}
```

### Compression et Minification

**1. Compression Gzip** (.htaccess):

```apache
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/html text/plain text/xml text/css
    AddOutputFilterByType DEFLATE application/javascript application/json
</IfModule>
```

**2. Minification CSS/JS**:
- Utiliser des outils de build (npm, gulp) pour minifier en production
- Combiner plusieurs fichiers CSS/JS en un seul pour réduire les requêtes HTTP

### Lazy Loading des Images

```html
<!-- Chargement différé des images -->
<img src="placeholder.jpg" 
     data-src="images/sites/lac-tanganyika.jpg" 
     alt="Lac Tanganyika" 
     class="lazy-load">

<script>
// JavaScript pour lazy loading
document.addEventListener('DOMContentLoaded', function() {
    const lazyImages = document.querySelectorAll('.lazy-load');
    
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.classList.remove('lazy-load');
                observer.unobserve(img);
            }
        });
    });
    
    lazyImages.forEach(img => imageObserver.observe(img));
});
</script>
```

### Optimisation du Chargement

**1. Ordre de chargement**:
- CSS dans le `<head>`
- JavaScript avant la fermeture du `</body>`
- Scripts non critiques avec `defer` ou `async`

```html
<head>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Contenu -->
    
    <script src="js/main.js" defer></script>
</body>
```

**2. Préchargement des ressources critiques**:

```html
<link rel="preload" href="css/style.css" as="style">
<link rel="preload" href="js/main.js" as="script">
```

## Design Responsive

### Breakpoints

```css
/* Mobile first approach */

/* Mobile (par défaut) */
/* < 768px */

/* Tablette */
@media (min-width: 768px) {
    /* Styles tablette */
}

/* Desktop */
@media (min-width: 1024px) {
    /* Styles desktop */
}

/* Large desktop */
@media (min-width: 1440px) {
    /* Styles grand écran */
}
```

### Grille Responsive

```css
.container {
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 15px;
}

.row {
    display: flex;
    flex-wrap: wrap;
    margin: 0 -15px;
}

.col {
    flex: 1;
    padding: 0 15px;
}

/* Colonnes responsive */
@media (max-width: 767px) {
    .col {
        flex: 0 0 100%;
    }
}

@media (min-width: 768px) and (max-width: 1023px) {
    .col-md-6 {
        flex: 0 0 50%;
    }
}

@media (min-width: 1024px) {
    .col-lg-4 {
        flex: 0 0 33.333%;
    }
}
```

### Menu Hamburger

```css
/* Menu hamburger pour mobile */
.menu-toggle {
    display: none;
    background: none;
    border: none;
    font-size: 24px;
    cursor: pointer;
}

@media (max-width: 767px) {
    .menu-toggle {
        display: block;
    }
    
    .nav-menu {
        display: none;
        position: absolute;
        top: 60px;
        left: 0;
        right: 0;
        background: #fff;
        flex-direction: column;
    }
    
    .nav-menu.active {
        display: flex;
    }
    
    .nav-menu li {
        width: 100%;
        text-align: center;
        padding: 15px 0;
        border-bottom: 1px solid #eee;
    }
}
```

### Images Responsives

```html
<!-- Images adaptatives -->
<picture>
    <source media="(min-width: 1024px)" srcset="images/hero-large.jpg">
    <source media="(min-width: 768px)" srcset="images/hero-medium.jpg">
    <img src="images/hero-small.jpg" alt="Burundi" style="width: 100%;">
</picture>

<!-- Ou avec srcset -->
<img src="images/site-small.jpg"
     srcset="images/site-small.jpg 480w,
             images/site-medium.jpg 768w,
             images/site-large.jpg 1200w"
     sizes="(max-width: 768px) 100vw,
            (max-width: 1024px) 50vw,
            33vw"
     alt="Site touristique">
```

### Typographie Responsive

```css
/* Tailles de police fluides */
body {
    font-size: 16px;
    line-height: 1.6;
}

h1 {
    font-size: clamp(1.5rem, 5vw, 3rem);
}

h2 {
    font-size: clamp(1.25rem, 4vw, 2.5rem);
}

h3 {
    font-size: clamp(1.1rem, 3vw, 2rem);
}

@media (max-width: 767px) {
    body {
        font-size: 14px;
    }
}
```

## Configuration et Déploiement

### Fichier de Configuration (config.php)

```php
<?php
// Configuration de l'environnement
define('ENVIRONMENT', 'development'); // 'development' ou 'production'

// Configuration base de données
define('DB_HOST', 'localhost');
define('DB_NAME', 'burundi_tourism');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Configuration des chemins
define('BASE_PATH', __DIR__);
define('UPLOAD_PATH', BASE_PATH . '/images/uploads');
define('INCLUDES_PATH', BASE_PATH . '/includes');

// Configuration de sécurité
define('SESSION_LIFETIME', 3600); // 1 heure
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_TIMEOUT', 900); // 15 minutes

// Configuration des uploads
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/gif']);

// Configuration des erreurs
if (ENVIRONMENT === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    define('LOG_ERRORS', true);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
    define('LOG_ERRORS', true);
}

// Démarrage de session sécurisée
ini_set('session.cookie_httponly', 1);
ini_set('session.use_strict_mode', 1);
if (ENVIRONMENT === 'production') {
    ini_set('session.cookie_secure', 1);
}
session_start();

// Inclusion des fichiers essentiels
require_once INCLUDES_PATH . '/database.php';
require_once INCLUDES_PATH . '/security.php';
require_once INCLUDES_PATH . '/auth.php';
?>
```

### Checklist de Déploiement

**Avant le déploiement**:
- [ ] Changer ENVIRONMENT en 'production' dans config.php
- [ ] Configurer les identifiants de base de données de production
- [ ] Activer session.cookie_secure pour HTTPS
- [ ] Désactiver l'affichage des erreurs
- [ ] Configurer les permissions des fichiers (644 pour fichiers, 755 pour dossiers)
- [ ] Créer le dossier /logs avec permissions d'écriture
- [ ] Tester tous les formulaires avec tokens CSRF
- [ ] Vérifier que .htaccess est présent et configuré
- [ ] Optimiser et minifier CSS/JS
- [ ] Compresser les images
- [ ] Exécuter database.sql sur la base de production
- [ ] Créer le compte administrateur initial
- [ ] Tester la sauvegarde et restauration de base de données

**Après le déploiement**:
- [ ] Vérifier le chargement de toutes les pages
- [ ] Tester l'inscription et la connexion
- [ ] Tester l'upload d'images
- [ ] Vérifier les permissions admin
- [ ] Tester sur mobile, tablette et desktop
- [ ] Vérifier les certificats SSL
- [ ] Configurer les sauvegardes automatiques
- [ ] Monitorer les logs d'erreurs

---

**Document créé le**: 2024
**Version**: 1.0
**Statut**: En révision
