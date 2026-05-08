<?php
require_once '../config/config.php';
require_once '../config/db.php';
require_once '../includes/session.php';

requireRole('admin');
$page_title = 'All Incidents';

// Get all incident reports
$stmt = $pdo->query("
    SELECT ir.*, u.full_name, u.phone_number 
    FROM incident_reports ir 
    JOIN users u ON ir.user_id = u.id 
    ORDER BY ir.created_at DESC
");
$incidents = $stmt->fetchAll();

// Update status
if(isset($_POST['update_status'])) {
    $incident_id = $_POST['incident_id'];
    $status = $_POST['status'];
    $stmt = $pdo->prepare("UPDATE incident_reports SET status = ? WHERE id = ?");
    $stmt->execute([$status, $incident_id]);
    header('Location: incidents.php');
    exit();
}

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container mt-4">
    <h2>All Incident Reports</h2>
    
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead class="bg-danger text-white">
                <tr>
                    <th>ID</th>
                    <th>User</th>
                    <th>Type</th>
                    <th>Description</th>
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
                        <td><?php echo htmlspecialchars($incident['full_name']); ?></td>
                        <td><?php echo $incident['incident_type']; ?></td>
                        <td><?php echo substr($incident['description'], 0, 50); ?>...</td>
                        <td><?php echo date('d M Y', strtotime($incident['incident_date'])); ?></td>
                        <td><?php echo substr($incident['location_address'], 0, 40); ?></td>
                        <td>
                            <form method="POST" class="d-inline">
                                <input type="hidden" name="incident_id" value="<?php echo $incident['id']; ?>">
                                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                    <option value="REPORTED" <?php echo $incident['status'] == 'REPORTED' ? 'selected' : ''; ?>>Reported</option>
                                    <option value="INVESTIGATING" <?php echo $incident['status'] == 'INVESTIGATING' ? 'selected' : ''; ?>>Investigating</option>
                                    <option value="RESOLVED" <?php echo $incident['status'] == 'RESOLVED' ? 'selected' : ''; ?>>Resolved</option>
                                    <option value="REJECTED" <?php echo $incident['status'] == 'REJECTED' ? 'selected' : ''; ?>>Rejected</option>
                                </select>
                                <input type="hidden" name="update_status" value="1">
                            </form>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-info" onclick="viewIncident(<?php echo $incident['id']; ?>)">
                                <i class="fas fa-eye"></i> View
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>