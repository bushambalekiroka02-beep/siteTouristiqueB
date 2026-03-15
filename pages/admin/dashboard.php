<?php
require_once '../../config.php';
require_admin();
$page_depth = 2;

// Statistiques
$stats = [
    'total_articles' => fetch_one("SELECT COUNT(*) as count FROM articles")['count'],
    'total_users' => fetch_one("SELECT COUNT(*) as count FROM users WHERE role = 'membre'")['count'],
    'total_comments' => fetch_one("SELECT COUNT(*) as count FROM comments")['count'],
    'pending_comments' => fetch_one("SELECT COUNT(*) as count FROM comments WHERE status = 'en_attente'")['count'],
    'unread_messages' => fetch_one("SELECT COUNT(*) as count FROM contact_messages WHERE status = 'non_lu'")['count']
];

$page_title = 'Dashboard Admin';
include '../../includes/header.php';
?>

<div class="admin-container">
    <h1>  Tableau de Bord Administrateur</h1>
    
    <div class="stats-grid">
        <div class="stat-card">
            <h3>📝 Articles</h3>
            <p class="stat-number"><?php echo $stats['total_articles']; ?></p>
            <a href="articles.php" class="btn btn-secondary">Gérer</a>
        </div>
        
        <div class="stat-card">
            <h3>👥 Membres</h3>
            <p class="stat-number"><?php echo $stats['total_users']; ?></p>
            <a href="users.php" class="btn btn-secondary">Gérer</a>
        </div>
        
        <div class="stat-card">
            <h3>💬 Commentaires</h3>
            <p class="stat-number"><?php echo $stats['total_comments']; ?></p>
            <?php if ($stats['pending_comments'] > 0): ?>
                <span class="badge">⚠️ <?php echo $stats['pending_comments']; ?> en attente</span>
            <?php endif; ?>
            <a href="comments.php" class="btn btn-secondary">Gérer</a>
        </div>
        
        <div class="stat-card">
            <h3>✉️ Messages</h3>
            <p class="stat-number"><?php echo $stats['unread_messages']; ?></p>
            <a href="messages.php" class="btn btn-secondary">Voir</a>
        </div>
    </div>
    
    <div class="admin-actions">
        <h2>Actions Rapides</h2>
        <a href="article-add.php" class="btn btn-primary"> Ajouter un Article</a>
        <a href="../../index.php" class="btn btn-secondary"> Retour au Site</a>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
