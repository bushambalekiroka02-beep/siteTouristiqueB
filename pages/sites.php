<?php
require_once '../config.php';
$page_depth = 1; // Nous sommes dans pages/sites.php

$category_id = isset($_GET['category']) ? (int)$_GET['category'] : null;
$articles = get_all_articles($category_id);
$categories = fetch_all("SELECT * FROM categories ORDER BY name");

$page_title = 'Sites Touristiques';
include '../includes/header.php';
?>

<h1>Sites Touristiques du Burundi</h1>

<div class="category-filter">
    <a href="sites.php" class="btn <?php echo !$category_id ? 'btn-primary' : 'btn-secondary'; ?>">Tous</a>
    <?php foreach ($categories as $cat): ?>
        <a href="sites.php?category=<?php echo $cat['id']; ?>" 
           class="btn <?php echo $category_id == $cat['id'] ? 'btn-primary' : 'btn-secondary'; ?>">
            <?php echo escape_html($cat['name']); ?>
        </a>
    <?php endforeach; ?>
</div>

<div class="sites-grid">
    <?php if (empty($articles)): ?>
        <p>Aucun site touristique disponible pour le moment.</p>
    <?php else: ?>
        <?php foreach ($articles as $article): ?>
            <div class="site-card">
                <?php if ($article['main_image']): ?>
                    <img src="../images/uploads/<?php echo escape_html($article['main_image']); ?>" 
                         alt="<?php echo escape_html($article['title']); ?>">
                <?php endif; ?>
                <h3><?php echo escape_html($article['title']); ?></h3>
                <p class="category"><?php echo escape_html($article['category_name']); ?></p>
                <p><?php echo escape_html(substr($article['description'], 0, 200)); ?>...</p>
                <a href="site-detail.php?id=<?php echo $article['id']; ?>" class="btn btn-secondary">Découvrir</a>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
