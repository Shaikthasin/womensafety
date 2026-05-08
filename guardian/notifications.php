<?php
require_once '../config/config.php';
require_once '../config/db.php';
require_once '../includes/session.php';

requireRole('guardian');
$user_id = getUserId();
$page_title = 'Notifications';

$stmt = $pdo->prepare("SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$notifications = $stmt->fetchAll();

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container mt-4">
    <h2>Notifications</h2>
    
    <div class="list-group">
        <?php foreach($notifications as $notif): ?>
            <div class="list-group-item <?php echo $notif['is_read'] ? '' : 'list-group-item-warning'; ?>">
                <div class="d-flex justify-content-between">
                    <h6 class="mb-1"><?php echo htmlspecialchars($notif['title']); ?></h6>
                    <small><?php echo timeAgo($notif['created_at']); ?></small>
                </div>
                <p class="mb-1"><?php echo htmlspecialchars($notif['message']); ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>