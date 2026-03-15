<?php
require_once '../../config.php';
require_admin();
$page_depth = 2;

// Suppression d'article
if (isset($_GET['delete'])) {
    $article_id = (int)$_GET['delete'];
    delete_article($article_id);
    header('Location: articles.php?deleted=1');
    exit;
}

$articles = fetch_all("SELECT a.*, c.name as category_name FROM articles a 
                       JOIN categories c ON a.category_id = c.id 
                       ORDER BY a.created_at DESC");

$page_title = 'Gestion des Articles';
include '../../includes/header.php';
?>

<div class="admin-container">
    <h1>📝 Gestion des Articles</h1>
    
    <?php if (isset($_GET['deleted'])): ?>
        <div class="alert alert-success">Article supprimé avec succès</div>
    <?php endif; ?>
    
    <?php if (isset($_GET['added'])): ?>
        <div class="alert alert-success">Article ajouté avec succès</div>
    <?php endif; ?>
    
    <a href="article-add.php" class="btn btn-primary">➕ Nouvel Article</a>
    
    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Titre</th>
                <th>Catégorie</th>
                <th>Statut</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($articles as $article): ?>
                <tr>
                    <td><?php echo $article['id']; ?></td>
                    <td><?php echo escape_html($article['title']); ?></td>
                    <td><?php echo escape_html($article['category_name']); ?></td>
                    <td><?php echo $article['status']; ?></td>
                    <td><?php echo date('d/m/Y', strtotime($article['created_at'])); ?></td>
                    <td>
                        <a href="../site-detail.php?id=<?php echo $article['id']; ?>" class="btn btn-small">👁️ Voir</a>
                        <a href="article-edit.php?id=<?php echo $article['id']; ?>" class="btn btn-small">✏️ Modifier</a>
                        <a href="articles.php?delete=<?php echo $article['id']; ?>" 
                           onclick="return confirm('Supprimer cet article ?')" 
                           class="btn btn-small btn-danger">🗑️ Supprimer</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include '../../includes/footer.php'; ?>
