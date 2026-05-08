<?php
require_once '../config/config.php';
require_once '../config/db.php';
require_once '../includes/session.php';

requireRole('guardian');
$user_id = getUserId();
$page_title = 'Guardian Dashboard';

// Get wards (users linked to this guardian)
$stmt = $pdo->prepare("
    SELECT u.*, ec.relationship 
    FROM emergency_contacts ec 
    JOIN users u ON ec.user_id = u.id 
    WHERE ec.contact_phone = (SELECT phone_number FROM users WHERE id = ?)
");
$stmt->execute([$user_id]);
$wards = $stmt->fetchAll();

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container mt-4">
    <h2>Guardian Dashboard</h2>
    <p class="text-muted">Monitor and protect your loved ones</p>
    
    <div class="row mt-4">
        <?php foreach($wards as $ward): ?>
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header bg-danger text-white">
                        <h5><i class="fas fa-user"></i> <?php echo htmlspecialchars($ward['full_name']); ?></h5>
                    </div>
                    <div class="card-body">
                        <p><i class="fas fa-phone"></i> <?php echo $ward['phone_number']; ?></p>
                        <p><i class="fas fa-heart"></i> Relationship: <?php echo $ward['relationship']; ?></p>
                        <div id="location_<?php echo $ward['id']; ?>" style="height: 200px; margin-bottom: 10px;"></div>
                        <button class="btn btn-danger btn-sm" onclick="sendSOSAlert(<?php echo $ward['id']; ?>)">
                            <i class="fas fa-bell"></i> Send SOS Alert
                        </button>
                        <button class="btn btn-info btn-sm" onclick="trackLocation(<?php echo $ward['id']; ?>)">
                            <i class="fas fa-map-marker-alt"></i> Track Live Location
                        </button>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script src="https://maps.googleapis.com/maps/api/js?key=<?php echo GOOGLE_MAPS_API_KEY; ?>"></script>
<script>
function initMap() {
    <?php foreach($wards as $ward): ?>
        getLocation(<?php echo $ward['id']; ?>);
    <?php endforeach; ?>
}

function getLocation(userId) {
    $.ajax({
        url: '../api/get-user-location.php',
        method: 'GET',
        data: { user_id: userId },
        success: function(response) {
            const location = JSON.parse(response);
            if(location.lat && location.lng) {
                const map = new google.maps.Map(document.getElementById(`location_${userId}`), {
                    center: { lat: parseFloat(location.lat), lng: parseFloat(location.lng) },
                    zoom: 15
                });
                new google.maps.Marker({
                    position: { lat: parseFloat(location.lat), lng: parseFloat(location.lng) },
                    map: map,
                    title: 'Current Location'
                });
            }
        }
    });
}

function sendSOSAlert(userId) {
    if(confirm('Send SOS alert to this user?')) {
        $.ajax({
            url: '../api/send-guardian-sos.php',
            method: 'POST',
            data: { user_id: userId },
            success: function(response) {
                showToast('SOS alert sent successfully!', 'success');
            }
        });
    }
}

function trackLocation(userId) {
    window.location.href = `live-tracking.php?user_id=${userId}`;
}

initMap();
setInterval(() => {
    <?php foreach($wards as $ward): ?>
        getLocation(<?php echo $ward['id']; ?>);
    <?php endforeach; ?>
}, 30000);
</script>

<?php include '../includes/footer.php'; ?>