<?php
require_once '../../config.php';
require_admin();
$page_depth = 2;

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
        $main_image = null;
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
            
            // Insérer l'article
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
                $article_id = get_last_insert_id();
                header('Location: articles.php?added=1');
                exit;
            } else {
                $error = 'Erreur lors de la création de l\'article';
            }
        }
    }
}

$page_title = 'Ajouter un Article';
include '../../includes/header.php';
?>

<div class="admin-container">
    <h1>  Ajouter un Article</h1>
    
    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo escape_html($error); ?></div>
    <?php endif; ?>
    
    <form method="POST" enctype="multipart/form-data" class="article-form">
        <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
        
        <div class="form-group">
            <label for="title">Titre *</label>
            <input type="text" id="title" name="title" required 
                   value="<?php echo isset($_POST['title']) ? escape_html($_POST['title']) : ''; ?>">
        </div>
        
        <div class="form-group">
            <label for="category_id">Catégorie *</label>
            <select id="category_id" name="category_id" required>
                <option value="">-- Sélectionner --</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo $cat['id']; ?>"
                            <?php echo (isset($_POST['category_id']) && $_POST['category_id'] == $cat['id']) ? 'selected' : ''; ?>>
                        <?php echo escape_html($cat['name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="form-group">
            <label for="description">Description *</label>
            <textarea id="description" name="description" rows="10" required><?php echo isset($_POST['description']) ? escape_html($_POST['description']) : ''; ?></textarea>
        </div>
        
        <div class="form-group">
            <label for="main_image">Image Principale</label>
            <input type="file" id="main_image" name="main_image" accept="image/jpeg,image/png,image/gif">
            <small>Formats acceptés: JPG, PNG, GIF. Taille max: 5MB</small>
        </div>
        
        <h3>  Localisation GPS (optionnel)</h3>
        
        <div class="form-row">
            <div class="form-group">
                <label for="latitude">Latitude</label>
                <input type="text" id="latitude" name="latitude" placeholder="-3.3708"
                       value="<?php echo isset($_POST['latitude']) ? escape_html($_POST['latitude']) : ''; ?>">
            </div>
            
            <div class="form-group">
                <label for="longitude">Longitude</label>
                <input type="text" id="longitude" name="longitude" placeholder="29.3559"
                       value="<?php echo isset($_POST['longitude']) ? escape_html($_POST['longitude']) : ''; ?>">
            </div>
        </div>
        
        <div class="form-group">
            <label for="location_name">Nom du Lieu</label>
            <input type="text" id="location_name" name="location_name" placeholder="Ex: Bujumbura, Burundi"
                   value="<?php echo isset($_POST['location_name']) ? escape_html($_POST['location_name']) : ''; ?>">
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">✅ Créer l'Article</button>
            <a href="articles.php" class="btn btn-secondary">❌ Annuler</a>
        </div>
    </form>
</div>

<?php include '../../includes/footer.php'; ?>
