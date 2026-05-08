<?php
require_once '../config/config.php';
$page_title = 'Forgot Password';
include '../includes/header.php';
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow">
                <div class="card-header bg-danger text-white text-center">
                    <h4>Forgot Password</h4>
                </div>
                <div class="card-body">
                    <p class="text-muted">Enter your email address and we'll send you a link to reset your password.</p>
                    
                    <form id="forgotForm">
                        <div class="mb-3">
                            <label>Email Address</label>
                            <input type="email" id="email" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-danger w-100">Send Reset Link</button>
                    </form>
                    
                    <p class="mt-3 text-center">
                        <a href="login.php">Back to Login</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>