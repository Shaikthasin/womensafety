<?php
require_once '../config/config.php';
require_once '../config/db.php';
require_once '../includes/session.php';

requireLogin();
$user_id = getUserId();
$page_title = 'Live Location Tracking';

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container mt-4">
    <div class="card">
        <div class="card-header bg-danger text-white">
            <h5>Live Location Tracking</h5>
        </div>
        <div class="card-body">
            <div id="map" style="height: 400px; width: 100%;"></div>
            
            <div class="mt-3">
                <button id="shareLocationBtn" class="btn btn-primary">
                    <i class="fas fa-share-alt"></i> Share Location
                </button>
                <button id="stopSharingBtn" class="btn btn-secondary">
                    <i class="fas fa-stop"></i> Stop Sharing
                </button>
            </div>
            
            <div class="mt-3 alert alert-info">
                <strong>Status:</strong> <span id="sharingStatus">Not sharing</span>
            </div>
        </div>
    </div>
</div>

<script src="https://maps.googleapis.com/maps/api/js?key=<?php echo GOOGLE_MAPS_API_KEY; ?>"></script>
<script>
let map, marker, watchId;
let isSharing = false;

function initMap() {
    if(navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function(position) {
            const userLocation = {
                lat: position.coords.latitude,
                lng: position.coords.longitude
            };
            
            map = new google.maps.Map(document.getElementById('map'), {
                center: userLocation,
                zoom: 15
            });
            
            marker = new google.maps.Marker({
                position: userLocation,
                map: map,
                icon: 'http://maps.google.com/mapfiles/ms/icons/red-dot.png'
            });
        });
    }
}

$('#shareLocationBtn').click(function() {
    if(navigator.geolocation && !isSharing) {
        isSharing = true;
        $('#sharingStatus').text('Sharing active').removeClass('text-muted').addClass('text-success');
        
        watchId = navigator.geolocation.watchPosition(function(position) {
            const location = {
                lat: position.coords.latitude,
                lng: position.coords.longitude
            };
            
            marker.setPosition(location);
            map.setCenter(location);
            
            $.ajax({
                url: '../api/update-location.php',
                method: 'POST',
                data: location
            });
        });
    }
});

$('#stopSharingBtn').click(function() {
    if(watchId) {
        navigator.geolocation.clearWatch(watchId);
        isSharing = false;
        $('#sharingStatus').text('Not sharing').removeClass('text-success').addClass('text-muted');
    }
});

initMap();
</script>

<?php include '../includes/footer.php'; ?>