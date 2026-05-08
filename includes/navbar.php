<?php
require_once dirname(__DIR__) . '/includes/session.php';
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-danger sticky-top">
    <div class="container">
        <a class="navbar-brand" href="<?php echo APP_URL; ?>/index.php">
            <i class="fas fa-shield-alt"></i> <strong><?php echo APP_NAME; ?></strong>
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <?php if(isLoggedIn()): ?>
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo APP_URL; ?>/user/dashboard.php">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-warning text-dark mx-2" href="<?php echo APP_URL; ?>/user/emergency-sos.php">
                            <i class="fas fa-exclamation-triangle"></i> <strong>SOS</strong>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo APP_URL; ?>/user/live-location.php">
                            <i class="fas fa-map-marker-alt"></i> Live Track
                        </a>
                    </li>
                </ul>
                
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle"></i> <?php echo htmlspecialchars(getUserName()); ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="<?php echo APP_URL; ?>/user/profile.php">
                                <i class="fas fa-id-card"></i> My Profile
                            </a></li>
                            <li><a class="dropdown-item" href="<?php echo APP_URL; ?>/user/emergency-contacts.php">
                                <i class="fas fa-phone-alt"></i> Emergency Contacts
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="<?php echo APP_URL; ?>/auth/logout.php">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </a></li>
                        </ul>
                    </li>
                </ul>
            <?php else: ?>
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="<?php echo APP_URL; ?>/auth/login.php">Login</a></li>
                    <li class="nav-item"><a class="nav-link btn btn-light text-danger" href="<?php echo APP_URL; ?>/auth/register.php">Register</a></li>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</nav>