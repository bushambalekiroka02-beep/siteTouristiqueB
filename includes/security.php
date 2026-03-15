<?php
/**
 * Module de Sécurité - Site Web Touristique du Burundi
 */

function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function validate_csrf_token($token) {
    return isset($_SESSION['csrf_token']) && 
           hash_equals($_SESSION['csrf_token'], $token);
}

function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    return $data;
}

function escape_html($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function validate_password($password) {
    if (strlen($password) < 8) {
        return [
            'valid' => false, 
            'message' => 'Le mot de passe doit contenir au moins 8 caractères'
        ];
    }
    
    return [
        'valid' => true, 
        'message' => ''
    ];
}

function validate_upload($file) {
    if (!isset($file['tmp_name']) || empty($file['tmp_name'])) {
        return [
            'valid' => false, 
            'message' => 'Aucun fichier n\'a été uploadé'
        ];
    }
    
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return [
            'valid' => false, 
            'message' => 'Erreur lors de l\'upload du fichier'
        ];
    }
    
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
    $max_size = 5 * 1024 * 1024;
    
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    if (!in_array($mime, $allowed_types)) {
        return [
            'valid' => false, 
            'message' => 'Format de fichier non autorisé. Seuls JPEG, PNG et GIF sont acceptés'
        ];
    }
    
    if ($file['size'] > $max_size) {
        return [
            'valid' => false, 
            'message' => 'Fichier trop volumineux. Taille maximale: 5MB'
        ];
    }
    
    return [
        'valid' => true, 
        'message' => ''
    ];
}
