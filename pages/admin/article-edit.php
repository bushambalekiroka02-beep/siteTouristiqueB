<?php
require_once '../../config.php';
require_admin();
$page_depth = 2;

$article_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$article = get_article_by_id($article_id);

if (!$article) {
    header('Location: articles.php');
    exit;
}

$error = '';
$success = '';

// Récupérer les catégories
$categories = fetch_all("SELECT * FROM categories ORDER BY name");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validate_csrf_token($_POST['csrf_token'])) {
        $error = 'Token de sécurité invalide';
    } else {
        $title = sanitize_input($_POST['title']);
        $description = sanitize_input($_POST['description']);
        $category_id = (int)$_POST['category_id'];
        $latitude = !empty($_POST['latitude']) ? (float)$_POST['latitude'] : null;
        $longitude = !empty($_POST['longitude']) ? (float)$_POST['longitude'] : null;
        $location_name = sanitize_input($_POST['location_name']);
        
        // Upload de l'image principale
        $main_image = $article['main_image'];
        if (isset($_FILES['main_image']) && $_FILES['main_image']['error'] === UPLOAD_ERR_OK) {
            $upload_result = upload_article_image($_FILES['main_image']);
            if ($upload_result['success']) {
                $main_image = $upload_result['filename'];
            } else {
                $error = $upload_result['message'];
            }
        }
        
        if (empty($error)) {
            // Créer le slug
            $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));
            
            // Mettre à jour l'article
            $sql = "UPDATE articles SET 
                    title = :title, 
                    slug = :slug, 
                    description = :description, 
                    category_id = :category_id, 
                    main_image = :main_image,
                    latitude = :latitude,
                    longitude = :longitude,
                    location_name = :location_name
                    WHERE id = :id";
            
            $result = execute_query($sql, [
                'title' => $title,
                'slug' => $slug,
                'description' => $description,
                'category_id' => $category_id,
                'main_image' => $main_image,
                'latitude' => $latitude,
                'longitude' => $longitude,
                'location_name' => $location_name,
                'id' => $article_id
            ]);
            
            if ($result) {
                $success = 'Article mis à jour avec succès';
                $article = get_article_by_id($article_id);
            } else {
                $error = 'Erreur lors de la mise à jour';
            }
        }
    }
}

$page_title = 'Modifier l\'Article';
include '../../includes/header.php';
?>

<div class="admin-container">
    <h1>  Modifier l'Article</h1>
    
    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo escape_html($error); ?></div>
    <?php endif; ?>
    
    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo escape_html($success); ?></div>
    <?php endif; ?>
    
    <form method="POST" enctype="multipart/form-data" class="article-form">
        <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
        
        <div class="form-group">
            <label for="title">Titre *</label>
            <input type="text" id="title" name="title" required 
                   value="<?php echo escape_html($article['title']); ?>">
        </div>
        
        <div class="form-group">
            <label for="category_id">Catégorie *</label>
            <select id="category_id" name="category_id" required>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo $cat['id']; ?>"
                            <?php echo $article['category_id'] == $cat['id'] ? 'selected' : ''; ?>>
                        <?php echo escape_html($cat['name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="form-group">
            <label for="description">Description *</label>
            <textarea id="description" name="description" rows="10" required><?php echo escape_html($article['description']); ?></textarea>
        </div>
        
        <div class="form-group">
            <label for="main_image">Image Principale</label>
            <?php if ($article['main_image']): ?>
                <div style="margin-bottom: 10px;">
                    <img src="../../images/uploads/<?php echo escape_html($article['main_image']); ?>" 
                         style="max-width: 200px; border-radius: 4px;">
                </div>
            <?php endif; ?>
            <input type="file" id="main_image" name="main_image" accept="image/jpeg,image/png,image/gif">
            <small>Formats acceptés: JPG, PNG, GIF. Taille max: 5MB</small>
        </div>
        
        <h3>  Localisation GPS (optionnel)</h3>
        
        <div class="form-row">
            <div class="form-group">
                <label for="latitude">Latitude</label>
                <input type="text" id="latitude" name="latitude" placeholder="-3.3708"
                       value="<?php echo escape_html($article['latitude'] ?? ''); ?>">
            </div>
            
            <div class="form-group">
                <label for="longitude">Longitude</label>
                <input type="text" id="longitude" name="longitude" placeholder="29.3559"
                       value="<?php echo escape_html($article['longitude'] ?? ''); ?>">
            </div>
        </div>
        
        <div class="form-group">
            <label for="location_name">Nom du Lieu</label>
            <input type="text" id="location_name" name="location_name" placeholder="Ex: Bujumbura, Burundi"
                   value="<?php echo escape_html($article['location_name'] ?? ''); ?>">
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">💾 Enregistrer</button>
            <a href="articles.php" class="btn btn-secondary">❌ Annuler</a>
            <a href="../site-detail.php?id=<?php echo $article_id; ?>" class="btn btn-secondary">👁️ Voir</a>
        </div>
    </form>
</div>

<?php include '../../includes/footer.php'; ?>
