<?php
/**
 * Module de Gestion des Articles
 */

function create_article($title, $description, $category_id, $main_image = null, $latitude = null, $longitude = null, $location_name = null) {
    $title = sanitize_input($title);
    $description = sanitize_input($description);
    $location_name = $location_name ? sanitize_input($location_name) : null;
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));
    
    $sql = "INSERT INTO articles (title, slug, description, category_id, main_image, latitude, longitude, location_name, status) 
            VALUES (:title, :slug, :description, :category_id, :main_image, :latitude, :longitude, :location_name, 'publie')";
    
    $result = execute_query($sql, [
        'title' => $title,
        'slug' => $slug,
        'description' => $description,
        'category_id' => $category_id,
        'main_image' => $main_image,
        'latitude' => $latitude,
        'longitude' => $longitude,
        'location_name' => $location_name
    ]);
    
    if ($result) {
        return ['success' => true, 'article_id' => get_last_insert_id()];
    }
    return ['success' => false, 'message' => 'Erreur lors de la création'];
}

function update_article($article_id, $title, $description, $category_id, $main_image = null, $latitude = null, $longitude = null, $location_name = null) {
    $title = sanitize_input($title);
    $description = sanitize_input($description);
    $location_name = $location_name ? sanitize_input($location_name) : null;
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));
    
    $sql = "UPDATE articles SET title = :title, slug = :slug, description = :description, 
            category_id = :category_id, latitude = :latitude, longitude = :longitude, location_name = :location_name" . 
            ($main_image ? ", main_image = :main_image" : "") . " WHERE id = :id";
    
    $params = [
        'title' => $title,
        'slug' => $slug,
        'description' => $description,
        'category_id' => $category_id,
        'latitude' => $latitude,
        'longitude' => $longitude,
        'location_name' => $location_name,
        'id' => $article_id
    ];
    
    if ($main_image) {
        $params['main_image'] = $main_image;
    }
    
    return execute_query($sql, $params) ? ['success' => true] : ['success' => false];
}

function delete_article($article_id) {
    return execute_query("DELETE FROM articles WHERE id = :id", ['id' => $article_id]) 
        ? ['success' => true] : ['success' => false];
}

function get_all_articles($category_id = null) {
    if ($category_id) {
        return fetch_all("SELECT a.*, c.name as category_name FROM articles a 
                         JOIN categories c ON a.category_id = c.id 
                         WHERE a.category_id = :cat AND a.status = 'publie' 
                         ORDER BY a.created_at DESC", ['cat' => $category_id]);
    }
    return fetch_all("SELECT a.*, c.name as category_name FROM articles a 
                     JOIN categories c ON a.category_id = c.id 
                     WHERE a.status = 'publie' ORDER BY a.created_at DESC");
}

function get_article_by_id($article_id) {
    return fetch_one("SELECT a.*, c.name as category_name FROM articles a 
                     JOIN categories c ON a.category_id = c.id WHERE a.id = :id", 
                     ['id' => $article_id]);
}

function upload_article_image($file) {
    $validation = validate_upload($file);
    if (!$validation['valid']) {
        return $validation;
    }
    
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid('img_', true) . '.' . $extension;
    $destination = UPLOAD_PATH . '/' . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        chmod($destination, 0644);
        return ['success' => true, 'filename' => $filename];
    }
    
    return ['success' => false, 'message' => 'Erreur lors de l\'upload'];
}
