<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Test de la page users.php</h1>";

try {
    require_once '../../config.php';
    echo "<p>✓ Config chargé</p>";
    
    // Test de la fonction require_admin
    if (function_exists('require_admin')) {
        echo "<p>✓ Fonction require_admin existe</p>";
    } else {
        echo "<p>✗ Fonction require_admin n'existe pas</p>";
    }
    
    // Test de connexion
    if (is_logged_in()) {
        echo "<p>✓ Utilisateur connecté</p>";
        if (is_admin()) {
            echo "<p>✓ Utilisateur est admin</p>";
        } else {
            echo "<p>✗ Utilisateur n'est pas admin</p>";
        }
    } else {
        echo "<p>✗ Utilisateur non connecté</p>";
    }
    
    // Test de récupération des users
    $users = fetch_all("SELECT * FROM users ORDER BY created_at DESC");
    echo "<p>✓ " . count($users) . " utilisateur(s) trouvé(s)</p>";
    
    echo "<h2>Liste des utilisateurs:</h2>";
    echo "<pre>";
    print_r($users);
    echo "</pre>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Erreur: " . $e->getMessage() . "</p>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}
?>
