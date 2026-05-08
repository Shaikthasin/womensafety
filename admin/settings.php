<?php
require_once '../config/config.php';
require_once '../config/db.php';
require_once '../includes/session.php';

requireRole('admin');
$page_title = 'System Settings';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Update settings logic here
    $success = "Settings updated successfully!";
}

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <h5>System Settings</h5>
                </div>
                <div class="card-body">
                    <?php if($success): ?>
                        <div class="alert alert-success"><?php echo $success; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label>Emergency Police Number</label>
                            <input type="text" class="form-control" value="<?php echo POLICE_EMERGENCY; ?>">
                        </div>
                        <div class="mb-3">
                            <label>Women Helpline Number</label>
                            <input type="text" class="form-control" value="<?php echo WOMEN_HELPLINE; ?>">
                        </div>
                        <div class="mb-3">
                            <label>Ambulance Number</label>
                            <input type="text" class="form-control" value="<?php echo AMBULANCE; ?>">
                        </div>
                        <div class="mb-3">
                            <label>Google Maps API Key</label>
                            <input type="text" class="form-control" value="<?php echo GOOGLE_MAPS_API_KEY; ?>">
                        </div>
                        <button type="submit" class="btn btn-danger">Save Settings</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>