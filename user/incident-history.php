<?php
require_once '../config/config.php';
require_once '../config/db.php';
require_once '../includes/session.php';

requireLogin();
$user_id = getUserId();
$page_title = 'Incident History';

// Get incident reports
$stmt = $pdo->prepare("SELECT * FROM incident_reports WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$incidents = $stmt->fetchAll();

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container mt-4">
    <h2>My Incident Reports</h2>
    <p class="text-muted">Track and manage your reported incidents</p>
    
    <?php if(count($incidents) > 0): ?>
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="bg-danger text-white">
                    <tr>
                        <th>ID</th>
                        <th>Type</th>
                        <th>Date</th>
                        <th>Location</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($incidents as $incident): ?>
                        <tr>
                            <td>#<?php echo $incident['id']; ?></td>
                            <td><?php echo $incident['incident_type']; ?></td>
                            <td><?php echo date('d M Y', strtotime($incident['incident_date'])); ?></td>
                            <td><?php echo substr($incident['location_address'], 0, 50); ?></td>
                            <td>
                                <?php
                                $badge_class = 'secondary';
                                if($incident['status'] == 'REPORTED') $badge_class = 'warning';
                                if($incident['status'] == 'INVESTIGATING') $badge_class = 'info';
                                if($incident['status'] == 'RESOLVED') $badge_class = 'success';
                                if($incident['status'] == 'REJECTED') $badge_class = 'danger';
                                ?>
                                <span class="badge bg-<?php echo $badge_class; ?>"><?php echo $incident['status']; ?></span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modal_<?php echo $incident['id']; ?>">
                                    View Details
                                </button>
                                
                                <!-- Modal -->
                                <div class="modal fade" id="modal_<?php echo $incident['id']; ?>" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header bg-danger text-white">
                                                <h5 class="modal-title">Incident Details #<?php echo $incident['id']; ?></h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p><strong>Type:</strong> <?php echo $incident['incident_type']; ?></p>
                                                <p><strong>Date:</strong> <?php echo $incident['incident_date']; ?> <?php echo $incident['incident_time']; ?></p>
                                                <p><strong>Location:</strong> <?php echo $incident['location_address']; ?></p>
                                                <p><strong>Description:</strong></p>
                                                <p><?php echo nl2br($incident['description']); ?></p>
                                                <p><strong>Reported on:</strong> <?php echo date('d M Y h:i A', strtotime($incident['created_at'])); ?></p>
                                                <p><strong>Status:</strong> <span class="badge bg-<?php echo $badge_class; ?>"><?php echo $incident['status']; ?></span></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-info">
            No incident reports found. <a href="report-incident.php">Report an incident now</a>
        </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>