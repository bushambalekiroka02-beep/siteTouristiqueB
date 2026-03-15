<?php
/**
 * Page de vérification de la configuration
 */

require_once 'config.php';

$checks = [];

// Test 1: Connexion à la base de données
try {
    $pdo = get_db_connection();
    $checks[] = ['name' => 'Connexion à la base de données', 'status' => true, 'message' => 'OK'];
} catch (Exception $e) {
    $checks[] = ['name' => 'Connexion à la base de données', 'status' => false, 'message' => $e->getMessage()];
}

// Test 2: Vérifier les tables
$tables_required = ['users', 'categories', 'articles', 'article_images', 'comments', 'contact_messages'];
$tables_found = [];
try {
    $result = fetch_all("SHOW TABLES");
    foreach ($result as $row) {
        $tables_found[] = array_values($row)[0];
    }
    
    $missing_tables = array_diff($tables_required, $tables_found);
    if (empty($missing_tables)) {
        $checks[] = ['name' => 'Tables de la base de données', 'status' => true, 'message' => count($tables_found) . ' tables trouvées'];
    } else {
        $checks[] = ['name' => 'Tables de la base de données', 'status' => false, 'message' => 'Tables manquantes: ' . implode(', ', $missing_tables)];
    }
} catch (Exception $e) {
    $checks[] = ['name' => 'Tables de la base de données', 'status' => false, 'message' => $e->getMessage()];
}

// Test 3: Vérifier les colonnes GPS
try {
    $columns = fetch_all("SHOW COLUMNS FROM articles LIKE 'latitude'");
    if (!empty($columns)) {
        $checks[] = ['name' => 'Colonnes GPS (latitude/longitude)', 'status' => true, 'message' => 'Colonnes GPS présentes'];
    } else {
        $checks[] = ['name' => 'Colonnes GPS (latitude/longitude)', 'status' => false, 'message' => 'Exécutez update_add_maps.sql'];
    }
} catch (Exception $e) {
    $checks[] = ['name' => 'Colonnes GPS', 'status' => false, 'message' => $e->getMessage()];
}

// Test 4: Vérifier les articles
try {
    $count = fetch_one("SELECT COUNT(*) as count FROM articles")['count'];
    if ($count > 0) {
        $checks[] = ['name' => 'Articles', 'status' => true, 'message' => $count . ' article(s) trouvé(s)'];
    } else {
        $checks[] = ['name' => 'Articles', 'status' => false, 'message' => 'Aucun article. La base est vide.'];
    }
} catch (Exception $e) {
    $checks[] = ['name' => 'Articles', 'status' => false, 'message' => $e->getMessage()];
}

// Test 5: Vérifier les images
try {
    $count = fetch_one("SELECT COUNT(*) as count FROM article_images")['count'];
    if ($count > 0) {
        $checks[] = ['name' => 'Images de galerie', 'status' => true, 'message' => $count . ' image(s) dans la galerie'];
    } else {
        $checks[] = ['name' => 'Images de galerie', 'status' => false, 'message' => 'Exécutez insert_all_images.sql'];
    }
} catch (Exception $e) {
    $checks[] = ['name' => 'Images de galerie', 'status' => false, 'message' => $e->getMessage()];
}

// Test 6: Vérifier le compte admin
try {
    $admin = fetch_one("SELECT * FROM users WHERE role = 'admin' LIMIT 1");
    if ($admin) {
        $checks[] = ['name' => 'Compte administrateur', 'status' => true, 'message' => 'Admin: ' . $admin['email']];
    } else {
        $checks[] = ['name' => 'Compte administrateur', 'status' => false, 'message' => 'Aucun admin. Utilisez create_admin.php'];
    }
} catch (Exception $e) {
    $checks[] = ['name' => 'Compte administrateur', 'status' => false, 'message' => $e->getMessage()];
}

// Test 7: Vérifier les dossiers d'images
$image_folders = ['images/uploads', 'images/sites'];
foreach ($image_folders as $folder) {
    if (is_dir($folder) && is_writable($folder)) {
        $files = glob($folder . '/*.{jpg,jpeg,png,gif}', GLOB_BRACE);
        $checks[] = ['name' => 'Dossier ' . $folder, 'status' => true, 'message' => count($files) . ' image(s)'];
    } else {
        $checks[] = ['name' => 'Dossier ' . $folder, 'status' => false, 'message' => 'Dossier manquant ou non accessible'];
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vérification de la Configuration</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #2c5f2d;
            margin-top: 0;
        }
        .check-item {
            padding: 15px;
            margin-bottom: 10px;
            border-radius: 4px;
            border-left: 4px solid;
        }
        .check-success {
            background: #d4edda;
            border-color: #28a745;
        }
        .check-error {
            background: #f8d7da;
            border-color: #dc3545;
        }
        .check-name {
            font-weight: bold;
            margin-bottom: 5px;
        }
        .check-message {
            color: #666;
            font-size: 14px;
        }
        .icon {
            font-size: 20px;
            margin-right: 10px;
        }
        .links {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
        }
        .links a {
            display: inline-block;
            margin-right: 15px;
            color: #2c5f2d;
            text-decoration: none;
            padding: 8px 15px;
            border: 1px solid #2c5f2d;
            border-radius: 4px;
        }
        .links a:hover {
            background: #2c5f2d;
            color: white;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔍 Vérification de la Configuration</h1>
        
        <?php foreach ($checks as $check): ?>
            <div class="check-item <?php echo $check['status'] ? 'check-success' : 'check-error'; ?>">
                <div class="check-name">
                    <span class="icon"><?php echo $check['status'] ? '✅' : '❌'; ?></span>
                    <?php echo $check['name']; ?>
                </div>
                <div class="check-message">
                    <?php echo $check['message']; ?>
                </div>
            </div>
        <?php endforeach; ?>
        
        <div class="links">
            <a href="index.php">🏠 Accueil</a>
            <a href="create_admin.php">👤 Créer Admin</a>
            <a href="connexion.php">🔐 Connexion</a>
            <a href="test.php">🧪 Test DB</a>
        </div>
    </div>
</body>
</html>
