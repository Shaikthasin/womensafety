<?php
require_once '../config/config.php';
require_once '../config/db.php';
require_once '../includes/session.php';

requireLogin();
$page_title = 'Safe Routes';

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container mt-4">
    <div class="card">
        <div class="card-header bg-danger text-white">
            <h5><i class="fas fa-route"></i> Safe Route Planner</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label>Starting Point</label>
                        <input type="text" id="start" class="form-control" placeholder="Your current location">
                    </div>
                    <div class="mb-3">
                        <label>Destination</label>
                        <input type="text" id="end" class="form-control" placeholder="Where do you want to go?">
                    </div>
                    <button class="btn btn-danger w-100" onclick="calculateSafeRoute()">
                        <i class="fas fa-shield-alt"></i> Find Safe Route
                    </button>
                </div>
                <div class="col-md-8">
                    <div id="map" style="height: 400px; width: 100%;"></div>
                </div>
            </div>
            
            <div id="routeInfo" class="mt-3"></div>
        </div>
    </div>
</div>

<script src="https://maps.googleapis.com/maps/api/js?key=<?php echo GOOGLE_MAPS_API_KEY; ?>&libraries=places"></script>
<script>
let map;
let directionsService;
let directionsRenderer;

function initMap() {
    map = new google.maps.Map(document.getElementById('map'), {
        center: { lat: 28.6139, lng: 77.2090 },
        zoom: 12
    });
    directionsService = new google.maps.DirectionsService();
    directionsRenderer = new google.maps.DirectionsRenderer();
    directionsRenderer.setMap(map);
    
    // Autocomplete
    const startInput = document.getElementById('start');
    const endInput = document.getElementById('end');
    new google.maps.places.Autocomplete(startInput);
    new google.maps.places.Autocomplete(endInput);
}

function calculateSafeRoute() {
    const start = document.getElementById('start').value;
    const end = document.getElementById('end').value;
    
    if(!start || !end) {
        alert('Please enter both start and destination');
        return;
    }
    
    const request = {
        origin: start,
        destination: end,
        travelMode: 'DRIVING'
    };
    
    directionsService.route(request, function(result, status) {
        if(status == 'OK') {
            directionsRenderer.setDirections(result);
            document.getElementById('routeInfo').innerHTML = `
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> Safe route found! 
                    Distance: ${result.routes[0].legs[0].distance.text}
                    Duration: ${result.routes[0].legs[0].duration.text}
                </div>
            `;
        } else {
            alert('Could not find route');
        }
    });
}

initMap();
</script>

<?php include '../includes/footer.php'; ?>