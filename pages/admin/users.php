<?php
$page_depth = 2;
require_once '../../config.php';
require_admin();

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $user_id = intval($_POST['user_id'] ?? 0);
    
    if ($action === 'toggle_status' && $user_id > 0) {
        $user = fetch_one("SELECT status FROM users WHERE id = :id", ['id' => $user_id]);
        if ($user) {
            $new_status = ($user['status'] === 'actif') ? 'desactive' : 'actif';
            execute_query("UPDATE users SET status = :status WHERE id = :id", [
                'status' => $new_status,
                'id' => $user_id
            ]);
            $message = "Statut modifié";
        }
    }
    
    if ($action === 'delete' && $user_id > 0) {
        $user = fetch_one("SELECT role FROM users WHERE id = :id", ['id' => $user_id]);
        if ($user && $user['role'] !== 'admin') {
            execute_query("DELETE FROM users WHERE id = :id", ['id' => $user_id]);
            $message = "Utilisateur supprimé";
        }
    }
}

$users = fetch_all("SELECT id, email, username, role, status, created_at FROM users ORDER BY created_at DESC");
$page_title = "Gestion des Utilisateurs";
require_once '../../includes/header.php';
require_once '../../includes/nav.php';
?>
<div class="admin-container">
    <h1>Gestion des Utilisateurs</h1>
    <?php if ($message): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>
    <div class="admin-content">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Email</th>
                    <th>Username</th>
                    <th>Rôle</th>
                    <th>Statut</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                <tr>
                    <td><?php echo $user['id']; ?></td>
                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                    <td><?php echo htmlspecialchars($user['username']); ?></td>
                    <td><span class="badge badge-<?php echo $user['role'] === 'admin' ? 'primary' : 'secondary'; ?>"><?php echo htmlspecialchars($user['role']); ?></span></td>
                    <td><span class="badge badge-<?php echo $user['status'] === 'actif' ? 'success' : 'danger'; ?>"><?php echo htmlspecialchars($user['status']); ?></span></td>
                    <td><?php echo date('d/m/Y', strtotime($user['created_at'])); ?></td>
                    <td class="actions">
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="action" value="toggle_status">
                            <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                            <button type="submit" class="btn btn-sm btn-warning"><?php echo $user['status'] === 'actif' ? 'Désactiver' : 'Activer'; ?></button>
                        </form>
                        <?php if ($user['role'] !== 'admin'): ?>
                        <form method="POST" style="display: inline;" onsubmit="return confirm('Supprimer?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                            <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
                        </form>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once '../../includes/footer.php'; ?>
