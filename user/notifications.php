<?php
require_once '../config/config.php';
require_once '../config/db.php';
require_once '../includes/session.php';

requireLogin();
$user_id = getUserId();
$page_title = 'Notifications';

// Mark all as read
if(isset($_GET['mark_read'])) {
    $stmt = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE user_id = ?");
    $stmt->execute([$user_id]);
    header('Location: notifications.php');
    exit();
}

// Get notifications
$stmt = $pdo->prepare("SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$notifications = $stmt->fetchAll();

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Notifications</h2>
        <a href="?mark_read=1" class="btn btn-primary">Mark All as Read</a>
    </div>
    
    <?php if(count($notifications) > 0): ?>
        <div class="list-group">
            <?php foreach($notifications as $notif): ?>
                <div class="list-group-item <?php echo $notif['is_read'] ? '' : 'bg-light border-start-danger'; ?>">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1">
                                <?php if(!$notif['is_read']): ?>
                                    <span class="badge bg-danger me-2">New</span>
                                <?php endif; ?>
                                <?php echo htmlspecialchars($notif['title']); ?>
                            </h6>
                            <p class="mb-1"><?php echo htmlspecialchars($notif['message']); ?></p>
                            <small class="text-muted">
                                <i class="fas fa-clock"></i> <?php echo date('d M Y h:i A', strtotime($notif['created_at'])); ?>
                            </small>
                        </div>
                        <?php if(!$notif['is_read']): ?>
                            <a href="mark-read.php?id=<?php echo $notif['id']; ?>" class="btn btn-sm btn-outline-primary">Mark Read</a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-info">
            <i class="fas fa-bell-slash"></i> No notifications yet
        </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>