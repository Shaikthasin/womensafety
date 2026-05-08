<?php
require_once '../config/config.php';
require_once '../config/db.php';
require_once '../includes/session.php';

requireRole('admin');
$page_title = 'Reports & Analytics';

// Get statistics
$stmt = $pdo->query("SELECT user_role, COUNT(*) as count FROM users GROUP BY user_role");
$user_stats = $stmt->fetchAll();

$stmt = $pdo->query("SELECT DATE(created_at) as date, COUNT(*) as count FROM sos_alerts WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY) GROUP BY DATE(created_at)");
$sos_trend = $stmt->fetchAll();

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container mt-4">
    <h2>Reports & Analytics</h2>
    
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <h5>User Distribution</h5>
                </div>
                <div class="card-body">
                    <canvas id="userChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <h5>SOS Alerts Trend (30 Days)</h5>
                </div>
                <div class="card-body">
                    <canvas id="sosTrendChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <h5>Export Reports</h5>
                </div>
                <div class="card-body">
                    <form id="exportForm" class="row">
                        <div class="col-md-4">
                            <label>Report Type</label>
                            <select class="form-control" id="reportType">
                                <option value="users">User Report</option>
                                <option value="sos">SOS Alerts Report</option>
                                <option value="incidents">Incident Report</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label>Date From</label>
                            <input type="date" id="dateFrom" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label>Date To</label>
                            <input type="date" id="dateTo" class="form-control">
                        </div>
                        <div class="col-md-12 mt-3">
                            <button type="button" class="btn btn-danger" onclick="exportReport()">
                                <i class="fas fa-download"></i> Export Report
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// User Distribution Chart
const userCtx = document.getElementById('userChart').getContext('2d');
new Chart(userCtx, {
    type: 'pie',
    data: {
        labels: <?php echo json_encode(array_column($user_stats, 'user_role')); ?>,
        datasets: [{
            data: <?php echo json_encode(array_column($user_stats, 'count')); ?>,
            backgroundColor: ['#dc3545', '#ffc107', '#28a745', '#17a2b8']
        }]
    }
});

// SOS Trend Chart
const trendCtx = document.getElementById('sosTrendChart').getContext('2d');
new Chart(trendCtx, {
    type: 'line',
    data: {
        labels: <?php echo json_encode(array_column($sos_trend, 'date')); ?>,
        datasets: [{
            label: 'SOS Alerts',
            data: <?php echo json_encode(array_column($sos_trend, 'count')); ?>,
            borderColor: '#dc3545',
            backgroundColor: 'rgba(220,53,69,0.1)',
            fill: true
        }]
    }
});

function exportReport() {
    const type = document.getElementById('reportType').value;
    const from = document.getElementById('dateFrom').value;
    const to = document.getElementById('dateTo').value;
    window.location.href = `../api/export-report.php?type=${type}&from=${from}&to=${to}`;
}
</script>

<?php include '../includes/footer.php'; ?>