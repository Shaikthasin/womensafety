// SOS Functionality
let sosInterval = null;
let countdown = 5;

$(document).ready(function() {
    // SOS Button Click Handler
    $('#sosButton').on('click', function() {
        triggerSOS();
    });
    
    // Shake to SOS (if supported)
    if(window.DeviceMotionEvent) {
        let lastShake = 0;
        let shakeThreshold = 15;
        
        window.addEventListener('devicemotion', function(e) {
            const acceleration = e.accelerationIncludingGravity;
            const currentTime = new Date().getTime();
            
            if((currentTime - lastShake) > 100) {
                const magnitude = Math.abs(acceleration.x) + Math.abs(acceleration.y) + Math.abs(acceleration.z);
                
                if(magnitude > shakeThreshold) {
                    lastShake = currentTime;
                    triggerSOS();
                }
            }
        });
    }
    
    // Cancel SOS
    $('#cancelSOS').on('click', function() {
        cancelSOS();
    });
});

// Trigger SOS Alert
function triggerSOS() {
    if(confirm('⚠️ EMERGENCY: Do you want to send SOS alert? Your location will be shared with emergency contacts.')) {
        showCountdown();
        
        // Get current location
        if(navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                const location = {
                    lat: position.coords.latitude,
                    lng: position.coords.longitude,
                    accuracy: position.coords.accuracy
                };
                
                // Send SOS to server
                $.ajax({
                    url: APP_URL + '/api/send-sos.php',
                    method: 'POST',
                    data: {
                        lat: location.lat,
                        lng: location.lng,
                        accuracy: location.accuracy
                    },
                    success: function(response) {
                        if(response.success) {
                            showToast('SOS Alert Sent! Help is on the way.', 'success');
                            startSOSTracking(response.alert_id);
                            
                            // Play SOS sound
                            playSOSSound();
                            
                            // Update UI
                            updateSOSStatus('active');
                        } else {
                            showToast('Failed to send SOS. Please call emergency number.', 'error');
                        }
                    },
                    error: function() {
                        showToast('Network error. Please call emergency number directly.', 'error');
                    }
                });
            }, function() {
                showToast('Unable to get location. Please enable GPS.', 'error');
            });
        } else {
            showToast('Geolocation not supported. Please call emergency number.', 'error');
        }
    }
}

// Show Countdown
function showCountdown() {
    countdown = 5;
    const modal = `
        <div class="modal show" id="sosCountdownModal">
            <div class="modal-content" style="max-width: 300px; text-align: center;">
                <div class="modal-body">
                    <i class="fas fa-exclamation-triangle fa-3x text-danger"></i>
                    <h3>SOS in <span id="countdown">${countdown}</span></h3>
                    <p>Alert will be sent automatically</p>
                    <button class="btn btn-secondary" onclick="cancelSOS()">Cancel SOS</button>
                </div>
            </div>
        </div>
    `;
    
    $('body').append(modal);
    
    sosInterval = setInterval(() => {
        countdown--;
        $('#countdown').text(countdown);
        
        if(countdown <= 0) {
            clearInterval(sosInterval);
            $('#sosCountdownModal').remove();
        }
    }, 1000);
}

// Cancel SOS
function cancelSOS() {
    if(sosInterval) {
        clearInterval(sosInterval);
        $('#sosCountdownModal').remove();
        showToast('SOS cancelled', 'info');
    }
}

// Play SOS Sound
function playSOSSound() {
    const audio = new Audio(APP_URL + '/assets/sounds/sos-alarm.mp3');
    audio.play().catch(e => console.log('Audio play failed:', e));
}

// Start SOS Tracking
function startSOSTracking(alertId) {
    // Update location every 5 seconds
    const trackInterval = setInterval(() => {
        if(navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                $.ajax({
                    url: APP_URL + '/api/update-sos-location.php',
                    method: 'POST',
                    data: {
                        alert_id: alertId,
                        lat: position.coords.latitude,
                        lng: position.coords.longitude
                    }
                });
            });
        }
    }, 5000);
    
    // Stop tracking after 30 minutes
    setTimeout(() => {
        clearInterval(trackInterval);
    }, 1800000);
}

// Update SOS Status UI
function updateSOSStatus(status) {
    if(status === 'active') {
        $('#sosButton').addClass('sos-active');
        $('#sosStatus').html('<span class="badge bg-danger pulse">ACTIVE SOS</span>');
    } else {
        $('#sosButton').removeClass('sos-active');
        $('#sosStatus').html('');
    }
}

// Emergency Numbers Quick Dial
function dialNumber(number) {
    window.location.href = `tel:${number}`;
}

// Send SMS to Emergency Contact
function sendEmergencySMS(phoneNumber, message) {
    $.ajax({
        url: APP_URL + '/api/send-sms.php',
        method: 'POST',
        data: {
            phone: phoneNumber,
            message: message
        }
    });
}