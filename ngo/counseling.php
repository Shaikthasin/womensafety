<?php
require_once '../config/config.php';
require_once '../config/db.php';
require_once '../includes/session.php';

requireRole('ngo');
$page_title = 'Counseling Services';

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container mt-4">
    <h2>Counseling Services</h2>
    
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <h5>Request Counseling Session</h5>
                </div>
                <div class="card-body">
                    <form>
                        <div class="mb-3">
                            <label>Your Name</label>
                            <input type="text" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Contact Number</label>
                            <input type="tel" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Preferred Date</label>
                            <input type="date" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Message</label>
                            <textarea class="form-control" rows="3"></textarea>
                        </div>
                        <button type="submit" class="btn btn-danger">Request Session</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5>24/7 Helpline</h5>
                </div>
                <div class="card-body text-center">
                    <i class="fas fa-phone-alt fa-4x text-danger"></i>
                    <h3 class="mt-3"><?php echo WOMEN_HELPLINE; ?></h3>
                    <p>Available 24/7 for emergency counseling</p>
                    <a href="tel:<?php echo WOMEN_HELPLINE; ?>" class="btn btn-danger btn-lg">
                        <i class="fas fa-phone"></i> Call Now
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>