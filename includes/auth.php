<?php
/**
 * Module d'Authentification
 * Site Web Touristique du Burundi
 */

/**
 * Inscrire un nouvel utilisateur
 * Exigences 1.2, 1.7
 */
function register_user($email, $username, $password) {
    $email = sanitize_input($email);
    $username = sanitize_input($username);
    
    if (!validate_email($email)) {
        return ['success' => false, 'message' => 'Email invalide'];
    }
    
    $pwd_check = validate_password($password);
    if (!$pwd_check['valid']) {
        return ['success' => false, 'message' => $pwd_check['message']];
    }
    
    $existing = fetch_one("SELECT id FROM users WHERE email = :email", ['email' => $email]);
    if ($existing) {
        return ['success' => false, 'message' => 'Cet email est déjà utilisé'];
    }
    
    $password_hash = password_hash($password, PASSWORD_DEFAULT);
    
    $sql = "INSERT INTO users (email, username, password_hash, role, status) 
            VALUES (:email, :username, :password_hash, 'membre', 'actif')";
    
    $result = execute_query($sql, [
        'email' => $email,
        'username' => $username,
        'password_hash' => $password_hash
    ]);
    
    if ($result) {
        $user_id = get_last_insert_id();
        return ['success' => true, 'message' => 'Inscription réussie', 'user_id' => $user_id];
    }
    
    return ['success' => false, 'message' => 'Erreur lors de l\'inscription'];
}

/**
 * Connecter un utilisateur
 * Exigences 1.5, 1.6
 */
function login_user($email, $password) {
    $email = sanitize_input($email);
    
    $user = fetch_one("SELECT * FROM users WHERE email = :email", ['email' => $email]);
    
    if (!$user) {
        return ['success' => false, 'message' => 'Email ou mot de passe incorrect'];
    }
    
    if ($user['status'] === 'desactive') {
        return ['success' => false, 'message' => 'Votre compte a été désactivé'];
    }
    
    if (!password_verify($password, $user['password_hash'])) {
        return ['success' => false, 'message' => 'Email ou mot de passe incorrect'];
    }
    
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_role'] = $user['role'];
    $_SESSION['username'] = $user['username'];
    
    session_regenerate_id(true);
    
    return ['success' => true, 'message' => 'Connexion réussie', 'user' => $user];
}

/**
 * Vérifier si l'utilisateur est connecté
 */
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

/**
 * Obtenir l'utilisateur courant
 */
function get_logged_in_user() {
    if (!is_logged_in()) {
        return null;
    }
    
    if (isset($_SESSION['user_data'])) {
        return $_SESSION['user_data'];
    }
    
    $user = fetch_one("SELECT * FROM users WHERE id = :id", ['id' => $_SESSION['user_id']]);
    $_SESSION['user_data'] = $user;
    
    return $user;
}

/**
 * Vérifier si l'utilisateur est administrateur
 */
function is_admin() {
    return is_logged_in() && isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

/**
 * Déconnecter l'utilisateur
 * Exigence 1.8
 */
function logout_user() {
    $_SESSION = [];
    
    if (isset($_COOKIE[session_name()])) {
        setcookie(session_name(), '', time() - 3600, '/');
    }
    
    session_destroy();
}

/**
 * Protéger une page (rediriger si non connecté)
 */
function require_login() {
    if (!is_logged_in()) {
        header('Location: connexion.php');
        exit;
    }
}

/**
 * Protéger une page admin
 */
function require_admin() {
    require_login();
    if (!is_admin()) {
        header('Location: index.php');
        exit;
    }
}
