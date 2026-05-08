<?php
require_once '../config/config.php';
require_once '../config/db.php';
require_once '../includes/session.php';

requireLogin();
$user_id = getUserId();
$page_title = 'Dashboard';

// Get statistics
$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM emergency_contacts WHERE user_id = ?");
$stmt->execute([$user_id]);
$contacts_count = $stmt->fetch()['total'];

$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM sos_alerts WHERE user_id = ?");
$stmt->execute([$user_id]);
$sos_count = $stmt->fetch()['total'];

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container mt-4">
    <h2>Welcome, <?php echo htmlspecialchars(getUserName()); ?>!</h2>
    <p class="text-muted">Your safety dashboard</p>
    
    <div class="row mt-4">
        <div class="col-md-3 mb-4">
            <div class="card bg-danger text-white text-center">
                <div class="card-body">
                    <i class="fas fa-bell fa-3x"></i>
                    <h3 class="mt-2">SOS</h3>
                    <a href="emergency-sos.php" class="btn btn-light mt-2">Trigger Emergency</a>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card bg-info text-white text-center">
                <div class="card-body">
                    <i class="fas fa-phone fa-3x"></i>
                    <h3><?php echo $contacts_count; ?></h3>
                    <p>Emergency Contacts</p>
                    <a href="emergency-contacts.php" class="btn btn-light btn-sm">Manage</a>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card bg-warning text-dark text-center">
                <div class="card-body">
                    <i class="fas fa-map-marker-alt fa-3x"></i>
                    <h3>Live</h3>
                    <p>Location Tracking</p>
                    <a href="live-location.php" class="btn btn-dark btn-sm">Share Location</a>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card bg-success text-white text-center">
                <div class="card-body">
                    <i class="fas fa-history fa-3x"></i>
                    <h3><?php echo $sos_count; ?></h3>
                    <p>SOS History</p>
                    <a href="incident-history.php" class="btn btn-light btn-sm">View</a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <h5>Recent SOS Alerts</h5>
                </div>
                <div class="card-body">
                    <div id="recentAlerts">Loading...</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5>Safety Tips</h5>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled">
                        <li><i class="fas fa-check-circle text-success"></i> Share your location</li>
                        <li><i class="fas fa-check-circle text-success"></i> Keep emergency numbers handy</li>
                        <li><i class="fas fa-check-circle text-success"></i> Use well-lit routes</li>
                        <li><i class="fas fa-check-circle text-success"></i> Learn self-defense</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    setInterval(function() {
        $.ajax({
            url: '../api/get-alerts.php',
            success: function(data) {
                $('#recentAlerts').html(data);
            }
        });
    }, 10000);
});
</script>

<?php include '../includes/footer.php'; ?>