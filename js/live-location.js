// Live Location Tracking
let watchId = null;
let isTracking = false;
let map = null;
let marker = null;
let currentSessionId = null;

$(document).ready(function() {
    // Initialize map if element exists
    if(document.getElementById('locationMap')) {
        initLocationMap();
    }
    
    // Start/Stop tracking buttons
    $('#startTracking').on('click', startLocationTracking);
    $('#stopTracking').on('click', stopLocationTracking);
    $('#shareLocation').on('click', shareLocationWithContacts);
});

// Initialize Location Map
function initLocationMap() {
    if(typeof google !== 'undefined') {
        map = new google.maps.Map(document.getElementById('locationMap'), {
            zoom: 15,
            center: { lat: 28.6139, lng: 77.2090 }
        });
        
        marker = new google.maps.Marker({
            map: map,
            icon: {
                url: 'http://maps.google.com/mapfiles/ms/icons/red-dot.png'
            }
        });
    }
}

// Start Location Tracking
function startLocationTracking() {
    if(navigator.geolocation) {
        isTracking = true;
        
        // Create tracking session
        $.ajax({
            url: APP_URL + '/api/create-location-session.php',
            method: 'POST',
            success: function(response) {
                if(response.success) {
                    currentSessionId = response.session_id;
                    showToast('Location tracking started', 'success');
                    $('#trackingStatus').html('<span class="badge bg-success">Tracking Active</span>');
                    
                    // Start watching position
                    watchId = navigator.geolocation.watchPosition(
                        updateLocation,
                        handleLocationError,
                        {
                            enableHighAccuracy: true,
                            timeout: 5000,
                            maximumAge: 0
                        }
                    );
                }
            }
        });
    } else {
        showToast('Geolocation is not supported by this browser', 'error');
    }
}

// Stop Location Tracking
function stopLocationTracking() {
    if(watchId) {
        navigator.geolocation.clearWatch(watchId);
        watchId = null;
        isTracking = false;
        
        // End tracking session
        $.ajax({
            url: APP_URL + '/api/end-location-session.php',
            method: 'POST',
            data: { session_id: currentSessionId },
            success: function() {
                showToast('Location tracking stopped', 'info');
                $('#trackingStatus').html('<span class="badge bg-secondary">Not Tracking</span>');
                currentSessionId = null;
            }
        });
    }
}

// Update Location
function updateLocation(position) {
    const location = {
        lat: position.coords.latitude,
        lng: position.coords.longitude,
        accuracy: position.coords.accuracy,
        speed: position.coords.speed,
        heading: position.coords.heading
    };
    
    // Update map
    if(map && marker) {
        const pos = { lat: location.lat, lng: location.lng };
        map.setCenter(pos);
        marker.setPosition(pos);
        
        // Add accuracy circle
        if(window.accuracyCircle) {
            window.accuracyCircle.setMap(null);
        }
        window.accuracyCircle = new google.maps.Circle({
            map: map,
            center: pos,
            radius: location.accuracy,
            fillColor: '#4285F4',
            fillOpacity: 0.2,
            strokeColor: '#4285F4',
            strokeOpacity: 0.5
        });
    }
    
    // Update location display
    $('#currentLat').text(location.lat.toFixed(6));
    $('#currentLng').text(location.lng.toFixed(6));
    $('#accuracy').text(Math.round(location.accuracy) + 'm');
    if(location.speed) {
        $('#speed').text((location.speed * 3.6).toFixed(1) + ' km/h');
    }
    
    // Save to server
    if(currentSessionId) {
        $.ajax({
            url: APP_URL + '/api/save-location.php',
            method: 'POST',
            data: {
                session_id: currentSessionId,
                lat: location.lat,
                lng: location.lng,
                accuracy: location.accuracy
            }
        });
    }
}

// Handle Location Error
function handleLocationError(error) {
    let message = '';
    switch(error.code) {
        case error.PERMISSION_DENIED:
            message = 'Location permission denied';
            break;
        case error.POSITION_UNAVAILABLE:
            message = 'Location information unavailable';
            break;
        case error.TIMEOUT:
            message = 'Location request timed out';
            break;
        default:
            message = 'Unknown location error';
    }
    showToast(message, 'error');
}

// Share Location with Contacts
function shareLocationWithContacts() {
    if(!isTracking) {
        showToast('Please start location tracking first', 'warning');
        return;
    }
    
    if(navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function(position) {
            const location = {
                lat: position.coords.latitude,
                lng: position.coords.longitude
            };
            
            $.ajax({
                url: APP_URL + '/api/share-location.php',
                method: 'POST',
                data: {
                    lat: location.lat,
                    lng: location.lng
                },
                success: function(response) {
                    if(response.success) {
                        showToast('Location shared with ' + response.contacts_count + ' contacts', 'success');
                    }
                }
            });
        });
    }
}

// Get Location History
function getLocationHistory(days = 7) {
    $.ajax({
        url: APP_URL + '/api/location-history.php',
        method: 'GET',
        data: { days: days },
        success: function(response) {
            if(response.success && response.locations) {
                displayLocationHistory(response.locations);
            }
        }
    });
}

// Display Location History
function displayLocationHistory(locations) {
    const historyHtml = locations.map(loc => `
        <div class="history-item">
            <div class="history-time">${formatDate(loc.recorded_at)}</div>
            <div class="history-coords">${loc.latitude}, ${loc.longitude}</div>
            <button onclick="viewOnMap(${loc.latitude}, ${loc.longitude})" class="btn btn-sm btn-info">
                View on Map
            </button>
        </div>
    `).join('');
    
    $('#locationHistory').html(historyHtml);
}

// View Location on Map
function viewOnMap(lat, lng) {
    if(map) {
        const pos = { lat: parseFloat(lat), lng: parseFloat(lng) };
        map.setCenter(pos);
        map.setZoom(18);
        
        // Add temporary marker
        const tempMarker = new google.maps.Marker({
            position: pos,
            map: map,
            icon: 'http://maps.google.com/mapfiles/ms/icons/blue-dot.png'
        });
        
        setTimeout(() => tempMarker.setMap(null), 3000);
    }
}

// Get Current Address from Coordinates
function getAddressFromCoords(lat, lng) {
    const geocoder = new google.maps.Geocoder();
    const latlng = { lat: parseFloat(lat), lng: parseFloat(lng) };
    
    geocoder.geocode({ location: latlng }, function(results, status) {
        if(status === 'OK' && results[0]) {
            $('#currentAddress').text(results[0].formatted_address);
        }
    });
}