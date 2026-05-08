<?php
require_once '../config/config.php';
require_once '../config/db.php';
require_once '../includes/session.php';

requireRole('admin');
$page_title = 'Analytics';

// Get comprehensive analytics
$stmt = $pdo->query("SELECT COUNT(*) as total, SUM(CASE WHEN created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY) THEN 1 ELSE 0 END) as weekly FROM users");
$user_analytics = $stmt->fetch();

$stmt = $pdo->query("SELECT 
    COUNT(*) as total,
    AVG(response_time) as avg_response,
    SUM(CASE WHEN alert_status = 'RESOLVED' THEN 1 ELSE 0 END) as resolved
    FROM sos_alerts");
$sos_analytics = $stmt->fetch();

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container mt-4">
    <h2>Advanced Analytics</h2>
    
    <div class="row">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h3><?php echo $user_analytics['total']; ?></h3>
                    <p>Total Users</p>
                    <small>+<?php echo $user_analytics['weekly']; ?> this week</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-dark">
                <div class="card-body">
                    <h3><?php echo round($sos_analytics['avg_response'] ?? 0); ?>s</h3>
                    <p>Avg Response Time</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h3><?php echo round(($sos_analytics['resolved'] / $sos_analytics['total']) * 100); ?>%</h3>
                    <p>Resolution Rate</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h3><?php echo $sos_analytics['total']; ?></h3>
                    <p>Total SOS Alerts</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <h5>System Performance</h5>
                </div>
                <div class="card-body">
                    <canvas id="performanceChart" height="100"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('performanceChart'), {
    type: 'line',
    data: {
        labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
        datasets: [
            {
                label: 'Response Time (s)',
                data: [45, 38, 32, 28],
                borderColor: '#dc3545',
                yAxisID: 'y'
            },
            {
                label: 'Resolution Rate (%)',
                data: [65, 72, 78, 85],
                borderColor: '#28a745',
                yAxisID: 'y1'
            }
        ]
    },
    options: {
        responsive: true,
        interaction: { mode: 'index', intersect: false },
        stacked: false,
        plugins: {
            title: { display: true, text: 'System Performance Metrics' }
        }
    }
});
</script>

<?php include '../includes/footer.php'; ?>