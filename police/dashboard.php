<?php
require_once '../config/config.php';
require_once '../config/db.php';
require_once '../includes/session.php';

requireRole('police');
$page_title = 'Police Dashboard';

// Get statistics
$stmt = $pdo->query("SELECT COUNT(*) as active FROM sos_alerts WHERE alert_status = 'ACTIVE'");
$active_alerts = $stmt->fetch()['active'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM incident_reports WHERE status = 'REPORTED'");
$pending_reports = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as resolved FROM incident_reports WHERE status = 'RESOLVED' AND created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)");
$resolved = $stmt->fetch()['resolved'];

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container mt-4">
    <h2>Police Dashboard</h2>
    <p class="text-muted">Monitor and respond to emergency alerts</p>
    
    <div class="row mt-4">
        <div class="col-md-4 mb-4">
            <div class="card bg-danger text-white text-center">
                <div class="card-body">
                    <i class="fas fa-bell fa-3x"></i>
                    <h2 class="mt-2"><?php echo $active_alerts; ?></h2>
                    <p>Active SOS Alerts</p>
                    <a href="active-alerts.php" class="btn btn-light">View Alerts</a>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card bg-warning text-dark text-center">
                <div class="card-body">
                    <i class="fas fa-file-alt fa-3x"></i>
                    <h2 class="mt-2"><?php echo $pending_reports; ?></h2>
                    <p>Pending Reports</p>
                    <a href="emergency-cases.php" class="btn btn-dark">View Reports</a>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card bg-success text-white text-center">
                <div class="card-body">
                    <i class="fas fa-check-circle fa-3x"></i>
                    <h2 class="mt-2"><?php echo $resolved; ?></h2>
                    <p>Resolved (30 days)</p>
                    <a href="resolved-cases.php" class="btn btn-light">View History</a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card mt-4">
        <div class="card-header bg-danger text-white">
            <h5>Recent SOS Alerts</h5>
        </div>
        <div class="card-body">
            <div id="liveAlerts">Loading alerts...</div>
        </div>
    </div>
</div>

<script>
setInterval(function() {
    $.ajax({
        url: '../api/get-alerts.php',
        success: function(data) {
            $('#liveAlerts').html(data);
        }
    });
}, 5000);
</script>

<?php include '../includes/footer.php'; ?>