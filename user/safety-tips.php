<?php
require_once '../config/config.php';
require_once '../config/db.php';
require_once '../includes/session.php';

requireLogin();
$page_title = 'Safety Tips';

// Get safety tips
$stmt = $pdo->query("SELECT * FROM safety_tips ORDER BY is_featured DESC, created_at DESC");
$tips = $stmt->fetchAll();

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container mt-4">
    <h2>Safety Tips & Guidelines</h2>
    <p class="text-muted">Learn how to stay safe in different situations</p>
    
    <div class="row mt-4">
        <?php foreach($tips as $tip): ?>
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-header bg-danger text-white">
                        <h5><?php echo htmlspecialchars($tip['title']); ?></h5>
                    </div>
                    <div class="card-body">
                        <p><?php echo nl2br(htmlspecialchars($tip['content'])); ?></p>
                        <span class="badge bg-info"><?php echo $tip['category']; ?></span>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>