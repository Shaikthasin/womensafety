<?php
require_once '../config/config.php';
require_once '../config/db.php';
require_once '../includes/session.php';

requireRole('police');
$page_title = 'Live Location Tracking';

// Get active SOS alerts with locations
$stmt = $pdo->query("
    SELECT sa.*, u.full_name, u.phone_number 
    FROM sos_alerts sa 
    JOIN users u ON sa.user_id = u.id 
    WHERE sa.alert_status = 'ACTIVE' 
    ORDER BY sa.created_at DESC
");
$active_alerts = $stmt->fetchAll();

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <h5><i class="fas fa-map-marker-alt"></i> Active SOS Locations</h5>
                </div>
                <div class="card-body" style="max-height: 500px; overflow-y: auto;">
                    <?php if(count($active_alerts) > 0): ?>
                        <?php foreach($active_alerts as $alert): ?>
                            <div class="alert-location-item border-bottom mb-3 pb-3" data-lat="<?php echo $alert['latitude']; ?>" data-lng="<?php echo $alert['longitude']; ?>" onclick="focusOnLocation(<?php echo $alert['latitude']; ?>, <?php echo $alert['longitude']; ?>)">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <strong><i class="fas fa-user"></i> <?php echo htmlspecialchars($alert['full_name']); ?></strong>
                                        <span class="badge bg-danger ms-2">SOS</span>
                                    </div>
                                    <small><?php echo date('H:i:s', strtotime($alert['created_at'])); ?></small>
                                </div>
                                <div class="mt-2">
                                    <small><i class="fas fa-phone"></i> <?php echo $alert['phone_number']; ?></small><br>
                                    <small><i class="fas fa-clock"></i> <?php echo timeAgo($alert['created_at']); ?></small>
                                </div>
                                <div class="mt-2">
                                    <button class="btn btn-sm btn-primary" onclick="callUser('<?php echo $alert['phone_number']; ?>')">
                                        <i class="fas fa-phone"></i> Call
                                    </button>
                                    <button class="btn btn-sm btn-success" onclick="dispatchPatrol(<?php echo $alert['id']; ?>, <?php echo $alert['latitude']; ?>, <?php echo $alert['longitude']; ?>)">
                                        <i class="fas fa-car"></i> Dispatch
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted text-center">No active SOS alerts</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <h5><i class="fas fa-map"></i> Live Tracking Map</h5>
                </div>
                <div class="card-body">
                    <div id="trackingMap" style="height: 500px; width: 100%;"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://maps.googleapis.com/maps/api/js?key=<?php echo GOOGLE_MAPS_API_KEY; ?>"></script>
<script>
let map;
let markers = [];
let infoWindow;

function initMap() {
    map = new google.maps.Map(document.getElementById('trackingMap'), {
        center: { lat: 28.6139, lng: 77.2090 },
        zoom: 12
    });
    
    infoWindow = new google.maps.InfoWindow();
    
    // Add markers for all active alerts
    <?php foreach($active_alerts as $alert): ?>
        addMarker(<?php echo $alert['latitude']; ?>, <?php echo $alert['longitude']; ?>, '<?php echo addslashes($alert['full_name']); ?>', <?php echo $alert['id']; ?>);
    <?php endforeach; ?>
    
    // Start real-time updates
    setInterval(updateLocations, 10000);
}

function addMarker(lat, lng, title, alertId) {
    const marker = new google.maps.Marker({
        position: { lat: parseFloat(lat), lng: parseFloat(lng) },
        map: map,
        title: title,
        icon: {
            url: 'http://maps.google.com/mapfiles/ms/icons/red-dot.png',
            scaledSize: new google.maps.Size(40, 40)
        }
    });
    
    marker.addListener('click', function() {
        const content = `
            <div style="padding: 10px;">
                <h6>${title}</h6>
                <p>Status: SOS Active</p>
                <button onclick="callUser('')" class="btn btn-sm btn-primary">Call</button>
                <button onclick="dispatchPatrol(${alertId}, ${lat}, ${lng})" class="btn btn-sm btn-success">Dispatch Patrol</button>
            </div>
        `;
        infoWindow.setContent(content);
        infoWindow.open(map, marker);
    });
    
    markers.push(marker);
}

function focusOnLocation(lat, lng) {
    map.setCenter({ lat: parseFloat(lat), lng: parseFloat(lng) });
    map.setZoom(16);
}

function callUser(phone) {
    window.location.href = 'tel:' + phone;
}

function dispatchPatrol(alertId, lat, lng) {
    if(confirm('Dispatch patrol unit to this location?')) {
        $.ajax({
            url: '../api/dispatch-patrol.php',
            method: 'POST',
            data: {
                alert_id: alertId,
                lat: lat,
                lng: lng
            },
            success: function(response) {
                showToast('Patrol unit dispatched successfully!', 'success');
            }
        });
    }
}

function updateLocations() {
    $.ajax({
        url: '../api/get-active-locations.php',
        method: 'GET',
        success: function(response) {
            const locations = JSON.parse(response);
            // Clear existing markers
            markers.forEach(marker => marker.setMap(null));
            markers = [];
            // Add updated markers
            locations.forEach(loc => {
                addMarker(loc.latitude, loc.longitude, loc.full_name, loc.id);
            });
        }
    });
}

function timeAgo(dateString) {
    const seconds = Math.floor((new Date() - new Date(dateString)) / 1000);
    const intervals = {
        year: 31536000, month: 2592000, week: 604800,
        day: 86400, hour: 3600, minute: 60
    };
    
    for(let [unit, secondsInUnit] of Object.entries(intervals)) {
        const interval = Math.floor(seconds / secondsInUnit);
        if(interval >= 1) {
            return interval + ' ' + unit + (interval === 1 ? '' : 's') + ' ago';
        }
    }
    return 'just now';
}

initMap();
</script>

<?php include '../includes/footer.php'; ?>