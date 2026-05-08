<?php
require_once '../config/config.php';
require_once '../config/db.php';
require_once '../includes/session.php';

requireLogin();
$user_id = getUserId();
$page_title = 'Emergency SOS';

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-8 mx-auto text-center">
            <div id="sosButton" class="sos-button" style="cursor: pointer;">
                <div class="sos-circle bg-danger rounded-circle d-flex flex-column align-items-center justify-content-center mx-auto">
                    <i class="fas fa-exclamation-triangle fa-5x text-white"></i>
                    <h3 class="text-white mt-3">SOS</h3>
                    <p class="text-white">Tap in Emergency</p>
                </div>
            </div>
            
            <div class="card mt-4">
                <div class="card-header bg-danger text-white">
                    <h5>Emergency Contacts</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-4">
                            <a href="tel:<?php echo POLICE_EMERGENCY; ?>" class="btn btn-danger w-100">
                                <i class="fas fa-shield-alt"></i> Police<br><?php echo POLICE_EMERGENCY; ?>
                            </a>
                        </div>
                        <div class="col-4">
                            <a href="tel:<?php echo WOMEN_HELPLINE; ?>" class="btn btn-warning w-100">
                                <i class="fas fa-female"></i> Helpline<br><?php echo WOMEN_HELPLINE; ?>
                            </a>
                        </div>
                        <div class="col-4">
                            <a href="tel:<?php echo AMBULANCE; ?>" class="btn btn-success w-100">
                                <i class="fas fa-ambulance"></i> Ambulance<br><?php echo AMBULANCE; ?>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.sos-circle {
    width: 250px;
    height: 250px;
    background: radial-gradient(circle, #dc3545, #a71d2a);
    animation: pulse 1.5s infinite;
    cursor: pointer;
}

@keyframes pulse {
    0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(220,53,69,0.7); }
    70% { transform: scale(1.05); box-shadow: 0 0 0 20px rgba(220,53,69,0); }
    100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(220,53,69,0); }
}
</style>

<script>
$('#sosButton').click(function() {
    if(confirm('Trigger SOS Alert? Your location will be shared with emergency contacts.')) {
        if(navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                $.ajax({
                    url: '../api/send-sos.php',
                    method: 'POST',
                    data: {
                        lat: position.coords.latitude,
                        lng: position.coords.longitude
                    },
                    success: function(response) {
                        alert('SOS Alert Sent! Help is on the way.');
                        window.location.href = 'dashboard.php';
                    }
                });
            });
        }
    }
});
</script>

<?php include '../includes/footer.php'; ?>