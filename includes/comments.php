<?php
/**
 * Module de Gestion des Commentaires
 */

function add_comment($article_id, $user_id, $content) {
    $content = sanitize_input($content);
    
    if (empty($content)) {
        return ['success' => false, 'message' => 'Le commentaire ne peut pas être vide'];
    }
    
    $sql = "INSERT INTO comments (article_id, user_id, content, status) 
            VALUES (:article_id, :user_id, :content, 'approuve')";
    
    $result = execute_query($sql, [
        'article_id' => $article_id,
        'user_id' => $user_id,
        'content' => $content
    ]);
    
    if ($result) {
        return ['success' => true, 'comment_id' => get_last_insert_id()];
    }
    return ['success' => false, 'message' => 'Erreur lors de l\'ajout du commentaire'];
}

function get_comments_by_article($article_id, $limit = 50) {
    $sql = "SELECT c.*, u.username FROM comments c 
            JOIN users u ON c.user_id = u.id 
            WHERE c.article_id = :article_id AND c.status = 'approuve' 
            ORDER BY c.created_at DESC LIMIT :limit";
    
    return fetch_all($sql, ['article_id' => $article_id, 'limit' => $limit]);
}

function delete_comment($comment_id) {
    return execute_query("DELETE FROM comments WHERE id = :id", ['id' => $comment_id])
        ? ['success' => true] : ['success' => false];
}

function get_all_comments($page = 1, $per_page = 20) {
    $offset = ($page - 1) * $per_page;
    
    $sql = "SELECT c.*, u.username, a.title as article_title FROM comments c 
            JOIN users u ON c.user_id = u.id 
            JOIN articles a ON c.article_id = a.id 
            ORDER BY c.created_at DESC LIMIT :limit OFFSET :offset";
    
    $comments = fetch_all($sql, ['limit' => $per_page, 'offset' => $offset]);
    $total = fetch_one("SELECT COUNT(*) as count FROM comments")['count'];
    
    return [
        'comments' => $comments,
        'total' => $total,
        'pages' => ceil($total / $per_page)
    ];
}
