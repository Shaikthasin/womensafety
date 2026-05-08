<?php
// Get current page URL for active state
$current_page = basename($_SERVER['PHP_SELF']);
$user_role = getUserRole();
?>

<style>
/* Sidebar Styles */
.sidebar-wrapper {
    position: fixed;
    top: 0;
    left: 0;
    height: 100vh;
    width: 280px;
    background: linear-gradient(180deg, #1a1a2e 0%, #16213e 100%);
    color: #fff;
    transition: all 0.3s ease;
    z-index: 1000;
    overflow-y: auto;
    box-shadow: 2px 0 10px rgba(0,0,0,0.1);
}

.sidebar-header {
    padding: 25px 20px;
    text-align: center;
    border-bottom: 1px solid rgba(255,255,255,0.1);
    margin-bottom: 20px;
}

.sidebar-header h3 {
    margin: 0;
    font-size: 1.5rem;
    color: #fff;
}

.sidebar-header h3 i {
    color: #dc3545;
    margin-right: 10px;
}

.sidebar-header p {
    margin: 10px 0 0;
    font-size: 0.8rem;
    color: rgba(255,255,255,0.7);
}

/* User Info Section */
.user-info-section {
    padding: 20px;
    text-align: center;
    border-bottom: 1px solid rgba(255,255,255,0.1);
    margin-bottom: 20px;
}

.user-avatar {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    background: linear-gradient(135deg, #dc3545, #a71d2a);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 10px;
    border: 3px solid rgba(255,255,255,0.2);
}

.user-avatar i {
    font-size: 2.5rem;
}

.user-info-section h5 {
    margin: 10px 0 5px;
    color: #fff;
    font-size: 1rem;
}

.user-info-section p {
    margin: 0;
    font-size: 0.75rem;
    color: rgba(255,255,255,0.7);
}

.badge-role {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.7rem;
    margin-top: 8px;
    font-weight: 500;
}

.badge-user { background: #28a745; color: white; }
.badge-guardian { background: #17a2b8; color: white; }
.badge-police { background: #ffc107; color: #000; }
.badge-admin { background: #dc3545; color: white; }

/* Menu Items */
.sidebar-menu {
    list-style: none;
    padding: 0;
    margin: 0;
}

.sidebar-menu li {
    margin-bottom: 5px;
}

.sidebar-menu a {
    display: flex;
    align-items: center;
    padding: 12px 20px;
    color: rgba(255,255,255,0.8);
    text-decoration: none;
    transition: all 0.3s ease;
    font-size: 0.9rem;
    position: relative;
}

.sidebar-menu a:hover {
    background: rgba(220,53,69,0.1);
    color: #dc3545;
    padding-left: 28px;
}

.sidebar-menu a.active {
    background: linear-gradient(90deg, #dc3545 0%, rgba(220,53,69,0.1) 100%);
    color: #fff;
    border-left: 4px solid #dc3545;
}

.sidebar-menu a i {
    width: 30px;
    font-size: 1.2rem;
    margin-right: 10px;
    text-align: center;
}

.sidebar-menu .menu-divider {
    height: 1px;
    background: rgba(255,255,255,0.1);
    margin: 15px 20px;
}

.sidebar-menu .menu-title {
    padding: 10px 20px;
    font-size: 0.7rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: rgba(255,255,255,0.5);
    font-weight: 600;
}

/* Footer */
.sidebar-footer {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    padding: 20px;
    border-top: 1px solid rgba(255,255,255,0.1);
    font-size: 0.7rem;
    text-align: center;
    color: rgba(255,255,255,0.5);
    background: rgba(0,0,0,0.2);
}

.sidebar-footer i {
    margin-right: 5px;
}

/* Scrollbar */
.sidebar-wrapper::-webkit-scrollbar {
    width: 5px;
}

.sidebar-wrapper::-webkit-scrollbar-track {
    background: rgba(255,255,255,0.1);
}

.sidebar-wrapper::-webkit-scrollbar-thumb {
    background: #dc3545;
    border-radius: 5px;
}

/* Badge for notifications */
.menu-badge {
    background: #dc3545;
    color: white;
    border-radius: 20px;
    padding: 2px 8px;
    font-size: 0.7rem;
    margin-left: auto;
}

/* Main content adjustment */
.main-content {
    margin-left: 280px;
    transition: all 0.3s ease;
    min-height: 100vh;
}

/* Mobile Toggle Button */
.sidebar-toggle-btn {
    position: fixed;
    top: 15px;
    left: 15px;
    z-index: 1100;
    background: #dc3545;
    color: white;
    border: none;
    border-radius: 8px;
    padding: 10px 12px;
    cursor: pointer;
    display: none;
    box-shadow: 0 2px 10px rgba(0,0,0,0.2);
    transition: all 0.3s;
}

.sidebar-toggle-btn:hover {
    background: #c82333;
    transform: scale(1.05);
}

/* Overlay for mobile */
.sidebar-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.5);
    z-index: 999;
    display: none;
}

.sidebar-overlay.show {
    display: block;
}

/* Responsive */
@media (max-width: 768px) {
    .sidebar-wrapper {
        transform: translateX(-100%);
        width: 280px;
    }
    
    .sidebar-wrapper.open {
        transform: translateX(0);
    }
    
    .main-content {
        margin-left: 0;
    }
    
    .sidebar-toggle-btn {
        display: block;
    }
    
    body.sidebar-open {
        overflow: hidden;
    }
}

/* Collapsed Sidebar (Optional) */
.sidebar-wrapper.collapsed {
    width: 70px;
}

.sidebar-wrapper.collapsed .sidebar-header h3 span,
.sidebar-wrapper.collapsed .user-info-section h5,
.sidebar-wrapper.collapsed .user-info-section p,
.sidebar-wrapper.collapsed .badge-role,
.sidebar-wrapper.collapsed .sidebar-menu a span,
.sidebar-wrapper.collapsed .menu-title,
.sidebar-wrapper.collapsed .sidebar-footer span {
    display: none;
}

.sidebar-wrapper.collapsed .user-avatar {
    width: 45px;
    height: 45px;
}

.sidebar-wrapper.collapsed .user-avatar i {
    font-size: 1.5rem;
}

.sidebar-wrapper.collapsed .sidebar-menu a i {
    width: 100%;
    font-size: 1.3rem;
}

.sidebar-wrapper.collapsed .sidebar-menu a {
    justify-content: center;
    padding: 12px;
}

.sidebar-wrapper.collapsed .sidebar-footer {
    font-size: 0.6rem;
}

/* Animation */
@keyframes slideIn {
    from {
        transform: translateX(-100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

.sidebar-wrapper {
    animation: slideIn 0.3s ease;
}
</style>

<!-- Sidebar Toggle Button -->
<button class="sidebar-toggle-btn" onclick="toggleSidebar()">
    <i class="fas fa-bars"></i>
</button>

<!-- Overlay -->
<div class="sidebar-overlay" onclick="toggleSidebar()"></div>

<!-- Sidebar -->
<div class="sidebar-wrapper" id="sidebar">
    <div class="sidebar-header">
        <h3><i class="fas fa-shield-alt"></i> <span>Women Safety</span></h3>
        <p>Emergency Response System</p>
    </div>
    
    <?php if(isLoggedIn()): 
        $user_data = getUserData($pdo);
    ?>
    <div class="user-info-section">
        <div class="user-avatar">
            <i class="fas fa-user-circle"></i>
        </div>
        <h5><?php echo htmlspecialchars(getUserName()); ?></h5>
        <p><?php echo $_SESSION['user_email'] ?? ''; ?></p>
        <span class="badge-role badge-<?php echo getUserRole(); ?>">
            <i class="fas fa-tag"></i> <?php echo ucfirst(getUserRole()); ?>
        </span>
    </div>
    <?php endif; ?>
    
    <ul class="sidebar-menu">
        <?php if($user_role == 'user'): ?>
            <!-- User Menu -->
            <li class="menu-title">MAIN NAVIGATION</li>
            <li>
                <a href="<?php echo APP_URL; ?>/user/dashboard.php" class="<?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
                    <i class="fas fa-tachometer-alt"></i> <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="<?php echo APP_URL; ?>/user/emergency-sos.php" class="<?php echo $current_page == 'emergency-sos.php' ? 'active' : ''; ?>">
                    <i class="fas fa-bell"></i> <span>Emergency SOS</span>
                </a>
            </li>
            <li>
                <a href="<?php echo APP_URL; ?>/user/live-location.php" class="<?php echo $current_page == 'live-location.php' ? 'active' : ''; ?>">
                    <i class="fas fa-map-marker-alt"></i> <span>Live Location</span>
                </a>
            </li>
            <li>
                <a href="<?php echo APP_URL; ?>/user/emergency-contacts.php" class="<?php echo $current_page == 'emergency-contacts.php' ? 'active' : ''; ?>">
                    <i class="fas fa-phone-alt"></i> <span>Emergency Contacts</span>
                </a>
            </li>
            
            <li class="menu-divider"></li>
            <li class="menu-title">SAFETY & REPORTS</li>
            
            <li>
                <a href="<?php echo APP_URL; ?>/user/report-incident.php" class="<?php echo $current_page == 'report-incident.php' ? 'active' : ''; ?>">
                    <i class="fas fa-file-alt"></i> <span>Report Incident</span>
                </a>
            </li>
            <li>
                <a href="<?php echo APP_URL; ?>/user/incident-history.php" class="<?php echo $current_page == 'incident-history.php' ? 'active' : ''; ?>">
                    <i class="fas fa-history"></i> <span>Incident History</span>
                </a>
            </li>
            <li>
                <a href="<?php echo APP_URL; ?>/user/safe-routes.php" class="<?php echo $current_page == 'safe-routes.php' ? 'active' : ''; ?>">
                    <i class="fas fa-route"></i> <span>Safe Routes</span>
                </a>
            </li>
            <li>
                <a href="<?php echo APP_URL; ?>/user/unsafe-zones.php" class="<?php echo $current_page == 'unsafe-zones.php' ? 'active' : ''; ?>">
                    <i class="fas fa-exclamation-triangle"></i> <span>Unsafe Zones</span>
                </a>
            </li>
            <li>
                <a href="<?php echo APP_URL; ?>/user/safety-tips.php" class="<?php echo $current_page == 'safety-tips.php' ? 'active' : ''; ?>">
                    <i class="fas fa-lightbulb"></i> <span>Safety Tips</span>
                </a>
            </li>
            
            <li class="menu-divider"></li>
            <li class="menu-title">PERSONAL</li>
            
            <li>
                <a href="<?php echo APP_URL; ?>/user/notifications.php" class="<?php echo $current_page == 'notifications.php' ? 'active' : ''; ?>">
                    <i class="fas fa-bell"></i> <span>Notifications</span>
                    <?php
                    // Get unread notification count
                    if(isset($pdo) && isLoggedIn()) {
                        $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM notifications WHERE user_id = ? AND is_read = 0");
                        $stmt->execute([getUserId()]);
                        $notif_count = $stmt->fetch()['count'];
                        if($notif_count > 0) {
                            echo '<span class="menu-badge">' . $notif_count . '</span>';
                        }
                    }
                    ?>
                </a>
            </li>
            <li>
                <a href="<?php echo APP_URL; ?>/user/profile.php" class="<?php echo $current_page == 'profile.php' ? 'active' : ''; ?>">
                    <i class="fas fa-user"></i> <span>My Profile</span>
                </a>
            </li>
            
        <?php elseif($user_role == 'guardian'): ?>
            <!-- Guardian Menu -->
            <li class="menu-title">GUARDIAN DASHBOARD</li>
            <li>
                <a href="<?php echo APP_URL; ?>/guardian/dashboard.php" class="<?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
                    <i class="fas fa-tachometer-alt"></i> <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="<?php echo APP_URL; ?>/guardian/emergency-alerts.php" class="<?php echo $current_page == 'emergency-alerts.php' ? 'active' : ''; ?>">
                    <i class="fas fa-bell"></i> <span>Emergency Alerts</span>
                </a>
            </li>
            <li>
                <a href="<?php echo APP_URL; ?>/guardian/live-tracking.php" class="<?php echo $current_page == 'live-tracking.php' ? 'active' : ''; ?>">
                    <i class="fas fa-map-marker-alt"></i> <span>Live Tracking</span>
                </a>
            </li>
            <li>
                <a href="<?php echo APP_URL; ?>/guardian/notifications.php" class="<?php echo $current_page == 'notifications.php' ? 'active' : ''; ?>">
                    <i class="fas fa-bell"></i> <span>Notifications</span>
                </a>
            </li>
            
        <?php elseif($user_role == 'police'): ?>
            <!-- Police Menu -->
            <li class="menu-title">POLICE COMMAND CENTER</li>
            <li>
                <a href="<?php echo APP_URL; ?>/police/dashboard.php" class="<?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
                    <i class="fas fa-tachometer-alt"></i> <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="<?php echo APP_URL; ?>/police/active-alerts.php" class="<?php echo $current_page == 'active-alerts.php' ? 'active' : ''; ?>">
                    <i class="fas fa-exclamation-triangle"></i> <span>Active SOS Alerts</span>
                </a>
            </li>
            <li>
                <a href="<?php echo APP_URL; ?>/police/location-tracking.php" class="<?php echo $current_page == 'location-tracking.php' ? 'active' : ''; ?>">
                    <i class="fas fa-map-marker-alt"></i> <span>Live Tracking</span>
                </a>
            </li>
            <li>
                <a href="<?php echo APP_URL; ?>/police/emergency-cases.php" class="<?php echo $current_page == 'emergency-cases.php' ? 'active' : ''; ?>">
                    <i class="fas fa-file-alt"></i> <span>Emergency Cases</span>
                </a>
            </li>
            <li>
                <a href="<?php echo APP_URL; ?>/police/response-status.php" class="<?php echo $current_page == 'response-status.php' ? 'active' : ''; ?>">
                    <i class="fas fa-chart-line"></i> <span>Response Status</span>
                </a>
            </li>
            <li>
                <a href="<?php echo APP_URL; ?>/police/resolved-cases.php" class="<?php echo $current_page == 'resolved-cases.php' ? 'active' : ''; ?>">
                    <i class="fas fa-check-circle"></i> <span>Resolved Cases</span>
                </a>
            </li>
            
        <?php elseif($user_role == 'admin'): ?>
            <!-- Admin Menu -->
            <li class="menu-title">ADMIN PANEL</li>
            <li>
                <a href="<?php echo APP_URL; ?>/admin/dashboard.php" class="<?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
                    <i class="fas fa-tachometer-alt"></i> <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="<?php echo APP_URL; ?>/admin/manage-users.php" class="<?php echo $current_page == 'manage-users.php' ? 'active' : ''; ?>">
                    <i class="fas fa-users"></i> <span>Manage Users</span>
                </a>
            </li>
            <li>
                <a href="<?php echo APP_URL; ?>/admin/manage-police.php" class="<?php echo $current_page == 'manage-police.php' ? 'active' : ''; ?>">
                    <i class="fas fa-user-shield"></i> <span>Manage Police</span>
                </a>
            </li>
            <li>
                <a href="<?php echo APP_URL; ?>/admin/incidents.php" class="<?php echo $current_page == 'incidents.php' ? 'active' : ''; ?>">
                    <i class="fas fa-file-alt"></i> <span>All Incidents</span>
                </a>
            </li>
            <li>
                <a href="<?php echo APP_URL; ?>/admin/reports.php" class="<?php echo $current_page == 'reports.php' ? 'active' : ''; ?>">
                    <i class="fas fa-chart-bar"></i> <span>Reports</span>
                </a>
            </li>
            <li>
                <a href="<?php echo APP_URL; ?>/admin/analytics.php" class="<?php echo $current_page == 'analytics.php' ? 'active' : ''; ?>">
                    <i class="fas fa-chart-line"></i> <span>Analytics</span>
                </a>
            </li>
            <li>
                <a href="<?php echo APP_URL; ?>/admin/unsafe-zones.php" class="<?php echo $current_page == 'unsafe-zones.php' ? 'active' : ''; ?>">
                    <i class="fas fa-exclamation-triangle"></i> <span>Unsafe Zones</span>
                </a>
            </li>
            <li>
                <a href="<?php echo APP_URL; ?>/admin/settings.php" class="<?php echo $current_page == 'settings.php' ? 'active' : ''; ?>">
                    <i class="fas fa-cog"></i> <span>System Settings</span>
                </a>
            </li>
        <?php endif; ?>
        
        <!-- Common Menu Items -->
        <li class="menu-divider"></li>
        
        <?php if(isLoggedIn()): ?>
            <li>
                <a href="<?php echo APP_URL; ?>/auth/logout.php" onclick="return confirmAction('Are you sure you want to logout?', function(){ window.location.href=this.href; }); return false;">
                    <i class="fas fa-sign-out-alt"></i> <span>Logout</span>
                </a>
            </li>
        <?php else: ?>
            <li>
                <a href="<?php echo APP_URL; ?>/auth/login.php">
                    <i class="fas fa-sign-in-alt"></i> <span>Login</span>
                </a>
            </li>
            <li>
                <a href="<?php echo APP_URL; ?>/auth/register.php">
                    <i class="fas fa-user-plus"></i> <span>Register</span>
                </a>
            </li>
        <?php endif; ?>
    </ul>
    
    <!-- Emergency Footer -->
    <div class="sidebar-footer">
        <i class="fas fa-phone-alt"></i> <span>Emergency: <?php echo WOMEN_HELPLINE; ?></span><br>
        <i class="fas fa-shield-alt"></i> <span>24/7 Support</span><br>
        <small>&copy; <?php echo date('Y'); ?> Women Safety App</small>
    </div>
</div>

<script>
// Sidebar toggle function
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.querySelector('.sidebar-overlay');
    const body = document.body;
    
    sidebar.classList.toggle('open');
    overlay.classList.toggle('show');
    body.classList.toggle('sidebar-open');
}

// Close sidebar on escape key
document.addEventListener('keydown', function(e) {
    if(e.key === 'Escape') {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.querySelector('.sidebar-overlay');
        if(sidebar.classList.contains('open')) {
            sidebar.classList.remove('open');
            overlay.classList.remove('show');
            document.body.classList.remove('sidebar-open');
        }
    }
});

// Handle window resize
let resizeTimer;
window.addEventListener('resize', function() {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(function() {
        if(window.innerWidth > 768) {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.querySelector('.sidebar-overlay');
            if(sidebar.classList.contains('open')) {
                sidebar.classList.remove('open');
                overlay.classList.remove('show');
                document.body.classList.remove('sidebar-open');
            }
        }
    }, 250);
});

// Confirm action function
function confirmAction(message, callback) {
    if(confirm(message)) {
        callback();
    }
    return false;
}

// Add active class based on current URL
document.addEventListener('DOMContentLoaded', function() {
    const currentUrl = window.location.pathname;
    const links = document.querySelectorAll('.sidebar-menu a');
    
    links.forEach(link => {
        const href = link.getAttribute('href');
        if(href && currentUrl.includes(href.replace('../', ''))) {
            link.classList.add('active');
        }
    });
});

// Collapsible sidebar feature (optional)
let isCollapsed = false;
function toggleCollapse() {
    const sidebar = document.getElementById('sidebar');
    isCollapsed = !isCollapsed;
    if(isCollapsed) {
        sidebar.classList.add('collapsed');
        localStorage.setItem('sidebar_collapsed', 'true');
    } else {
        sidebar.classList.remove('collapsed');
        localStorage.setItem('sidebar_collapsed', 'false');
    }
}

// Load sidebar state from localStorage
document.addEventListener('DOMContentLoaded', function() {
    const savedState = localStorage.getItem('sidebar_collapsed');
    if(savedState === 'true' && window.innerWidth > 768) {
        document.getElementById('sidebar').classList.add('collapsed');
        isCollapsed = true;
    }
});
</script>