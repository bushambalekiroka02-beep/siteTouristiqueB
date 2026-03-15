<?php
require_once 'config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validate_csrf_token($_POST['csrf_token'])) {
        $error = 'Token de sécurité invalide';
    } else {
        $result = register_user($_POST['email'], $_POST['username'], $_POST['password']);
        if ($result['success']) {
            $success = $result['message'];
            header('Location: connexion.php?registered=1');
            exit;
        } else {
            $error = $result['message'];
        }
    }
}

$page_title = 'Inscription';
include 'includes/header.php';
?>

<div class="auth-container">
    <h1>Inscription</h1>
    
    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo escape_html($error); ?></div>
    <?php endif; ?>
    
    <form method="POST" class="auth-form" id="registerForm">
        <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
        
        <div class="form-group">
            <label for="email">Email </label>
            <input type="email" id="email" name="email" required>
        </div>
        
        <div class="form-group">
            <label for="username">Nom d'utilisateur </label>
            <input type="text" id="username" name="username" required>
        </div>
        
        <div class="form-group">
            <label for="password">Mot de passe  (minimum 8 caractères)</label>
            <input type="password" id="password" name="password" required minlength="8">
        </div>
        
        <button type="submit" class="btn btn-primary">S'inscrire</button>
    </form>
    
    <p class="auth-link">Déjà inscrit ? <a href="connexion.php">Se connecter</a></p>
</div>

<?php include 'includes/footer.php'; ?>
