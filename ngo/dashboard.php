<?php
require_once '../config/config.php';
require_once '../config/db.php';
require_once '../includes/session.php';

requireRole('ngo');
$page_title = 'NGO Dashboard';

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container mt-4">
    <h2>NGO Support Center</h2>
    
    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card bg-primary text-white">
                <div class="card-body text-center">
                    <i class="fas fa-hands-helping fa-3x"></i>
                    <h3>Support Requests</h3>
                    <a href="support-requests.php" class="btn btn-light mt-2">View Requests</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <i class="fas fa-chalkboard-teacher fa-3x"></i>
                    <h3>Awareness Programs</h3>
                    <a href="awareness-programs.php" class="btn btn-light mt-2">Manage Programs</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-info text-white">
                <div class="card-body text-center">
                    <i class="fas fa-comments fa-3x"></i>
                    <h3>Counseling</h3>
                    <a href="counseling.php" class="btn btn-light mt-2">Start Session</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>