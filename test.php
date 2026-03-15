<?php
// Page de test simple pour diagnostiquer le problème
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Test de Configuration</h1>";

// Test 1: PHP fonctionne
echo "<p>✓ PHP fonctionne correctement</p>";

// Test 2: Charger config.php
try {
    require_once 'config.php';
    echo "<p>✓ config.php chargé avec succès</p>";
} catch (Exception $e) {
    echo "<p>✗ Erreur config.php: " . $e->getMessage() . "</p>";
    exit;
}

// Test 3: Connexion à la base de données
try {
    $pdo = get_db_connection();
    echo "<p>✓ Connexion à la base de données réussie</p>";
} catch (Exception $e) {
    echo "<p>✗ Erreur de connexion à la base de données: " . $e->getMessage() . "</p>";
    echo "<p><strong>Solution:</strong> Créez la base de données 'burundi_tourism' dans phpMyAdmin</p>";
    exit;
}

// Test 4: Vérifier les tables
try {
    $tables = fetch_all("SHOW TABLES");
    if (empty($tables)) {
        echo "<p>⚠ Base de données vide - aucune table trouvée</p>";
        echo "<p><strong>Solution:</strong> Importez le fichier database.sql dans phpMyAdmin</p>";
    } else {
        echo "<p>✓ Tables trouvées: " . count($tables) . "</p>";
        foreach ($tables as $table) {
            echo "<li>" . array_values($table)[0] . "</li>";
        }
    }
} catch (Exception $e) {
    echo "<p>✗ Erreur lors de la vérification des tables: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<p><a href='index.php'>Retour à l'accueil</a></p>";
?>
