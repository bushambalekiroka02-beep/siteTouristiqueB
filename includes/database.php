<?php
/**
 * Module de Connexion à la Base de Données
 * Site Web Touristique du Burundi
 * 
 * Ce module fournit les fonctions pour:
 * - Établir la connexion PDO à la base de données
 * - Exécuter des requêtes préparées sécurisées
 * - Récupérer des données (une ligne ou plusieurs lignes)
 * - Gérer les exceptions PDO avec logging
 * 
 * Exigences: 11.2 (Protection contre les injections SQL)
 */

/**
 * Instance PDO globale pour réutilisation
 * @var PDO|null
 */
$db_connection = null;

/**
 * Obtenir la connexion PDO à la base de données
 * 
 * Crée une connexion PDO avec les paramètres définis dans config.php.
 * La connexion est réutilisée si elle existe déjà (singleton pattern).
 * Configure PDO pour:
 * - Lancer des exceptions en cas d'erreur
 * - Utiliser des requêtes préparées émulées désactivées (vraies requêtes préparées)
 * - Retourner les résultats en tableaux associatifs
 * 
 * @return PDO Instance de connexion PDO
 * @throws PDOException Si la connexion échoue
 */
function get_db_connection() {
    global $db_connection;
    
    // Réutiliser la connexion existante si disponible
    if ($db_connection !== null) {
        return $db_connection;
    }
    
    try {
        // Construction du DSN (Data Source Name)
        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;charset=%s',
            DB_HOST,
            DB_NAME,
            DB_CHARSET
        );
        
        // Options de configuration PDO
        $options = [
            // Mode d'erreur: lancer des exceptions
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            
            // Mode de récupération par défaut: tableau associatif
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            
            // Désactiver les requêtes préparées émulées (utiliser les vraies)
            // Améliore la sécurité contre les injections SQL
            PDO::ATTR_EMULATE_PREPARES => false,
            
            // Définir le timeout de connexion
            PDO::ATTR_TIMEOUT => 5
        ];
        
        // Créer la connexion PDO
        $db_connection = new PDO($dsn, DB_USER, DB_PASS, $options);
        
        return $db_connection;
        
    } catch (PDOException $e) {
        // Logger l'erreur de connexion
        log_error('Erreur de connexion à la base de données: ' . $e->getMessage(), [
            'host' => DB_HOST,
            'database' => DB_NAME,
            'code' => $e->getCode()
        ]);
        
        // En développement, afficher l'erreur détaillée
        if (ENVIRONMENT === 'development') {
            throw $e;
        }
        
        // En production, lancer une exception générique
        throw new PDOException('Impossible de se connecter à la base de données. Veuillez réessayer plus tard.');
    }
}

/**
 * Exécuter une requête SQL préparée
 * 
 * Exécute une requête SQL avec des paramètres liés de manière sécurisée.
 * Utilise les requêtes préparées PDO pour prévenir les injections SQL.
 * 
 * @param string $sql Requête SQL avec des placeholders nommés (:param) ou positionnels (?)
 * @param array $params Tableau associatif ou indexé des paramètres à lier
 * @return PDOStatement|false Statement PDO en cas de succès, false en cas d'échec
 * 
 * @example
 * // Avec paramètres nommés
 * execute_query("SELECT * FROM users WHERE email = :email", ['email' => 'user@example.com']);
 * 
 * // Avec paramètres positionnels
 * execute_query("SELECT * FROM users WHERE email = ? AND status = ?", ['user@example.com', 'active']);
 */
function execute_query($sql, $params = []) {
    try {
        $pdo = get_db_connection();
        $stmt = $pdo->prepare($sql);
        
        // Exécuter avec les paramètres
        $success = $stmt->execute($params);
        
        if ($success) {
            return $stmt;
        }
        
        return false;
        
    } catch (PDOException $e) {
        // Logger l'erreur de requête
        log_error('Erreur lors de l\'exécution de la requête SQL: ' . $e->getMessage(), [
            'sql' => $sql,
            'params' => $params,
            'code' => $e->getCode()
        ]);
        
        // En développement, afficher l'erreur détaillée
        if (ENVIRONMENT === 'development') {
            throw $e;
        }
        
        return false;
    }
}

/**
 * Récupérer une seule ligne de résultat
 * 
 * Exécute une requête SQL et retourne la première ligne du résultat.
 * Utile pour les requêtes qui doivent retourner un seul enregistrement
 * (ex: SELECT par ID, COUNT, etc.)
 * 
 * @param string $sql Requête SQL avec des placeholders
 * @param array $params Tableau des paramètres à lier
 * @return array|false Tableau associatif de la ligne, ou false si aucun résultat
 * 
 * @example
 * $user = fetch_one("SELECT * FROM users WHERE id = :id", ['id' => 1]);
 * if ($user) {
 *     echo $user['username'];
 * }
 */
function fetch_one($sql, $params = []) {
    try {
        $stmt = execute_query($sql, $params);
        
        if ($stmt === false) {
            return false;
        }
        
        $result = $stmt->fetch();
        
        // fetch() retourne false si aucune ligne n'est trouvée
        return $result !== false ? $result : false;
        
    } catch (PDOException $e) {
        // Logger l'erreur
        log_error('Erreur lors de la récupération d\'une ligne: ' . $e->getMessage(), [
            'sql' => $sql,
            'params' => $params
        ]);
        
        return false;
    }
}

/**
 * Récupérer toutes les lignes de résultat
 * 
 * Exécute une requête SQL et retourne toutes les lignes du résultat.
 * Utile pour les requêtes qui retournent plusieurs enregistrements
 * (ex: listes, recherches, etc.)
 * 
 * @param string $sql Requête SQL avec des placeholders
 * @param array $params Tableau des paramètres à lier
 * @return array Tableau de tableaux associatifs (peut être vide si aucun résultat)
 * 
 * @example
 * $articles = fetch_all("SELECT * FROM articles WHERE category_id = :cat", ['cat' => 1]);
 * foreach ($articles as $article) {
 *     echo $article['title'];
 * }
 */
function fetch_all($sql, $params = []) {
    try {
        $stmt = execute_query($sql, $params);
        
        if ($stmt === false) {
            return [];
        }
        
        $results = $stmt->fetchAll();
        
        // fetchAll() retourne un tableau vide si aucune ligne n'est trouvée
        return $results !== false ? $results : [];
        
    } catch (PDOException $e) {
        // Logger l'erreur
        log_error('Erreur lors de la récupération de plusieurs lignes: ' . $e->getMessage(), [
            'sql' => $sql,
            'params' => $params
        ]);
        
        return [];
    }
}

/**
 * Obtenir l'ID du dernier enregistrement inséré
 * 
 * Retourne l'ID auto-incrémenté de la dernière insertion.
 * Doit être appelé immédiatement après une requête INSERT.
 * 
 * @return string|false ID du dernier enregistrement inséré, ou false en cas d'erreur
 * 
 * @example
 * execute_query("INSERT INTO users (email, username) VALUES (:email, :username)", $data);
 * $user_id = get_last_insert_id();
 */
function get_last_insert_id() {
    try {
        $pdo = get_db_connection();
        return $pdo->lastInsertId();
    } catch (PDOException $e) {
        log_error('Erreur lors de la récupération du dernier ID inséré: ' . $e->getMessage());
        return false;
    }
}

/**
 * Démarrer une transaction
 * 
 * Démarre une transaction de base de données pour grouper plusieurs
 * opérations qui doivent toutes réussir ou toutes échouer ensemble.
 * 
 * @return bool True si la transaction a démarré, false sinon
 * 
 * @example
 * begin_transaction();
 * try {
 *     execute_query("INSERT INTO ...");
 *     execute_query("UPDATE ...");
 *     commit_transaction();
 * } catch (Exception $e) {
 *     rollback_transaction();
 * }
 */
function begin_transaction() {
    try {
        $pdo = get_db_connection();
        return $pdo->beginTransaction();
    } catch (PDOException $e) {
        log_error('Erreur lors du démarrage de la transaction: ' . $e->getMessage());
        return false;
    }
}

/**
 * Valider une transaction
 * 
 * Valide (commit) toutes les opérations effectuées depuis begin_transaction().
 * Les modifications deviennent permanentes dans la base de données.
 * 
 * @return bool True si la validation a réussi, false sinon
 */
function commit_transaction() {
    try {
        $pdo = get_db_connection();
        return $pdo->commit();
    } catch (PDOException $e) {
        log_error('Erreur lors de la validation de la transaction: ' . $e->getMessage());
        return false;
    }
}

/**
 * Annuler une transaction
 * 
 * Annule (rollback) toutes les opérations effectuées depuis begin_transaction().
 * Les modifications sont annulées et la base de données reste inchangée.
 * 
 * @return bool True si l'annulation a réussi, false sinon
 */
function rollback_transaction() {
    try {
        $pdo = get_db_connection();
        return $pdo->rollBack();
    } catch (PDOException $e) {
        log_error('Erreur lors de l\'annulation de la transaction: ' . $e->getMessage());
        return false;
    }
}

/**
 * Fermer la connexion à la base de données
 * 
 * Ferme explicitement la connexion PDO.
 * Note: PHP ferme automatiquement les connexions à la fin du script,
 * cette fonction est donc rarement nécessaire.
 * 
 * @return void
 */
function close_db_connection() {
    global $db_connection;
    $db_connection = null;
}
