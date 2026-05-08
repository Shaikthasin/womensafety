// Admin Panel Functions
$(document).ready(function() {
    // Load dashboard data
    if($('#adminDashboard').length) {
        loadDashboardStats();
        loadRecentActivity();
    }
    
    // User management
    $('#userSearch').on('keyup', function() {
        searchUsers($(this).val());
    });
    
    // Date range picker
    if($('#dateRange').length) {
        initDateRangePicker();
    }
    
    // Export data
    $('#exportData').on('click', function() {
        exportData();
    });
});

// Load Dashboard Statistics
function loadDashboardStats() {
    $.ajax({
        url: APP_URL + '/api/admin/stats.php',
        method: 'GET',
        success: function(response) {
            if(response.success) {
                updateStats(response.stats);
                renderCharts(response.stats);
            }
        }
    });
}

// Update Statistics Display
function updateStats(stats) {
    $('#totalUsers').text(stats.total_users);
    $('#totalSOS').text(stats.total_sos);
    $('#totalIncidents').text(stats.total_incidents);
    $('#activeAlerts').text(stats.active_alerts);
    $('#responseRate').text(stats.response_rate + '%');
    $('.trend-up').text('+' + stats.growth + '%');
}

// Render Charts
function renderCharts(stats) {
    // Users Chart
    const ctx = document.getElementById('usersChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: stats.monthly_labels,
            datasets: [{
                label: 'New Users',
                data: stats.monthly_users,
                borderColor: '#dc3545',
                backgroundColor: 'rgba(220,53,69,0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'top' },
                title: { display: true, text: 'User Growth' }
            }
        }
    });
    
    // SOS Alerts Chart
    const sosCtx = document.getElementById('sosChart').getContext('2d');
    new Chart(sosCtx, {
        type: 'bar',
        data: {
            labels: stats.weekly_labels,
            datasets: [{
                label: 'SOS Alerts',
                data: stats.weekly_sos,
                backgroundColor: '#ffc107',
                borderRadius: 5
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'top' }
            }
        }
    });
}

// Load Recent Activity
function loadRecentActivity() {
    $.ajax({
        url: APP_URL + '/api/admin/recent-activity.php',
        method: 'GET',
        success: function(response) {
            if(response.activities) {
                displayActivities(response.activities);
            }
        }
    });
}

// Display Activities
function displayActivities(activities) {
    const activityHtml = activities.map(activity => `
        <tr>
            <td>${formatDate(activity.created_at)}</td>
            <td>${activity.user_name}</td>
            <td><span class="badge bg-${getActivityColor(activity.type)}">${activity.type}</span></td>
            <td>${activity.message}</td>
            <td>${activity.ip_address}</td>
        </tr>
    `).join('');
    
    $('#activityTable tbody').html(activityHtml);
}

// Get Activity Color
function getActivityColor(type) {
    const colors = {
        'LOGIN': 'info',
        'SOS': 'danger',
        'REGISTER': 'success',
        'REPORT': 'warning',
        'UPDATE': 'primary'
    };
    return colors[type] || 'secondary';
}

// Search Users
function searchUsers(keyword) {
    $.ajax({
        url: APP_URL + '/api/admin/search-users.php',
        method: 'GET',
        data: { keyword: keyword },
        success: function(response) {
            if(response.users) {
                displayUsers(response.users);
            }
        }
    });
}

// Display Users
function displayUsers(users) {
    const userHtml = users.map(user => `
        <tr>
            <td>${user.id}</td>
            <td>${user.full_name}</td>
            <td>${user.email}</td>
            <td>${user.phone_number}</td>
            <td><span class="badge bg-${getRoleColor(user.user_role)}">${user.user_role}</span></td>
            <td>${user.is_active ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Inactive</span>'}</td>
            <td>
                <button onclick="editUser(${user.id})" class="btn btn-sm btn-primary">
                    <i class="fas fa-edit"></i>
                </button>
                <button onclick="toggleUserStatus(${user.id})" class="btn btn-sm btn-warning">
                    <i class="fas ${user.is_active ? 'fa-ban' : 'fa-check'}"></i>
                </button>
                <button onclick="deleteUser(${user.id})" class="btn btn-sm btn-danger">
                    <i class="fas fa-trash"></i>
                </button>
            </td>
        </tr>
    `).join('');
    
    $('#usersTable tbody').html(userHtml);
}

// Get Role Color
function getRoleColor(role) {
    const colors = {
        'admin': 'danger',
        'police': 'info',
        'guardian': 'warning',
        'user': 'success'
    };
    return colors[role] || 'secondary';
}

// Edit User
function editUser(userId) {
    $.ajax({
        url: APP_URL + '/api/admin/get-user.php',
        method: 'GET',
        data: { id: userId },
        success: function(response) {
            if(response.user) {
                showUserModal(response.user);
            }
        }
    });
}

// Show User Modal
function showUserModal(user) {
    const modal = `
        <div class="modal show" id="userModal">
            <div class="modal-content">
                <div class="modal-header">
                    <h5>Edit User</h5>
                    <button class="close" onclick="closeModal()">&times;</button>
                </div>
                <div class="modal-body">
                    <form id="editUserForm">
                        <input type="hidden" name="user_id" value="${user.id}">
                        <div class="form-group">
                            <label>Full Name</label>
                            <input type="text" name="full_name" class="form-control" value="${user.full_name}" required>
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" value="${user.email}" required>
                        </div>
                        <div class="form-group">
                            <label>Phone</label>
                            <input type="tel" name="phone" class="form-control" value="${user.phone_number}" required>
                        </div>
                        <div class="form-group">
                            <label>Role</label>
                            <select name="role" class="form-control">
                                <option value="user" ${user.user_role === 'user' ? 'selected' : ''}>User</option>
                                <option value="guardian" ${user.user_role === 'guardian' ? 'selected' : ''}>Guardian</option>
                                <option value="police" ${user.user_role === 'police' ? 'selected' : ''}>Police</option>
                                <option value="admin" ${user.user_role === 'admin' ? 'selected' : ''}>Admin</option>
                            </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" onclick="closeModal()">Cancel</button>
                    <button class="btn btn-primary" onclick="saveUser()">Save</button>
                </div>
            </div>
        </div>
    `;
    
    $('body').append(modal);
}

// Save User
function saveUser() {
    const formData = $('#editUserForm').serialize();
    
    $.ajax({
        url: APP_URL + '/api/admin/update-user.php',
        method: 'POST',
        data: formData,
        success: function(response) {
            if(response.success) {
                showToast('User updated successfully', 'success');
                closeModal();
                searchUsers($('#userSearch').val());
            }
        }
    });
}

// Toggle User Status
function toggleUserStatus(userId) {
    if(confirm('Are you sure you want to change user status?')) {
        $.ajax({
            url: APP_URL + '/api/admin/toggle-user.php',
            method: 'POST',
            data: { id: userId },
            success: function(response) {
                if(response.success) {
                    showToast('User status updated', 'success');
                    searchUsers($('#userSearch').val());
                }
            }
        });
    }
}

// Delete User
function deleteUser(userId) {
    if(confirm('Are you sure you want to delete this user? This action cannot be undone.')) {
        $.ajax({
            url: APP_URL + '/api/admin/delete-user.php',
            method: 'POST',
            data: { id: userId },
            success: function(response) {
                if(response.success) {
                    showToast('User deleted successfully', 'success');
                    searchUsers($('#userSearch').val());
                }
            }
        });
    }
}

// Export Data
function exportData() {
    const format = $('#exportFormat').val();
    const startDate = $('#startDate').val();
    const endDate = $('#endDate').val();
    
    window.location.href = `${APP_URL}/api/admin/export.php?format=${format}&start=${startDate}&end=${endDate}`;
}

// Generate Report
function generateReport() {
    const reportType = $('#reportType').val();
    const dateRange = $('#dateRange').val();
    
    showLoading();
    
    $.ajax({
        url: APP_URL + '/api/admin/generate-report.php',
        method: 'POST',
        data: {
            type: reportType,
            range: dateRange
        },
        success: function(response) {
            hideLoading();
            if(response.success) {
                window.open(response.file_url, '_blank');
                showToast('Report generated successfully', 'success');
            }
        }
    });
}