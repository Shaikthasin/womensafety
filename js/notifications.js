// Notification Functions
let notificationInterval = null;

$(document).ready(function() {
    // Start checking for notifications
    startNotificationChecker();
    
    // Mark notification as read
    $(document).on('click', '.mark-read', function() {
        const id = $(this).data('id');
        markAsRead(id);
    });
    
    // Mark all as read
    $('#markAllRead').on('click', function() {
        markAllAsRead();
    });
});

// Start Notification Checker
function startNotificationChecker() {
    getUnreadCount();
    notificationInterval = setInterval(() => {
        getUnreadCount();
        getRecentNotifications();
    }, 30000); // Check every 30 seconds
}

// Get Unread Count
function getUnreadCount() {
    $.ajax({
        url: APP_URL + '/api/get-unread-count.php',
        method: 'GET',
        success: function(response) {
            if(response.count > 0) {
                $('#notificationBadge').text(response.count).show();
                playNotificationSound();
            } else {
                $('#notificationBadge').hide();
            }
        }
    });
}

// Get Recent Notifications
function getRecentNotifications() {
    $.ajax({
        url: APP_URL + '/api/get-notifications.php',
        method: 'GET',
        success: function(response) {
            if(response.notifications) {
                displayNotifications(response.notifications);
            }
        }
    });
}

// Display Notifications
function displayNotifications(notifications) {
    const notificationList = notifications.map(notif => `
        <div class="notification-item ${notif.is_read ? '' : 'unread'}" data-id="${notif.id}">
            <div class="notification-icon">
                <i class="fas ${getNotificationIcon(notif.type)}"></i>
            </div>
            <div class="notification-content">
                <div class="notification-title">${notif.title}</div>
                <div class="notification-message">${notif.message}</div>
                <div class="notification-time">${timeAgo(notif.created_at)}</div>
            </div>
            ${!notif.is_read ? '<button class="mark-read" data-id="' + notif.id + '"><i class="fas fa-check"></i></button>' : ''}
        </div>
    `).join('');
    
    $('#notificationList').html(notificationList);
}

// Get Notification Icon
function getNotificationIcon(type) {
    switch(type) {
        case 'SOS': return 'fa-exclamation-triangle text-danger';
        case 'ALERT': return 'fa-bell text-warning';
        case 'REMINDER': return 'fa-clock text-info';
        default: return 'fa-info-circle text-primary';
    }
}

// Mark Notification as Read
function markAsRead(id) {
    $.ajax({
        url: APP_URL + '/api/mark-read.php',
        method: 'POST',
        data: { id: id },
        success: function() {
            $(`.notification-item[data-id="${id}"]`).removeClass('unread');
            $(`.notification-item[data-id="${id}"] .mark-read`).remove();
            getUnreadCount();
        }
    });
}

// Mark All as Read
function markAllAsRead() {
    $.ajax({
        url: APP_URL + '/api/mark-all-read.php',
        method: 'POST',
        success: function() {
            $('.notification-item').removeClass('unread');
            $('.mark-read').remove();
            getUnreadCount();
            showToast('All notifications marked as read', 'success');
        }
    });
}

// Show Browser Notification
function showBrowserNotification(title, body, icon) {
    if(Notification.permission === 'granted') {
        new Notification(title, {
            body: body,
            icon: icon || APP_URL + '/assets/images/logo.png'
        });
    } else if(Notification.permission !== 'denied') {
        Notification.requestPermission().then(permission => {
            if(permission === 'granted') {
                showBrowserNotification(title, body, icon);
            }
        });
    }
}

// Play Notification Sound
function playNotificationSound() {
    const audio = new Audio(APP_URL + '/assets/sounds/notification.mp3');
    audio.play().catch(e => console.log('Audio play failed'));
}

// Request Notification Permission
function requestNotificationPermission() {
    if(Notification.permission === 'default') {
        Notification.requestPermission();
    }
}

// Send Push Notification
function sendPushNotification(userId, title, message) {
    $.ajax({
        url: APP_URL + '/api/send-push.php',
        method: 'POST',
        data: {
            user_id: userId,
            title: title,
            message: message
        }
    });
}