<?php
require_once '../config/config.php';
require_once '../config/db.php';
require_once '../includes/session.php';

requireLogin();
$user_id = getUserId();
$page_title = 'Unsafe Zones Alert';

// Get all unsafe zones
$stmt = $pdo->query("
    SELECT * FROM unsafe_zones 
    ORDER BY created_at DESC
");
$unsafe_zones = $stmt->fetchAll();

// Get nearby unsafe zones based on user's last known location
$user_location = null;
$nearby_zones = [];

// Get user's last known location
$stmt = $pdo->prepare("
    SELECT latitude, longitude 
    FROM location_history lh 
    JOIN location_sessions ls ON lh.session_id = ls.id 
    WHERE ls.user_id = ? 
    ORDER BY lh.recorded_at DESC 
    LIMIT 1
");
$stmt->execute([$user_id]);
$user_location = $stmt->fetch();

// Calculate nearby zones if user location exists
if($user_location && $user_location['latitude'] && $user_location['longitude']) {
    foreach($unsafe_zones as $zone) {
        $distance = calculateDistance(
            $user_location['latitude'], 
            $user_location['longitude'], 
            $zone['latitude'], 
            $zone['longitude']
        );
        if($distance <= 5) { // Within 5 km
            $zone['distance'] = round($distance, 2);
            $nearby_zones[] = $zone;
        }
    }
    // Sort by distance
    usort($nearby_zones, function($a, $b) {
        return $a['distance'] <=> $b['distance'];
    });
}

// Function to calculate distance between two coordinates
function calculateDistance($lat1, $lon1, $lat2, $lon2) {
    $theta = $lon1 - $lon2;
    $dist = sin(deg2rad($lat1)) * sin(deg2rad($lat2)) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($theta));
    $dist = acos($dist);
    $dist = rad2deg($dist);
    $miles = $dist * 60 * 1.1515;
    $km = $miles * 1.609344;
    return $km;
}

include '../includes/header.php';
include '../includes/navbar.php';
?>

<style>
.unsafe-zone-card {
    border-left: 4px solid #dc3545;
    transition: transform 0.3s, box-shadow 0.3s;
    margin-bottom: 20px;
}

.unsafe-zone-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

.zone-danger {
    background: linear-gradient(135deg, #fff5f5 0%, #ffffff 100%);
}

.zone-distance {
    font-size: 0.9rem;
    color: #dc3545;
    font-weight: bold;
}

.distance-warning {
    background: #ff4757;
    color: white;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 0.8rem;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { opacity: 1; }
    50% { opacity: 0.7; }
    100% { opacity: 1; }
}

.alert-icon {
    font-size: 2rem;
    color: #dc3545;
}

.safety-tip-card {
    background: #28a745;
    color: white;
    border-radius: 10px;
    padding: 15px;
    margin-top: 20px;
}

.map-container {
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.zone-badge {
    display: inline-block;
    padding: 3px 8px;
    border-radius: 12px;
    font-size: 0.7rem;
    font-weight: bold;
}

.report-btn {
    position: fixed;
    bottom: 30px;
    right: 30px;
    z-index: 1000;
    background: #dc3545;
    color: white;
    border: none;
    border-radius: 50px;
    padding: 12px 24px;
    box-shadow: 0 4px 15px rgba(220,53,69,0.3);
    transition: all 0.3s;
}

.report-btn:hover {
    transform: scale(1.05);
    background: #c82333;
    box-shadow: 0 6px 20px rgba(220,53,69,0.4);
}
</style>

<div class="container mt-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-md-8">
            <h2><i class="fas fa-exclamation-triangle text-danger"></i> Unsafe Zones Alert System</h2>
            <p class="text-muted">Stay informed about areas with reported safety concerns</p>
        </div>
        <div class="col-md-4 text-end">
            <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#reportZoneModal">
                <i class="fas fa-flag"></i> Report Unsafe Zone
            </button>
        </div>
    </div>

    <!-- Nearby Alerts -->
    <?php if(count($nearby_zones) > 0): ?>
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
        <i class="fas fa-bell"></i>
        <strong>⚠️ Nearby Alert!</strong> You are within <strong id="nearestDistance"><?php echo $nearby_zones[0]['distance']; ?></strong> km of a reported unsafe zone.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <!-- Map View -->
    <div class="card mb-4">
        <div class="card-header bg-danger text-white">
            <h5 class="mb-0"><i class="fas fa-map-marked-alt"></i> Unsafe Zones Map</h5>
        </div>
        <div class="card-body p-0">
            <div id="unsafeZonesMap" style="height: 400px; width: 100%;" class="map-container"></div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <label>Filter by Area</label>
                    <input type="text" id="searchZone" class="form-control" placeholder="Search by zone name...">
                </div>
                <div class="col-md-4">
                    <label>Sort by</label>
                    <select id="sortZones" class="form-control">
                        <option value="date">Latest Reports</option>
                        <option value="distance">Nearest Distance</option>
                        <option value="name">Zone Name</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label>Distance Radius</label>
                    <select id="distanceFilter" class="form-control">
                        <option value="all">All Distances</option>
                        <option value="1">Within 1 km</option>
                        <option value="3">Within 3 km</option>
                        <option value="5">Within 5 km</option>
                        <option value="10">Within 10 km</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- Unsafe Zones List -->
    <div class="row mb-4">
        <div class="col-12">
            <h4><i class="fas fa-list"></i> Reported Unsafe Zones</h4>
        </div>
    </div>

    <div id="zonesList">
        <?php if(count($unsafe_zones) > 0): ?>
            <?php foreach($unsafe_zones as $zone): ?>
                <div class="col-md-12 zone-item" 
                     data-name="<?php echo strtolower($zone['name']); ?>"
                     data-distance="<?php echo isset($zone['distance']) ? $zone['distance'] : 999; ?>"
                     data-date="<?php echo strtotime($zone['created_at']); ?>">
                    <div class="card unsafe-zone-card zone-danger">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-1 text-center">
                                    <i class="fas fa-exclamation-triangle alert-icon"></i>
                                </div>
                                <div class="col-md-7">
                                    <h5 class="card-title">
                                        <?php echo htmlspecialchars($zone['name']); ?>
                                        <?php if(isset($zone['distance']) && $zone['distance'] <= 5): ?>
                                            <span class="distance-warning ms-2">
                                                <i class="fas fa-bell"></i> <?php echo $zone['distance']; ?> km away
                                            </span>
                                        <?php endif; ?>
                                    </h5>
                                    <p class="card-text">
                                        <i class="fas fa-map-marker-alt text-danger"></i> 
                                        <?php echo htmlspecialchars($zone['description']); ?>
                                    </p>
                                    <div class="mt-2">
                                        <span class="zone-badge badge bg-secondary">
                                            <i class="fas fa-calendar"></i> 
                                            Reported: <?php echo date('d M Y', strtotime($zone['created_at'])); ?>
                                        </span>
                                        <?php if(isset($zone['distance'])): ?>
                                            <span class="zone-badge badge bg-info ms-2">
                                                <i class="fas fa-road"></i> 
                                                <?php echo $zone['distance']; ?> km from you
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="col-md-4 text-end">
                                    <button class="btn btn-sm btn-outline-danger" onclick="viewOnMap(<?php echo $zone['latitude']; ?>, <?php echo $zone['longitude']; ?>, '<?php echo addslashes($zone['name']); ?>')">
                                        <i class="fas fa-map-marker-alt"></i> View on Map
                                    </button>
                                    <button class="btn btn-sm btn-outline-info" onclick="getDirections(<?php echo $zone['latitude']; ?>, <?php echo $zone['longitude']; ?>)">
                                        <i class="fas fa-directions"></i> Get Directions
                                    </button>
                                    <?php if(isset($zone['distance']) && $zone['distance'] <= 3): ?>
                                        <button class="btn btn-sm btn-danger mt-2" onclick="sendAlert()">
                                            <i class="fas fa-bell"></i> Alert Friends
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="alert alert-info text-center">
                <i class="fas fa-info-circle"></i> No unsafe zones reported in your area yet.
            </div>
        <?php endif; ?>
    </div>

    <!-- Safety Tips -->
    <div class="safety-tip-card">
        <div class="row align-items-center">
            <div class="col-md-2 text-center">
                <i class="fas fa-shield-alt fa-3x"></i>
            </div>
            <div class="col-md-10">
                <h5 class="mb-2">Safety Tips for Unsafe Zones</h5>
                <p class="mb-0">✓ Avoid walking alone in these areas, especially at night<br>
                ✓ Always share your live location with trusted contacts<br>
                ✓ Keep emergency numbers on speed dial<br>
                ✓ Stay alert and trust your instincts<br>
                ✓ Consider using alternative safer routes</p>
            </div>
        </div>
    </div>
</div>

<!-- Report Zone Modal -->
<div class="modal fade" id="reportZoneModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="fas fa-flag"></i> Report Unsafe Zone</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="reportZoneForm">
                    <div class="mb-3">
                        <label>Zone Name / Area *</label>
                        <input type="text" id="zoneName" class="form-control" required placeholder="e.g., Main Street Park">
                    </div>
                    <div class="mb-3">
                        <label>Description / Reason *</label>
                        <textarea id="zoneDescription" class="form-control" rows="3" required placeholder="Describe why this area is unsafe..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label>Location *</label>
                        <button type="button" class="btn btn-info btn-sm" onclick="getCurrentLocationForReport()">
                            <i class="fas fa-map-marker-alt"></i> Use Current Location
                        </button>
                        <div id="locationInfo" class="mt-2 small text-muted"></div>
                        <input type="hidden" id="zoneLat">
                        <input type="hidden" id="zoneLng">
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" id="anonymousReport" class="form-check-input">
                        <label class="form-check-label">Report Anonymously</label>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" onclick="submitUnsafeZone()">Submit Report</button>
            </div>
        </div>
    </div>
</div>

<!-- Success Modal -->
<div class="modal fade" id="successModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="fas fa-check-circle"></i> Report Submitted</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <i class="fas fa-flag-checkered fa-4x text-success mb-3"></i>
                <p>Thank you for helping keep our community safe! Your report has been submitted and will be reviewed by authorities.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success" data-bs-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>

<script src="https://maps.googleapis.com/maps/api/js?key=<?php echo GOOGLE_MAPS_API_KEY; ?>"></script>
<script>
let map;
let markers = [];
let infoWindow;

// Initialize Map
function initMap() {
    const defaultLocation = { lat: 28.6139, lng: 77.2090 };
    
    map = new google.maps.Map(document.getElementById('unsafeZonesMap'), {
        center: defaultLocation,
        zoom: 12,
        styles: [
            {
                featureType: "poi",
                elementType: "labels",
                stylers: [{ visibility: "off" }]
            }
        ]
    });
    
    infoWindow = new google.maps.InfoWindow();
    
    // Add markers for all unsafe zones
    <?php foreach($unsafe_zones as $zone): ?>
        addZoneMarker(<?php echo $zone['latitude']; ?>, <?php echo $zone['longitude']; ?>, '<?php echo addslashes($zone['name']); ?>', '<?php echo addslashes($zone['description']); ?>');
    <?php endforeach; ?>
    
    // If user location available, center map there
    <?php if($user_location && $user_location['latitude']): ?>
        const userPos = { lat: <?php echo $user_location['latitude']; ?>, lng: <?php echo $user_location['longitude']; ?> };
        map.setCenter(userPos);
    <?php endif; ?>
}

// Add Zone Marker
function addZoneMarker(lat, lng, name, description) {
    const marker = new google.maps.Marker({
        position: { lat: parseFloat(lat), lng: parseFloat(lng) },
        map: map,
        title: name,
        icon: {
            url: 'http://maps.google.com/mapfiles/ms/icons/red-dot.png',
            scaledSize: new google.maps.Size(40, 40)
        }
    });
    
    marker.addListener('click', function() {
        const content = `
            <div style="padding: 10px; max-width: 300px;">
                <h6 style="color: #dc3545;">⚠️ ${name}</h6>
                <p style="font-size: 12px;">${description}</p>
                <button onclick="getDirections(${lat}, ${lng})" class="btn btn-sm btn-danger">Get Directions</button>
            </div>
        `;
        infoWindow.setContent(content);
        infoWindow.open(map, marker);
    });
    
    markers.push(marker);
}

// View on Map
function viewOnMap(lat, lng, name) {
    const position = { lat: parseFloat(lat), lng: parseFloat(lng) };
    map.setCenter(position);
    map.setZoom(16);
    
    // Highlight marker
    markers.forEach(marker => {
        if(marker.getPosition().lat() === position.lat && marker.getPosition().lng() === position.lng) {
            google.maps.event.trigger(marker, 'click');
        }
    });
}

// Get Directions
function getDirections(lat, lng) {
    if(navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function(position) {
            const origin = `${position.coords.latitude},${position.coords.longitude}`;
            const destination = `${lat},${lng}`;
            const url = `https://www.google.com/maps/dir/${origin}/${destination}`;
            window.open(url, '_blank');
        }, function() {
            const destination = `${lat},${lng}`;
            window.open(`https://www.google.com/maps/dir//${destination}`, '_blank');
        });
    } else {
        const destination = `${lat},${lng}`;
        window.open(`https://www.google.com/maps/dir//${destination}`, '_blank');
    }
}

// Get Current Location for Report
function getCurrentLocationForReport() {
    if(navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function(position) {
            document.getElementById('zoneLat').value = position.coords.latitude;
            document.getElementById('zoneLng').value = position.coords.longitude;
            document.getElementById('locationInfo').innerHTML = `
                <i class="fas fa-check-circle text-success"></i> 
                Location captured: ${position.coords.latitude.toFixed(6)}, ${position.coords.longitude.toFixed(6)}
            `;
        }, function() {
            document.getElementById('locationInfo').innerHTML = `
                <i class="fas fa-exclamation-triangle text-warning"></i> 
                Unable to get location. Please enable GPS.
            `;
        });
    } else {
        document.getElementById('locationInfo').innerHTML = `
            <i class="fas fa-exclamation-triangle text-warning"></i> 
            Geolocation not supported.
        `;
    }
}

// Submit Unsafe Zone Report
function submitUnsafeZone() {
    const name = document.getElementById('zoneName').value;
    const description = document.getElementById('zoneDescription').value;
    const lat = document.getElementById('zoneLat').value;
    const lng = document.getElementById('zoneLng').value;
    const isAnonymous = document.getElementById('anonymousReport').checked;
    
    if(!name || !description || !lat || !lng) {
        alert('Please fill all fields and capture location');
        return;
    }
    
    $.ajax({
        url: '../api/report-unsafe-zone.php',
        method: 'POST',
        data: {
            name: name,
            description: description,
            lat: lat,
            lng: lng,
            anonymous: isAnonymous ? 1 : 0
        },
        success: function(response) {
            const data = JSON.parse(response);
            if(data.success) {
                $('#reportZoneModal').modal('hide');
                $('#successModal').modal('show');
                setTimeout(() => location.reload(), 2000);
            } else {
                alert('Failed to submit report. Please try again.');
            }
        }
    });
}

// Send Alert to Friends
function sendAlert() {
    if(confirm('Send alert to your emergency contacts about this unsafe zone?')) {
        $.ajax({
            url: '../api/send-zone-alert.php',
            method: 'POST',
            success: function(response) {
                alert('Alert sent to your emergency contacts!');
            }
        });
    }
}

// Filter and Sort Functions
$(document).ready(function() {
    $('#searchZone').on('keyup', filterZones);
    $('#sortZones').on('change', filterZones);
    $('#distanceFilter').on('change', filterZones);
    
    function filterZones() {
        const searchText = $('#searchZone').val().toLowerCase();
        const sortBy = $('#sortZones').val();
        const distanceFilter = $('#distanceFilter').val();
        
        let visibleItems = [];
        
        $('.zone-item').each(function() {
            const name = $(this).data('name');
            const distance = parseFloat($(this).data('distance'));
            let show = true;
            
            if(searchText && !name.includes(searchText)) {
                show = false;
            }
            
            if(distanceFilter !== 'all' && distance > parseFloat(distanceFilter)) {
                show = false;
            }
            
            if(show) {
                visibleItems.push($(this));
            }
        });
        
        // Sort items
        if(sortBy === 'distance') {
            visibleItems.sort((a, b) => a.data('distance') - b.data('distance'));
        } else if(sortBy === 'name') {
            visibleItems.sort((a, b) => a.data('name').localeCompare(b.data('name')));
        }
        
        // Reorder DOM
        const container = $('#zonesList');
        container.empty();
        visibleItems.forEach(item => container.append(item));
    }
});

initMap();
</script>

<?php include '../includes/footer.php'; ?>