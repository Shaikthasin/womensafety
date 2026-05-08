<?php
require_once '../config/config.php';
require_once '../config/db.php';
require_once '../includes/session.php';

requireRole('ngo');
$page_title = 'Awareness Programs';

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container mt-4">
    <h2>Awareness Programs</h2>
    
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <h5>Self Defense Workshop</h5>
                </div>
                <div class="card-body">
                    <p><i class="fas fa-calendar"></i> Date: March 15, 2025</p>
                    <p><i class="fas fa-map-marker-alt"></i> Location: Community Center</p>
                    <p><i class="fas fa-users"></i> Slots: 50 available</p>
                    <button class="btn btn-danger">Register</button>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5>Legal Awareness Camp</h5>
                </div>
                <div class="card-body">
                    <p><i class="fas fa-calendar"></i> Date: March 20, 2025</p>
                    <p><i class="fas fa-map-marker-alt"></i> Location: Town Hall</p>
                    <p><i class="fas fa-users"></i> Slots: 100 available</p>
                    <button class="btn btn-success">Register</button>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>