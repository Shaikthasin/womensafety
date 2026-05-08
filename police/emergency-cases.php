<?php
require_once '../config/config.php';
require_once '../config/db.php';
require_once '../includes/session.php';

requireRole('police');
$page_title = 'Emergency Cases';

// Get all SOS alerts
$stmt = $pdo->query("
    SELECT sa.*, u.full_name, u.phone_number, u.address 
    FROM sos_alerts sa 
    JOIN users u ON sa.user_id = u.id 
    ORDER BY sa.created_at DESC
");
$cases = $stmt->fetchAll();

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container mt-4">
    <h2>Emergency Cases</h2>
    
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead class="bg-danger text-white">
                <tr>
                    <th>Case ID</th>
                    <th>User</th>
                    <th>Type</th>
                    <th>Location</th>
                    <th>Time</th>
                    <th>Status</th>
                    <th>Response Time</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($cases as $case): ?>
                    <tr>
                        <td>#<?php echo $case['id']; ?></td>
                        <td><?php echo htmlspecialchars($case['full_name']); ?></td>
                        <td><?php echo $case['alert_type']; ?></td>
                        <td><?php echo substr($case['location_address'] ?? 'Unknown', 0, 50); ?></td>
                        <td><?php echo date('d M H:i', strtotime($case['created_at'])); ?></td>
                        <td>
                            <?php
                            $statusClass = '';
                            if($case['alert_status'] == 'ACTIVE') $statusClass = 'danger';
                            elseif($case['alert_status'] == 'RESOLVED') $statusClass = 'success';
                            else $statusClass = 'secondary';
                            ?>
                            <span class="badge bg-<?php echo $statusClass; ?>"><?php echo $case['alert_status']; ?></span>
                        </td>
                        <td>
                            <?php
                            if($case['response_time']) {
                                echo $case['response_time'] . ' sec';
                            } else {
                                echo 'Pending';
                            }
                            ?>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-info" onclick="viewCase(<?php echo $case['id']; ?>)">
                                <i class="fas fa-eye"></i> View
                            </button>
                            <?php if($case['alert_status'] == 'ACTIVE'): ?>
                                <button class="btn btn-sm btn-success" onclick="resolveCase(<?php echo $case['id']; ?>)">
                                    <i class="fas fa-check"></i> Resolve
                                </button>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function viewCase(caseId) {
    window.location.href = 'case-details.php?id=' + caseId;
}

function resolveCase(caseId) {
    if(confirm('Mark this case as resolved?')) {
        $.ajax({
            url: '../api/resolve-case.php',
            method: 'POST',
            data: { id: caseId },
            success: function() {
                location.reload();
            }
        });
    }
}
</script>

<?php include '../includes/footer.php'; ?>