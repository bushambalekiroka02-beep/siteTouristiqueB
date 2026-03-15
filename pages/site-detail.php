<?php
require_once '../config.php';
$page_depth = 1; // Nous sommes dans pages/site-detail.php

$article_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$article = get_article_by_id($article_id);

if (!$article) {
    header('Location: sites.php');
    exit;
}

$comments = get_comments_by_article($article_id);

// Récupérer les images de la galerie
$gallery_images = fetch_all("SELECT * FROM article_images WHERE article_id = :id ORDER BY display_order", ['id' => $article_id]);
$gallery_images = fetch_all("SELECT * FROM article_images WHERE article_id = :id ORDER BY display_order", ['id' => $article_id]);

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_comment'])) {
    if (!is_logged_in()) {
        $error = 'Vous devez être connecté pour commenter';
    } elseif (!validate_csrf_token($_POST['csrf_token'])) {
        $error = 'Token de sécurité invalide';
    } else {
        $result = add_comment($article_id, $_SESSION['user_id'], $_POST['content']);
        if ($result['success']) {
            $success = 'Commentaire ajouté avec succès';
            $comments = get_comments_by_article($article_id);
        } else {
            $error = $result['message'];
        }
    }
}

$page_title = $article['title'];
include '../includes/header.php';
?>

<article class="article-detail">
    <h1><?php echo escape_html($article['title']); ?></h1>
    <p class="category">Catégorie: <?php echo escape_html($article['category_name']); ?></p>
    
    <?php if ($article['main_image']): ?>
        <img src="../images/uploads/<?php echo escape_html($article['main_image']); ?>" 
             alt="<?php echo escape_html($article['title']); ?>" class="article-image">
    <?php endif; ?>
    
    <div class="article-content">
        <?php echo nl2br(escape_html($article['description'])); ?>
    </div>
    
    <?php if ($article['latitude'] && $article['longitude']): ?>
        <div class="location-section">
            <h3> Localisation</h3>
            <p><strong><?php echo escape_html($article['location_name']); ?></strong></p>
            <div class="map-container">
                <iframe 
                    width="100%" 
                    height="400" 
                    frameborder="0" 
                    style="border:0; border-radius: 8px;" 
                    src="https://www.google.com/maps?q=<?php echo $article['latitude']; ?>,<?php echo $article['longitude']; ?>&output=embed&z=12"
                    allowfullscreen>
                </iframe>
            </div>
            <p class="coordinates">
                Coordonnées GPS: <?php echo $article['latitude']; ?>, <?php echo $article['longitude']; ?>
                <a href="https://www.google.com/maps/dir/?api=1&destination=<?php echo $article['latitude']; ?>,<?php echo $article['longitude']; ?>" 
                   target="_blank" class="btn btn-secondary btn-small">
                     Obtenir l'itinéraire
                </a>
            </p>
        </div>
    <?php endif; ?>
    
    <?php if (!empty($gallery_images)): ?>
        <div class="gallery-section">
            <h3> Galerie Photos</h3>
            <div class="image-gallery">
                <?php foreach ($gallery_images as $image): ?>
                    <div class="gallery-item">
                        <img src="../images/uploads/<?php echo escape_html($image['filename']); ?>" 
                             alt="<?php echo escape_html($image['caption']); ?>">
                        <?php if ($image['caption']): ?>
                            <p class="image-caption"><?php echo escape_html($image['caption']); ?></p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</article>

<section class="comments-section">
    <h2>Commentaires (<?php echo count($comments); ?>)</h2>
    
    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo escape_html($error); ?></div>
    <?php endif; ?>
    
    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo escape_html($success); ?></div>
    <?php endif; ?>
    
    <?php if (is_logged_in()): ?>
        <form method="POST" class="comment-form">
            <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
            <textarea name="content" placeholder="Votre commentaire..." required></textarea>
            <button type="submit" name="add_comment" class="btn btn-primary">Publier</button>
        </form>
    <?php else: ?>
        <p><a href="../connexion.php">Connectez-vous</a> pour laisser un commentaire.</p>
    <?php endif; ?>
    
    <div class="comments-list">
        <?php foreach ($comments as $comment): ?>
            <div class="comment">
                <div class="comment-header">
                    <strong><?php echo escape_html($comment['username']); ?></strong>
                    <span class="comment-date"><?php echo date('d/m/Y à H:i', strtotime($comment['created_at'])); ?></span>
                </div>
                <p><?php echo nl2br(escape_html($comment['content'])); ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
