<?php
require_once '../config/config.php';
require_once '../config/db.php';
require_once '../includes/session.php';

requireRole('admin');
$page_title = 'Unsafe Zones Management';

// Add unsafe zone
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_zone'])) {
    $name = $_POST['name'];
    $latitude = $_POST['latitude'];
    $longitude = $_POST['longitude'];
    $description = $_POST['description'];
    
    $stmt = $pdo->prepare("INSERT INTO unsafe_zones (name, latitude, longitude, description) VALUES (?, ?, ?, ?)");
    $stmt->execute([$name, $latitude, $longitude, $description]);
    $success = "Unsafe zone added!";
}

// Get unsafe zones
$stmt = $pdo->query("SELECT * FROM unsafe_zones ORDER BY created_at DESC");
$zones = $stmt->fetchAll();

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container mt-4">
    <h2>Unsafe Zones Management</h2>
    
    <div class="row">
        <div class="col-md-5">
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <h5>Report Unsafe Zone</h5>
                </div>
                <div class="card-body">
                    <?php if(isset($success)): ?>
                        <div class="alert alert-success"><?php echo $success; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label>Zone Name/Area</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Latitude</label>
                            <input type="text" name="latitude" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Longitude</label>
                            <input type="text" name="longitude" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Description/Reason</label>
                            <textarea name="description" class="form-control" rows="3" required></textarea>
                        </div>
                        <button type="submit" name="add_zone" class="btn btn-danger w-100">Add Unsafe Zone</button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-7">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5>Unsafe Zones Map</h5>
                </div>
                <div class="card-body">
                    <div id="unsafeMap" style="height: 400px;"></div>
                    <div class="mt-3">
                        <h6>Reported Unsafe Zones:</h6>
                        <ul class="list-group">
                            <?php foreach($zones as $zone): ?>
                                <li class="list-group-item">
                                    <strong><?php echo htmlspecialchars($zone['name']); ?></strong>
                                    <p class="mb-0 small"><?php echo htmlspecialchars($zone['description']); ?></p>
                                    <small class="text-muted">Reported: <?php echo date('d M Y', strtotime($zone['created_at'])); ?></small>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://maps.googleapis.com/maps/api/js?key=<?php echo GOOGLE_MAPS_API_KEY; ?>"></script>
<script>
function initMap() {
    const map = new google.maps.Map(document.getElementById('unsafeMap'), {
        center: { lat: 28.6139, lng: 77.2090 },
        zoom: 12
    });
    
    <?php foreach($zones as $zone): ?>
        new google.maps.Marker({
            position: { lat: <?php echo $zone['latitude']; ?>, lng: <?php echo $zone['longitude']; ?> },
            map: map,
            icon: {
                url: 'http://maps.google.com/mapfiles/ms/icons/red-dot.png'
            },
            title: '<?php echo addslashes($zone['name']); ?>'
        });
    <?php endforeach; ?>
}
initMap();
</script>

<?php include '../includes/footer.php'; ?>