<?php
require_once '../../config.php';
require_admin();
$page_depth = 2;

// Actions sur les commentaires
if (isset($_GET['action']) && isset($_GET['id'])) {
    $comment_id = (int)$_GET['id'];
    $action = $_GET['action'];
    
    if ($action === 'approve') {
        execute_query("UPDATE comments SET status = 'approuve' WHERE id = :id", ['id' => $comment_id]);
        header('Location: comments.php?approved=1');
        exit;
    } elseif ($action === 'reject') {
        execute_query("UPDATE comments SET status = 'rejete' WHERE id = :id", ['id' => $comment_id]);
        header('Location: comments.php?rejected=1');
        exit;
    } elseif ($action === 'delete') {
        delete_comment($comment_id);
        header('Location: comments.php?deleted=1');
        exit;
    }
}

// Récupérer tous les commentaires
$comments = fetch_all("SELECT c.*, u.username, u.email, a.title as article_title 
                       FROM comments c 
                       JOIN users u ON c.user_id = u.id 
                       JOIN articles a ON c.article_id = a.id 
                       ORDER BY c.created_at DESC");

$page_title = 'Gestion des Commentaires';
include '../../includes/header.php';
?>

<div class="admin-container">
    <h1> Gestion des Commentaires</h1>
    
    <?php if (isset($_GET['deleted'])): ?>
        <div class="alert alert-success">Commentaire supprimé avec succès</div>
    <?php endif; ?>
    
    <?php if (isset($_GET['approved'])): ?>
        <div class="alert alert-success">Commentaire approuvé avec succès</div>
    <?php endif; ?>
    
    <?php if (isset($_GET['rejected'])): ?>
        <div class="alert alert-success">Commentaire rejeté avec succès</div>
    <?php endif; ?>
    
    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Utilisateur</th>
                <th>Article</th>
                <th>Commentaire</th>
                <th>Statut</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($comments as $comment): ?>
                <tr>
                    <td><?php echo $comment['id']; ?></td>
                    <td><?php echo escape_html($comment['username']); ?></td>
                    <td><?php echo escape_html($comment['article_title']); ?></td>
                    <td><?php echo escape_html(substr($comment['content'], 0, 100)); ?>...</td>
                    <td>
                        <?php if ($comment['status'] === 'approuve'): ?>
                            <span class="badge badge-success">Approuvé</span>
                        <?php elseif ($comment['status'] === 'en_attente'): ?>
                            <span class="badge badge-warning">En attente</span>
                        <?php else: ?>
                            <span class="badge badge-danger">Rejeté</span>
                        <?php endif; ?>
                    </td>
                    <td><?php echo date('d/m/Y H:i', strtotime($comment['created_at'])); ?></td>
                    <td>
                        <?php if ($comment['status'] !== 'approuve'): ?>
                            <a href="comments.php?action=approve&id=<?php echo $comment['id']; ?>" 
                               class="btn btn-small">✅ Approuver</a>
                        <?php endif; ?>
                        <?php if ($comment['status'] !== 'rejete'): ?>
                            <a href="comments.php?action=reject&id=<?php echo $comment['id']; ?>" 
                               class="btn btn-small">❌ Rejeter</a>
                        <?php endif; ?>
                        <a href="comments.php?action=delete&id=<?php echo $comment['id']; ?>" 
                           onclick="return confirm('Supprimer ce commentaire ?')" 
                           class="btn btn-small btn-danger">🗑️ Supprimer</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include '../../includes/footer.php'; ?>
