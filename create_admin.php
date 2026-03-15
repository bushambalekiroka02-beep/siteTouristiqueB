<?php
/**
 * Page pour créer un compte administrateur
 * À SUPPRIMER après utilisation pour des raisons de sécurité!
 */

require_once 'config.php';

$message = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize_input($_POST['email']);
    $username = sanitize_input($_POST['username']);
    $password = $_POST['password'];
    
    // Validation
    if (!validate_email($email)) {
        $message = 'Email invalide';
    } elseif (strlen($password) < 8) {
        $message = 'Le mot de passe doit contenir au moins 8 caractères';
    } else {
        // Vérifier si l'email existe déjà
        $existing = fetch_one("SELECT id FROM users WHERE email = :email", ['email' => $email]);
        
        if ($existing) {
            $message = 'Cet email est déjà utilisé';
        } else {
            // Créer le compte admin
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            
            $sql = "INSERT INTO users (email, username, password_hash, role, status) 
                    VALUES (:email, :username, :password_hash, 'admin', 'actif')";
            
            $result = execute_query($sql, [
                'email' => $email,
                'username' => $username,
                'password_hash' => $password_hash
            ]);
            
            if ($result) {
                $success = true;
                $message = 'Compte administrateur créé avec succès!';
            } else {
                $message = 'Erreur lors de la création du compte';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer un Administrateur</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 500px;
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
        .alert {
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .alert-warning {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }
        input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
            box-sizing: border-box;
        }
        button {
            width: 100%;
            padding: 12px;
            background: #2c5f2d;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
        }
        button:hover {
            background: #1e4620;
        }
        .links {
            margin-top: 20px;
            text-align: center;
        }
        .links a {
            color: #2c5f2d;
            text-decoration: none;
        }
        .links a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔐 Créer un Administrateur</h1>
        
        <div class="alert alert-warning">
            <strong>⚠️ Attention:</strong> Supprimez ce fichier (create_admin.php) après avoir créé votre compte admin pour des raisons de sécurité!
        </div>
        
        <?php if ($message): ?>
            <div class="alert <?php echo $success ? 'alert-success' : 'alert-error'; ?>">
                <?php echo escape_html($message); ?>
            </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="links">
                <a href="connexion.php">→ Se connecter maintenant</a><br><br>
                <a href="index.php">→ Retour à l'accueil</a>
            </div>
        <?php else: ?>
            <form method="POST">
                <div class="form-group">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" required 
                           value="<?php echo isset($_POST['email']) ? escape_html($_POST['email']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="username">Nom d'utilisateur *</label>
                    <input type="text" id="username" name="username" required
                           value="<?php echo isset($_POST['username']) ? escape_html($_POST['username']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="password">Mot de passe * (minimum 8 caractères)</label>
                    <input type="password" id="password" name="password" required minlength="8">
                </div>
                
                <button type="submit">Créer le compte administrateur</button>
            </form>
            
            <div class="links">
                <a href="index.php">← Retour à l'accueil</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
