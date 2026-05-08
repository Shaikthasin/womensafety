<?php
require_once '../config/config.php';
require_once '../config/db.php';
require_once '../includes/session.php';

requireRole('admin');
$page_title = 'Admin Dashboard';

// Get statistics
$stmt = $pdo->query("SELECT COUNT(*) as total FROM users");
$total_users = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM sos_alerts");
$total_sos = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM incident_reports");
$total_incidents = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM emergency_contacts");
$total_contacts = $stmt->fetch()['total'];

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container mt-4">
    <h2>Admin Dashboard</h2>
    <p class="text-muted">System overview and management</p>
    
    <div class="row mt-4">
        <div class="col-md-3 mb-4">
            <div class="card bg-primary text-white text-center">
                <div class="card-body">
                    <i class="fas fa-users fa-3x"></i>
                    <h2 class="mt-2"><?php echo $total_users; ?></h2>
                    <p>Total Users</p>
                    <a href="manage-users.php" class="btn btn-light btn-sm">Manage</a>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card bg-danger text-white text-center">
                <div class="card-body">
                    <i class="fas fa-bell fa-3x"></i>
                    <h2 class="mt-2"><?php echo $total_sos; ?></h2>
                    <p>SOS Alerts</p>
                    <a href="incidents.php" class="btn btn-light btn-sm">View</a>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card bg-warning text-dark text-center">
                <div class="card-body">
                    <i class="fas fa-file-alt fa-3x"></i>
                    <h2 class="mt-2"><?php echo $total_incidents; ?></h2>
                    <p>Incidents</p>
                    <a href="incidents.php" class="btn btn-dark btn-sm">View</a>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card bg-info text-white text-center">
                <div class="card-body">
                    <i class="fas fa-phone-alt fa-3x"></i>
                    <h2 class="mt-2"><?php echo $total_contacts; ?></h2>
                    <p>Emergency Contacts</p>
                    <a href="#" class="btn btn-light btn-sm">View</a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <h5>Recent Users</h5>
                </div>
                <div class="card-body">
                    <?php
                    $stmt = $pdo->query("SELECT * FROM users ORDER BY created_at DESC LIMIT 5");
                    $recent_users = $stmt->fetchAll();
                    ?>
                    <ul class="list-group">
                        <?php foreach($recent_users as $user): ?>
                            <li class="list-group-item">
                                <?php echo htmlspecialchars($user['full_name']); ?> - 
                                <small><?php echo $user['email']; ?></small>
                                <span class="badge bg-secondary float-end"><?php echo $user['user_role']; ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <h5>Recent SOS Alerts</h5>
                </div>
                <div class="card-body">
                    <?php
                    $stmt = $pdo->query("SELECT sa.*, u.full_name FROM sos_alerts sa JOIN users u ON sa.user_id = u.id ORDER BY sa.created_at DESC LIMIT 5");
                    $recent_alerts = $stmt->fetchAll();
                    ?>
                    <ul class="list-group">
                        <?php foreach($recent_alerts as $alert): ?>
                            <li class="list-group-item">
                                <?php echo htmlspecialchars($alert['full_name']); ?> - 
                                <small><?php echo date('d M H:i', strtotime($alert['created_at'])); ?></small>
                                <span class="badge bg-warning float-end"><?php echo $alert['alert_status']; ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>