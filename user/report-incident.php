<?php
require_once '../config/config.php';
require_once '../config/db.php';
require_once '../includes/session.php';

requireLogin();
$user_id = getUserId();
$page_title = 'Report Incident';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $incident_type = $_POST['incident_type'];
    $description = $_POST['description'];
    $incident_date = $_POST['incident_date'];
    $incident_time = $_POST['incident_time'];
    $location_address = $_POST['location_address'];
    $is_anonymous = isset($_POST['is_anonymous']) ? 1 : 0;
    $latitude = $_POST['latitude'] ?? null;
    $longitude = $_POST['longitude'] ?? null;
    
    try {
        $stmt = $pdo->prepare("INSERT INTO incident_reports (user_id, incident_type, description, incident_date, incident_time, location_address, is_anonymous, latitude, longitude) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$user_id, $incident_type, $description, $incident_date, $incident_time, $location_address, $is_anonymous, $latitude, $longitude]);
        $success = "Incident reported successfully! Authorities have been notified.";
    } catch(PDOException $e) {
        $error = "Failed to report incident. Please try again.";
    }
}

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-danger text-white">
                    <h4><i class="fas fa-file-alt"></i> Report an Incident</h4>
                </div>
                <div class="card-body">
                    <?php if($success): ?>
                        <div class="alert alert-success"><?php echo $success; ?></div>
                    <?php endif; ?>
                    <?php if($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" id="incidentForm">
                        <div class="mb-3">
                            <label>Incident Type *</label>
                            <select name="incident_type" class="form-control" required>
                                <option value="">Select Type</option>
                                <option value="HARASSMENT">Harassment</option>
                                <option value="ASSAULT">Assault</option>
                                <option value="THEFT">Theft</option>
                                <option value="STALKING">Stalking</option>
                                <option value="CYBER_CRIME">Cyber Crime</option>
                                <option value="OTHER">Other</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label>Description *</label>
                            <textarea name="description" class="form-control" rows="4" required placeholder="Describe what happened..."></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label>Incident Date *</label>
                                    <input type="date" name="incident_date" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label>Incident Time</label>
                                    <input type="time" name="incident_time" class="form-control">
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label>Location Address *</label>
                            <input type="text" name="location_address" class="form-control" required placeholder="Where did this happen?">
                        </div>
                        
                        <div class="mb-3">
                            <input type="hidden" name="latitude" id="latitude">
                            <input type="hidden" name="longitude" id="longitude">
                            <button type="button" class="btn btn-info" onclick="getCurrentLocation()">
                                <i class="fas fa-map-marker-alt"></i> Get Current Location
                            </button>
                        </div>
                        
                        <div class="mb-3 form-check">
                            <input type="checkbox" name="is_anonymous" class="form-check-input" id="anonymous">
                            <label class="form-check-label" for="anonymous">
                                Report Anonymously (Your identity will be hidden)
                            </label>
                        </div>
                        
                        <button type="submit" class="btn btn-danger">Submit Report</button>
                        <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function getCurrentLocation() {
    if(navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function(position) {
            document.getElementById('latitude').value = position.coords.latitude;
            document.getElementById('longitude').value = position.coords.longitude;
            alert('Location captured successfully!');
        }, function() {
            alert('Unable to get location. Please enter address manually.');
        });
    } else {
        alert('Geolocation is not supported by this browser.');
    }
}
</script>

<?php include '../includes/footer.php'; ?>