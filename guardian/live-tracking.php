<?php
require_once '../config/config.php';
require_once '../config/db.php';
require_once '../includes/session.php';

requireRole('guardian');
$user_id = getUserId();
$tracking_user_id = $_GET['user_id'] ?? null;
$page_title = 'Live Tracking';

// Get user info
if($tracking_user_id) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$tracking_user_id]);
    $tracking_user = $stmt->fetch();
}

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container mt-4">
    <div class="card">
        <div class="card-header bg-danger text-white">
            <h5>Live Tracking: <?php echo htmlspecialchars($tracking_user['full_name'] ?? 'User'); ?></h5>
        </div>
        <div class="card-body">
            <div id="trackingMap" style="height: 500px; width: 100%;"></div>
            <div class="mt-3">
                <div class="alert alert-info">
                    <strong>Last Updated:</strong> <span id="lastUpdate">Just now</span>
                    <button class="btn btn-sm btn-primary float-end" onclick="refreshLocation()">
                        <i class="fas fa-sync-alt"></i> Refresh
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://maps.googleapis.com/maps/api/js?key=<?php echo GOOGLE_MAPS_API_KEY; ?>"></script>
<script>
let map, marker;
let updateInterval;

function initMap() {
    map = new google.maps.Map(document.getElementById('trackingMap'), {
        center: { lat: 28.6139, lng: 77.2090 },
        zoom: 14
    });
    
    marker = new google.maps.Marker({
        map: map,
        icon: 'http://maps.google.com/mapfiles/ms/icons/blue-dot.png'
    });
    
    refreshLocation();
    updateInterval = setInterval(refreshLocation, 10000);
}

function refreshLocation() {
    $.ajax({
        url: '../api/get-user-location.php',
        method: 'GET',
        data: { user_id: <?php echo $tracking_user_id; ?> },
        success: function(response) {
            const location = JSON.parse(response);
            if(location.lat && location.lng) {
                const pos = { lat: parseFloat(location.lat), lng: parseFloat(location.lng) };
                map.setCenter(pos);
                marker.setPosition(pos);
                document.getElementById('lastUpdate').innerHTML = new Date().toLocaleTimeString();
            }
        }
    });
}

initMap();
</script>

<?php include '../includes/footer.php'; ?>