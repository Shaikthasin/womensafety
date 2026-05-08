<?php
require_once '../config/config.php';
require_once '../config/db.php';
require_once '../includes/session.php';

requireRole('police');
$page_title = 'Response Status';

// Get statistics
$stmt = $pdo->query("
    SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN alert_status = 'ACTIVE' THEN 1 ELSE 0 END) as active,
        SUM(CASE WHEN alert_status = 'RESOLVED' THEN 1 ELSE 0 END) as resolved,
        AVG(response_time) as avg_response
    FROM sos_alerts
");
$stats = $stmt->fetch();

// Get daily stats for last 7 days
$stmt = $pdo->query("
    SELECT 
        DATE(created_at) as date,
        COUNT(*) as total,
        AVG(response_time) as avg_response
    FROM sos_alerts
    WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
    GROUP BY DATE(created_at)
");
$daily_stats = $stmt->fetchAll();

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container mt-4">
    <h2>Response Status Dashboard</h2>
    
    <div class="row mt-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body text-center">
                    <h3><?php echo $stats['total']; ?></h3>
                    <p>Total Cases</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white">
                <div class="card-body text-center">
                    <h3><?php echo $stats['active']; ?></h3>
                    <p>Active Cases</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <h3><?php echo $stats['resolved']; ?></h3>
                    <p>Resolved Cases</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body text-center">
                    <h3><?php echo round($stats['avg_response'] ?? 0); ?>s</h3>
                    <p>Avg Response Time</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <h5>Response Time Trend</h5>
                </div>
                <div class="card-body">
                    <canvas id="responseChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <h5>Daily Cases</h5>
                </div>
                <div class="card-body">
                    <canvas id="casesChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const dailyStats = <?php echo json_encode($daily_stats); ?>;
const labels = dailyStats.map(s => s.date);
const responseTimes = dailyStats.map(s => s.avg_response || 0);
const caseCounts = dailyStats.map(s => s.total);

new Chart(document.getElementById('responseChart'), {
    type: 'line',
    data: {
        labels: labels,
        datasets: [{
            label: 'Avg Response Time (seconds)',
            data: responseTimes,
            borderColor: '#dc3545',
            backgroundColor: 'rgba(220,53,69,0.1)',
            tension: 0.4,
            fill: true
        }]
    }
});

new Chart(document.getElementById('casesChart'), {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [{
            label: 'Number of Cases',
            data: caseCounts,
            backgroundColor: '#ffc107',
            borderRadius: 5
        }]
    }
});
</script>

<?php include '../includes/footer.php'; ?>