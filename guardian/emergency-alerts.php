<?php
require_once '../config/config.php';
require_once '../config/db.php';
require_once '../includes/session.php';

requireRole('guardian');
$user_id = getUserId();
$page_title = 'Emergency Alerts';

// Get alerts for wards
$stmt = $pdo->prepare("
    SELECT sa.*, u.full_name, u.phone_number 
    FROM sos_alerts sa 
    JOIN users u ON sa.user_id = u.id 
    WHERE u.id IN (
        SELECT user_id FROM emergency_contacts WHERE contact_phone = (SELECT phone_number FROM users WHERE id = ?)
    )
    ORDER BY sa.created_at DESC
");
$stmt->execute([$user_id]);
$alerts = $stmt->fetchAll();

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container mt-4">
    <h2>Emergency Alerts History</h2>
    
    <?php if(count($alerts) > 0): ?>
        <?php foreach($alerts as $alert): ?>
            <div class="card mb-3 <?php echo $alert['alert_status'] == 'ACTIVE' ? 'border-danger' : ''; ?>">
                <div class="card-header <?php echo $alert['alert_status'] == 'ACTIVE' ? 'bg-danger text-white' : 'bg-secondary text-white'; ?>">
                    <div class="d-flex justify-content-between">
                        <span><i class="fas fa-bell"></i> Alert from <?php echo htmlspecialchars($alert['full_name']); ?></span>
                        <span><?php echo date('d M Y H:i:s', strtotime($alert['created_at'])); ?></span>
                    </div>
                </div>
                <div class="card-body">
                    <p><strong>Type:</strong> <?php echo $alert['alert_type']; ?></p>
                    <p><strong>Status:</strong> 
                        <span class="badge bg-<?php echo $alert['alert_status'] == 'ACTIVE' ? 'danger' : 'success'; ?>">
                            <?php echo $alert['alert_status']; ?>
                        </span>
                    </p>
                    <?php if($alert['latitude'] && $alert['longitude']): ?>
                        <div id="map_<?php echo $alert['id']; ?>" style="height: 200px; margin-bottom: 10px;"></div>
                        <a href="https://maps.google.com/?q=<?php echo $alert['latitude']; ?>,<?php echo $alert['longitude']; ?>" target="_blank" class="btn btn-primary btn-sm">
                            <i class="fas fa-map-marker-alt"></i> View on Google Maps
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="alert alert-info">No emergency alerts found.</div>
    <?php endif; ?>
</div>

<script src="https://maps.googleapis.com/maps/api/js?key=<?php echo GOOGLE_MAPS_API_KEY; ?>"></script>
<script>
<?php foreach($alerts as $alert): ?>
    <?php if($alert['latitude'] && $alert['longitude']): ?>
        function initMap_<?php echo $alert['id']; ?>() {
            const location = { lat: <?php echo $alert['latitude']; ?>, lng: <?php echo $alert['longitude']; ?> };
            const map = new google.maps.Map(document.getElementById('map_<?php echo $alert['id']; ?>'), {
                center: location,
                zoom: 14
            });
            new google.maps.Marker({
                position: location,
                map: map,
                icon: 'http://maps.google.com/mapfiles/ms/icons/red-dot.png'
            });
        }
        initMap_<?php echo $alert['id']; ?>();
    <?php endif; ?>
<?php endforeach; ?>
</script>

<?php include '../includes/footer.php'; ?>