<?php
require_once 'config.php';
$page_title = 'Accueil';
include 'includes/header.php';

// Récupérer les articles en vedette (avec gestion d'erreur)
$featured_articles = [];
try {
    $featured_articles = get_all_articles();
    $featured_articles = array_slice($featured_articles, 0, 6);
} catch (Exception $e) {
    // Si la base de données n'est pas configurée, continuer sans articles
    if (ENVIRONMENT === 'development') {
        echo '<div class="alert alert-warning">Base de données non configurée. Visitez <a href="test.php">test.php</a> pour diagnostiquer.</div>';
    }
}
?>

<section class="hero">
    <div class="hero-content">
        <h1>Bienvenue au Burundi </h1>
        <p>Découvrez les merveilles touristiques du cœur de l'Afrique</p>
        <a href="pages/sites.php" class="btn btn-primary">Explorer les Sites</a>
    </div>
</section>

<section class="about">
    <h2>À Propos du Burundi</h2>
    <p>Le Burundi, situé au cœur de l'Afrique, est un pays aux paysages époustouflants. 
    Du majestueux Lac Tanganyika aux parcs nationaux préservés, en passant par la source du Nil, 
    le Burundi offre une expérience touristique unique et authentique.</p>
    
    <div class="burundi-map">
        <h3> Découvrez le Burundi</h3>
        <iframe 
            width="100%" 
            height="400" 
            frameborder="0" 
            style="border:0; border-radius: 8px; margin-top: 20px;" 
            src="https://www.google.com/maps?q=-3.3731,29.9189&output=embed&z=8"
            allowfullscreen>
        </iframe>
        <p style="text-align: center; margin-top: 10px;">
            <a href="https://www.google.com/maps/place/Burundi/@-3.3731,29.9189,8z" 
               target="_blank" class="btn btn-secondary">
                 Voir sur Google Maps
            </a>
        </p>
    </div>
</section>

<section class="featured-sites">
    <h2>Sites Touristiques en Vedette</h2>
    <div class="sites-grid">
        <?php foreach ($featured_articles as $article): ?>
            <div class="site-card">
                <?php if ($article['main_image']): ?>
                    <img src="images/uploads/<?php echo escape_html($article['main_image']); ?>" 
                         alt="<?php echo escape_html($article['title']); ?>">
                <?php endif; ?>
                <h3><?php echo escape_html($article['title']); ?></h3>
                <p class="category"><?php echo escape_html($article['category_name']); ?></p>
                <p><?php echo escape_html(substr($article['description'], 0, 150)); ?>...</p>
                <a href="pages/site-detail.php?id=<?php echo $article['id']; ?>" class="btn btn-secondary">En savoir plus</a>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
