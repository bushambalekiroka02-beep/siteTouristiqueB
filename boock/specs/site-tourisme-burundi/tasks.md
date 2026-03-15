# Plan d'Implémentation - Site Web Touristique du Burundi

## Vue d'Ensemble

Ce plan détaille l'implémentation complète d'un site web touristique dynamique pour le Burundi, construit avec PHP et MySQL. L'approche suit une architecture modulaire avec séparation des responsabilités, en commençant par les fondations (base de données, configuration) puis en construisant progressivement les fonctionnalités.

## Tâches

- [ ] 1. Configuration initiale du projet et de la base de données
  - [x] 1.1 Créer la structure de répertoires du projet
    - Créer les dossiers: /css, /js, /images (avec sous-dossiers /sites, /uploads, /assets), /includes, /pages, /pages/admin, /logs, /cache
    - Configurer les permissions appropriées (755 pour dossiers, 644 pour fichiers)
    - _Exigences: 9.1, 9.2_

  - [x] 1.2 Créer le fichier de configuration principal (config.php)
    - Définir les constantes d'environnement (ENVIRONMENT, chemins, sécurité)
    - Configurer les paramètres de session sécurisée
    - Inclure la gestion des erreurs selon l'environnement
    - _Exigences: 11.1, 11.4_

  - [x] 1.3 Créer le script de base de données (database.sql)
    - Créer les tables: users, categories, articles, article_images, comments, contact_messages, sessions
    - Définir les index et contraintes d'intégrité référentielle
    - Ajouter les catégories initiales et un compte administrateur par défaut
    - _Exigences: 1.2, 2.3, 4.2, 5.5, 7.2_

  - [x] 1.4 Créer le module de connexion à la base de données (includes/database.php)
    - Implémenter get_db_connection() avec PDO
    - Implémenter execute_query(), fetch_one(), fetch_all()
    - Gérer les exceptions PDO avec logging
    - _Exigences: 11.2_

- [ ] 2. Implémentation du système de sécurité
  - [x] 2.1 Créer le module de sécurité (includes/security.php)
    - Implémenter generate_csrf_token() et validate_csrf_token()
    - Implémenter sanitize_input() et escape_html()
    - Implémenter validate_email() et validate_password()
    - Implémenter validate_upload() pour les fichiers
    - _Exigences: 11.1, 11.3, 11.4, 11.5, 11.6_

  - [ ]* 2.2 Écrire les tests de propriété pour le module de sécurité
    - **Propriété 26: Nettoyage des entrées utilisateur**
    - **Propriété 28: Protection contre XSS**
    - **Propriété 29: Présence de token CSRF**
    - **Valide: Exigences 11.1, 11.3, 11.4**

- [ ] 3. Implémentation du système d'authentification
  - [x] 3.1 Créer le module d'authentification (includes/auth.php)
    - Implémenter register_user() avec hachage de mot de passe
    - Implémenter login_user() avec vérification password_verify()
    - Implémenter is_logged_in(), get_current_user(), is_admin()
    - Implémenter logout_user() et regenerate_session()
    - _Exigences: 1.2, 1.5, 1.7, 1.8_

  - [ ]* 3.2 Écrire les tests de propriété pour l'authentification
    - **Propriété 1: Round-trip inscription utilisateur**
    - **Propriété 2: Unicité des emails**
    - **Propriété 3: Sécurité des mots de passe**
    - **Propriété 4: Échec de connexion avec identifiants invalides**
    - **Propriété 5: Round-trip session utilisateur**
    - **Valide: Exigences 1.2, 1.3, 1.5, 1.6, 1.7, 1.8**

  - [x] 3.3 Créer la page d'inscription (inscription.php)
    - Créer le formulaire avec validation côté client
    - Traiter la soumission avec validation et création de compte
    - Afficher les messages d'erreur appropriés
    - _Exigences: 1.1, 1.2, 1.3_

  - [x] 3.4 Créer la page de connexion (connexion.php)
    - Créer le formulaire de connexion avec token CSRF
    - Traiter la soumission avec validation des identifiants
    - Créer la session et rediriger vers la page appropriée
    - _Exigences: 1.4, 1.5, 1.6_

  - [x] 3.5 Créer le script de déconnexion (deconnexion.php)
    - Détruire la session utilisateur
    - Rediriger vers la page d'accueil
    - _Exigences: 1.8_

  - [ ]* 3.6 Écrire les tests unitaires pour les pages d'authentification
    - Tester les cas d'erreur (email invalide, mot de passe court)
    - Tester la protection CSRF
    - _Exigences: 1.1, 1.3, 1.4, 1.6_

- [ ] 4. Checkpoint - Vérifier l'authentification
  - Vérifier que l'inscription, la connexion et la déconnexion fonctionnent correctement. Demander à l'utilisateur si des questions se posent.

- [ ] 5. Implémentation de la gestion des articles touristiques
  - [x] 5.1 Créer le module de gestion des articles (includes/articles.php)
    - Implémenter create_article() avec validation
    - Implémenter update_article() et delete_article()
    - Implémenter get_all_articles() et get_article_by_id()
    - Implémenter upload_article_image() avec redimensionnement
    - _Exigences: 4.2, 4.3, 4.4, 4.5, 4.6_

  - [ ]* 5.2 Écrire les tests de propriété pour les articles
    - **Propriété 11: Round-trip article touristique**
    - **Propriété 12: Mise à jour d'article**
    - **Propriété 13: Suppression en cascade d'article**
    - **Propriété 14: Validation du format d'image**
    - **Propriété 15: Validation de la taille d'image**
    - **Valide: Exigences 4.2, 4.3, 4.4, 4.6, 11.5, 11.6**

  - [x] 5.2 Créer la page de liste des sites touristiques (pages/sites.php)
    - Afficher tous les articles publiés organisés par catégories
    - Implémenter la navigation et les filtres par catégorie
    - _Exigences: 5.1, 5.5_

  - [x] 5.3 Créer la page de détail d'un site (pages/site-detail.php)
    - Afficher le titre, description complète et images
    - Afficher les commentaires associés
    - Afficher le formulaire de commentaire si utilisateur connecté
    - _Exigences: 5.2, 2.1, 2.2_

  - [ ]* 5.4 Écrire les tests unitaires pour les pages publiques
    - Tester l'affichage des sites requis (Lac Tanganyika, Source du Nil, Kibira, Ruvubu)
    - Tester l'organisation par catégories
    - _Exigences: 5.3, 5.5_

- [ ] 6. Implémentation de la gestion des commentaires
  - [x] 6.1 Créer le module de gestion des commentaires (includes/comments.php)
    - Implémenter add_comment() avec validation
    - Implémenter get_comments_by_article() avec pagination
    - Implémenter delete_comment() pour les administrateurs
    - Implémenter get_all_comments() pour l'interface admin
    - _Exigences: 2.3, 2.4, 2.5, 2.6, 3.2_

  - [ ]* 6.2 Écrire les tests de propriété pour les commentaires
    - **Propriété 6: Visibilité conditionnelle du formulaire de commentaire**
    - **Propriété 7: Round-trip commentaire**
    - **Propriété 8: Affichage complet des métadonnées de commentaire**
    - **Propriété 9: Ordre chronologique inverse des commentaires**
    - **Propriété 10: Suppression de commentaire par administrateur**
    - **Valide: Exigences 2.1, 2.2, 2.3, 2.4, 2.5, 2.6, 3.2, 3.3**

  - [ ] 6.3 Intégrer le formulaire de commentaire dans site-detail.php
    - Afficher le formulaire uniquement si utilisateur connecté
    - Traiter la soumission avec validation et enregistrement
    - Afficher les commentaires dans l'ordre chronologique inverse
    - _Exigences: 2.1, 2.2, 2.3, 2.4, 2.5, 2.6_

- [ ] 7. Implémentation de l'interface d'administration
  - [ ] 7.1 Créer le tableau de bord admin (pages/admin/dashboard.php)
    - Vérifier les permissions administrateur
    - Afficher les statistiques (nombre d'articles, commentaires, utilisateurs)
    - Fournir les liens vers les différentes sections d'administration
    - _Exigences: 3.1, 10.1_

  - [ ] 7.2 Créer l'interface de gestion des articles (pages/admin/articles.php)
    - Lister tous les articles avec options de modification/suppression
    - Créer le formulaire de création/modification d'article
    - Gérer l'upload multiple d'images
    - _Exigences: 4.1, 4.2, 4.3, 4.4, 4.5_

  - [ ] 7.3 Créer l'interface de modération des commentaires (pages/admin/comments.php)
    - Lister tous les commentaires avec informations d'auteur
    - Implémenter l'option de suppression
    - Afficher le contexte (article associé)
    - _Exigences: 3.1, 3.2, 3.3, 3.4_

  - [ ] 7.4 Créer l'interface de gestion des utilisateurs (pages/admin/users.php)
    - Lister tous les membres avec leurs informations
    - Implémenter les options de désactivation et suppression
    - Afficher l'historique des commentaires par utilisateur
    - _Exigences: 10.1, 10.2, 10.3, 10.4_

  - [ ]* 7.5 Écrire les tests de propriété pour la gestion admin
    - **Propriété 24: Blocage de connexion pour compte désactivé**
    - **Propriété 25: Suppression en cascade d'utilisateur**
    - **Valide: Exigences 10.3, 10.4**

  - [ ] 7.6 Créer l'interface de consultation des messages (pages/admin/messages.php)
    - Lister tous les messages de contact
    - Marquer les messages comme lus/archivés
    - _Exigences: 7.5_

- [ ] 8. Checkpoint - Vérifier les fonctionnalités principales
  - Vérifier que les articles, commentaires et l'administration fonctionnent correctement. Demander à l'utilisateur si des questions se posent.

- [ ] 9. Implémentation des pages publiques restantes
  - [x] 9.1 Créer la page d'accueil (index.php)
    - Afficher une présentation du Burundi avec image principale
    - Afficher un aperçu des sites touristiques en vedette
    - Inclure le menu de navigation
    - _Exigences: 9.1, 9.5_

  - [ ] 9.2 Créer la page galerie (pages/galerie.php)
    - Afficher les photos organisées par site touristique
    - Implémenter l'affichage en taille agrandie au clic
    - Afficher le nom du site associé à chaque photo
    - _Exigences: 6.1, 6.2, 6.3, 6.4_

  - [ ]* 9.3 Écrire les tests de propriété pour la galerie
    - **Propriété 18: Organisation des photos par site**
    - **Valide: Exigences 6.2, 6.4**

  - [x] 9.4 Créer la page de contact (pages/contact.php)
    - Créer le formulaire avec validation côté client
    - Traiter la soumission avec validation et enregistrement
    - Afficher la confirmation après envoi
    - _Exigences: 7.1, 7.2, 7.3, 7.4_

  - [ ]* 9.5 Écrire les tests de propriété pour le formulaire de contact
    - **Propriété 19: Round-trip message de contact**
    - **Propriété 20: Validation d'email dans formulaire de contact**
    - **Valide: Exigences 7.2, 7.3, 7.4**

- [ ] 10. Implémentation des composants communs
  - [x] 10.1 Créer l'en-tête commun (includes/header.php)
    - Inclure les balises meta et liens CSS
    - Définir la structure HTML de base
    - _Exigences: 8.1, 8.2, 8.3, 8.4_

  - [x] 10.2 Créer le menu de navigation (includes/nav.php)
    - Afficher les liens: Accueil, Sites Touristiques, Galerie, Contact
    - Adapter le lien Connexion/Déconnexion selon l'état de session
    - Indiquer visuellement la page active
    - Implémenter le menu hamburger pour mobile
    - _Exigences: 9.1, 9.2, 9.3, 9.4, 8.5_

  - [ ]* 10.3 Écrire les tests de propriété pour la navigation
    - **Propriété 21: Présence du menu sur toutes les pages**
    - **Propriété 22: Adaptation du menu selon l'état de session**
    - **Propriété 23: Indication visuelle de la page active**
    - **Valide: Exigences 9.2, 9.3, 9.4**

  - [x] 10.4 Créer le pied de page commun (includes/footer.php)
    - Afficher les informations de copyright
    - Inclure les scripts JavaScript
    - _Exigences: 9.2_

- [ ] 11. Implémentation du design responsive
  - [-] 11.1 Créer les styles CSS principaux (css/style.css)
    - Définir les styles de base (typographie, couleurs, layout)
    - Créer les styles pour les composants (boutons, formulaires, cartes)
    - Implémenter la grille responsive
    - _Exigences: 8.1, 8.2, 8.3, 8.4_

  - [ ] 11.2 Créer les styles responsive (css/responsive.css)
    - Définir les breakpoints (mobile < 768px, tablette 768-1024px, desktop > 1024px)
    - Adapter le menu de navigation pour mobile avec menu hamburger
    - Adapter les grilles et images pour tous les formats
    - _Exigences: 8.1, 8.2, 8.3, 8.5_

  - [ ]* 11.3 Tester le responsive sur différents appareils
    - Tester sur mobile, tablette et desktop
    - Vérifier la lisibilité du texte
    - Vérifier le menu hamburger
    - _Exigences: 8.1, 8.2, 8.3, 8.4, 8.5_

- [ ] 12. Implémentation des fonctionnalités JavaScript
  - [x] 12.1 Créer le script principal (js/main.js)
    - Implémenter le toggle du menu hamburger
    - Implémenter l'affichage agrandi des images de galerie
    - Implémenter le lazy loading des images
    - _Exigences: 8.5, 6.3, 12.2_

  - [x] 12.2 Créer le script de validation (js/validation.js)
    - Implémenter la validation côté client des formulaires
    - Afficher les messages d'erreur en temps réel
    - Valider les formats d'email et longueurs de champs
    - _Exigences: 1.1, 7.1, 11.1_

- [ ] 13. Optimisations de performance
  - [ ] 13.1 Implémenter la mise en cache des ressources statiques
    - Créer le fichier .htaccess avec configuration de cache
    - Configurer les en-têtes Cache-Control et Expires
    - Activer la compression Gzip
    - _Exigences: 12.3_

  - [ ]* 13.2 Écrire les tests de propriété pour la performance
    - **Propriété 30: En-têtes de cache pour ressources statiques**
    - **Propriété 31: Limitation des requêtes base de données**
    - **Valide: Exigences 12.3, 12.4**

  - [ ] 13.3 Optimiser les requêtes base de données
    - Implémenter la pagination pour les commentaires
    - Utiliser des JOINs pour éviter les requêtes N+1
    - Mettre en cache les catégories en session
    - _Exigences: 12.4_

  - [ ] 13.4 Optimiser les images
    - Implémenter le redimensionnement automatique lors de l'upload
    - Générer des miniatures pour la galerie
    - Compresser les images existantes
    - _Exigences: 12.2_

- [ ] 14. Sécurité et validation finale
  - [ ] 14.1 Implémenter la protection contre les injections SQL
    - Vérifier que toutes les requêtes utilisent des requêtes préparées
    - Tester avec des tentatives d'injection
    - _Exigences: 11.2_

  - [ ]* 14.2 Écrire les tests de propriété pour la sécurité SQL
    - **Propriété 27: Protection contre injection SQL**
    - **Valide: Exigences 11.2**

  - [ ] 14.3 Implémenter la protection XSS
    - Vérifier que toutes les sorties utilisent escape_html()
    - Tester avec des scripts malveillants
    - _Exigences: 11.3_

  - [ ] 14.4 Vérifier la protection CSRF
    - Vérifier que tous les formulaires ont un token CSRF
    - Tester la validation des tokens
    - _Exigences: 11.4_

  - [ ] 14.5 Valider les uploads de fichiers
    - Vérifier la validation du type MIME
    - Vérifier la limitation de taille
    - Tester avec des fichiers malveillants
    - _Exigences: 11.5, 11.6_

- [ ] 15. Checkpoint final - Tests complets
  - Exécuter tous les tests de propriété et unitaires. Vérifier que toutes les fonctionnalités sont opérationnelles. Demander à l'utilisateur si des questions se posent.

- [ ] 16. Préparation au déploiement
  - [ ] 16.1 Créer les données initiales
    - Insérer les catégories de sites touristiques
    - Créer les articles pour les 4 sites requis (Lac Tanganyika, Source du Nil, Kibira, Ruvubu)
    - Créer le compte administrateur par défaut
    - Ajouter les images des sites touristiques
    - _Exigences: 5.3_

  - [ ] 16.2 Créer la documentation de déploiement
    - Documenter les étapes d'installation
    - Créer la checklist de déploiement
    - Documenter la configuration de production
    - _Exigences: Toutes_

  - [ ]* 16.3 Tester le déploiement
    - Tester l'installation sur un environnement propre
    - Vérifier toutes les fonctionnalités en production
    - Tester sur différents navigateurs
    - _Exigences: Toutes_

## Notes

- Les tâches marquées avec `*` sont optionnelles et peuvent être ignorées pour un MVP rapide
- Chaque tâche référence les exigences spécifiques pour la traçabilité
- Les checkpoints permettent une validation incrémentale du travail
- Les tests de propriété valident les comportements universels du système
- Les tests unitaires valident les cas spécifiques et les conditions d'erreur
- L'implémentation suit une approche progressive: fondations → fonctionnalités → optimisations
