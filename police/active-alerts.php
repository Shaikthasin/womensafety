<?php
require_once '../config/config.php';
require_once '../config/db.php';
require_once '../includes/session.php';

requireRole('police');
$page_title = 'Active SOS Alerts';

// Get active alerts
$stmt = $pdo->query("
    SELECT sa.*, u.full_name, u.phone_number 
    FROM sos_alerts sa 
    JOIN users u ON sa.user_id = u.id 
    WHERE sa.alert_status = 'ACTIVE' 
    ORDER BY sa.created_at DESC
");
$alerts = $stmt->fetchAll();

// Resolve alert
if(isset($_GET['resolve'])) {
    $alert_id = $_GET['resolve'];
    $stmt = $pdo->prepare("UPDATE sos_alerts SET alert_status = 'RESOLVED', resolved_at = NOW() WHERE id = ?");
    $stmt->execute([$alert_id]);
    header('Location: active-alerts.php');
    exit();
}

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container mt-4">
    <h2>Active SOS Alerts</h2>
    
    <?php if(count($alerts) > 0): ?>
        <?php foreach($alerts as $alert): ?>
            <div class="card mb-4 border-danger">
                <div class="card-header bg-danger text-white">
                    <h5>SOS Alert #<?php echo $alert['id']; ?></h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>User:</strong> <?php echo htmlspecialchars($alert['full_name']); ?></p>
                            <p><strong>Phone:</strong> <?php echo $alert['phone_number']; ?></p>
                            <p><strong>Type:</strong> <?php echo $alert['alert_type']; ?></p>
                            <p><strong>Time:</strong> <?php echo date('d M Y h:i A', strtotime($alert['created_at'])); ?></p>
                        </div>
                        <div class="col-md-6">
                            <div id="map_<?php echo $alert['id']; ?>" style="height: 200px;"></div>
                        </div>
                    </div>
                    <div class="mt-3">
                        <a href="tel:<?php echo $alert['phone_number']; ?>" class="btn btn-primary">
                            <i class="fas fa-phone"></i> Call User
                        </a>
                        <a href="?resolve=<?php echo $alert['id']; ?>" class="btn btn-success" onclick="return confirm('Mark this alert as resolved?')">
                            <i class="fas fa-check"></i> Mark Resolved
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="alert alert-success">No active SOS alerts at this time.</div>
    <?php endif; ?>
</div>

<script src="https://maps.googleapis.com/maps/api/js?key=<?php echo GOOGLE_MAPS_API_KEY; ?>"></script>
<script>
<?php foreach($alerts as $alert): ?>
    function initMap_<?php echo $alert['id']; ?>() {
        const location = { lat: <?php echo $alert['latitude']; ?>, lng: <?php echo $alert['longitude']; ?> };
        const map = new google.maps.Map(document.getElementById('map_<?php echo $alert['id']; ?>'), {
            center: location,
            zoom: 15
        });
        new google.maps.Marker({ position: location, map: map });
    }
    initMap_<?php echo $alert['id']; ?>();
<?php endforeach; ?>
</script>

<?php include '../includes/footer.php'; ?>