<?php
$page_depth = 2;
require_once '../../config.php';
require_admin();
$messages = fetch_all("SELECT * FROM contact_messages ORDER BY created_at DESC");
$page_title = "Messages";
require_once '../../includes/header.php';
require_once '../../includes/nav.php';
?>
<div class="admin-container">
<h1>Messages de Contact</h1>
<table class="admin-table">
<thead><tr><th>ID</th><th>Nom</th><th>Email</th><th>Sujet</th><th>Message</th><th>Date</th></tr></thead>
<tbody>
<?php foreach ($messages as $msg): ?>
<tr>
<td><?php echo $msg['id']; ?></td>
<td><?php echo htmlspecialchars($msg['name']); ?></td>
<td><?php echo htmlspecialchars($msg['email']); ?></td>
<td><?php echo htmlspecialchars($msg['subject']); ?></td>
<td><?php echo htmlspecialchars(substr($msg['message'], 0, 50)); ?>...</td>
<td><?php echo date('d/m/Y', strtotime($msg['created_at'])); ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
<?php require_once '../../includes/footer.php'; ?>
