<?php
require_once '../config.php';
$page_depth = 1; // Nous sommes dans pages/contact.php

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validate_csrf_token($_POST['csrf_token'])) {
        $error = 'Token de sécurité invalide';
    } else {
        $name = sanitize_input($_POST['name']);
        $email = sanitize_input($_POST['email']);
        $subject = sanitize_input($_POST['subject']);
        $message = sanitize_input($_POST['message']);
        
        if (!validate_email($email)) {
            $error = 'Email invalide';
        } else {
            $sql = "INSERT INTO contact_messages (name, email, subject, message) 
                    VALUES (:name, :email, :subject, :message)";
            $result = execute_query($sql, [
                'name' => $name,
                'email' => $email,
                'subject' => $subject,
                'message' => $message
            ]);
            
            if ($result) {
                $success = 'Votre message a été envoyé avec succès. Nous vous répondrons bientôt.';
            } else {
                $error = 'Erreur lors de l\'envoi du message';
            }
        }
    }
}

$page_title = 'Contact';
include '../includes/header.php';
?>

<div class="contact-container">
    <h1>Contactez-nous</h1>
    <p>Vous avez des questions sur les sites touristiques du Burundi ? N'hésitez pas à nous contacter.</p>
    
    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo escape_html($error); ?></div>
    <?php endif; ?>
    
    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo escape_html($success); ?></div>
    <?php endif; ?>
    
    <form method="POST" class="contact-form" id="contactForm">
        <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
        
        <div class="form-group">
            <label for="name">Nom </label>
            <input type="text" id="name" name="name" required>
        </div>
        
        <div class="form-group">
            <label for="email">Email </label>
            <input type="email" id="email" name="email" required>
        </div>
        
        <div class="form-group">
            <label for="subject">Sujet </label>
            <input type="text" id="subject" name="subject" required>
        </div>
        
        <div class="form-group">
            <label for="message">Message </label>
            <textarea id="message" name="message" rows="6" required></textarea>
        </div>
        
        <button type="submit" class="btn btn-primary">Envoyer</button>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
