<footer class="bg-dark text-white-50 mt-5 py-4">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <h5 class="text-white"><?php echo APP_NAME; ?></h5>
                <p>Your safety is our priority. 24/7 emergency response system.</p>
            </div>
            <div class="col-md-4">
                <h5 class="text-white">Emergency Numbers</h5>
                <ul class="list-unstyled">
                    <li><i class="fas fa-shield-alt text-danger"></i> Police: <strong class="text-white"><?php echo POLICE_EMERGENCY; ?></strong></li>
                    <li><i class="fas fa-female text-danger"></i> Women Helpline: <strong class="text-white"><?php echo WOMEN_HELPLINE; ?></strong></li>
                    <li><i class="fas fa-ambulance text-danger"></i> Ambulance: <strong class="text-white"><?php echo AMBULANCE; ?></strong></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h5 class="text-white">Quick Links</h5>
                <ul class="list-unstyled">
                    <li><a href="<?php echo APP_URL; ?>/about.php" class="text-white-50">About Us</a></li>
                    <li><a href="<?php echo APP_URL; ?>/contact.php" class="text-white-50">Contact</a></li>
                    <li><a href="<?php echo APP_URL; ?>/privacy-policy.php" class="text-white-50">Privacy Policy</a></li>
                </ul>
            </div>
        </div>
        <hr class="bg-white-50">
        <div class="text-center">
            <small>&copy; <?php echo date('Y'); ?> <?php echo APP_NAME; ?>. All rights reserved.</small>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo APP_URL; ?>/js/main.js"></script>
</body>
</html>