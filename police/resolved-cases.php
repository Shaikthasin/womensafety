<?php
require_once '../config/config.php';
require_once '../config/db.php';
require_once '../includes/session.php';

requireRole('police');
$page_title = 'Resolved Cases';

$stmt = $pdo->query("
    SELECT sa.*, u.full_name, u.phone_number 
    FROM sos_alerts sa 
    JOIN users u ON sa.user_id = u.id 
    WHERE sa.alert_status = 'RESOLVED' 
    ORDER BY sa.resolved_at DESC
");
$cases = $stmt->fetchAll();

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container mt-4">
    <h2>Resolved Cases</h2>
    <p class="text-muted">History of resolved emergency cases</p>
    
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead class="bg-success text-white">
                <tr>
                    <th>Case ID</th>
                    <th>User</th>
                    <th>Type</th>
                    <th>Location</th>
                    <th>Reported</th>
                    <th>Resolved</th>
                    <th>Response Time</th>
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
                        <td><?php echo date('d M H:i', strtotime($case['resolved_at'])); ?></td>
                        <td>
                            <?php
                            $response = round((strtotime($case['resolved_at']) - strtotime($case['created_at'])) / 60);
                            echo $response . ' minutes';
                            ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>