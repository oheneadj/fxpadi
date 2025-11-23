// Toggle Popup Modal
window.togglePopup = function (id) {
    const popup = document.getElementById(id);
    if (popup) {
        if (popup.classList.contains('hidden')) {
            popup.classList.remove('hidden');
            // Add animation classes
            const content = popup.querySelector('div'); // Assuming the first div is the content
            if (content) {
                content.classList.add('scale-100', 'opacity-100');
                content.classList.remove('scale-95', 'opacity-0');
            }
        } else {
            popup.classList.add('hidden');
        }
    }
};

// Show Toast Notification
window.showToast = function (message, type = 'success') {
    Toastify({
        text: message,
        duration: 3000,
        close: true,
        gravity: "top", // `top` or `bottom`
        position: "right", // `left`, `center` or `right`
        stopOnFocus: true, // Prevents dismissing of toast on hover
        style: {
            background: type === 'success' ? "#10B981" : "#EF4444",
            boxShadow: "0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05)",
            borderRadius: "0.5rem",
            padding: "0.75rem 1.5rem",
            fontWeight: "500",
        },
        onClick: function () { } // Callback after click
    }).showToast();
};

// Toggle Sidebar for Mobile
window.toggleSidebar = function () {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');

    if (sidebar && overlay) {
        sidebar.classList.toggle('-translate-x-full');
        overlay.classList.toggle('hidden');
    }
};

// Initialize sidebar toggle on page load
document.addEventListener('DOMContentLoaded', function () {
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', toggleSidebar);
    }

    if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', toggleSidebar);
    }

    // Load notifications on page load (only if notification drawer exists)
    const notificationDrawer = document.getElementById('notificationDrawer');
    if (notificationDrawer) {
        loadNotifications();
        updateUnreadCount();
    }
});

// Notification Functions
window.toggleNotificationDrawer = function () {
    const drawer = document.getElementById('notificationDrawer');
    const overlay = document.getElementById('notificationDrawerOverlay');

    if (drawer && overlay) {
        const isHidden = drawer.classList.contains('translate-x-full');

        if (isHidden) {
            drawer.classList.remove('hidden', 'translate-x-full');
            overlay.classList.remove('hidden');
            loadNotifications();
        } else {
            drawer.classList.add('translate-x-full');
            overlay.classList.add('hidden');
            setTimeout(() => drawer.classList.add('hidden'), 300);
        }
    }
};

window.loadNotifications = async function () {
    const listContainer = document.getElementById('notificationsList');
    const loadingEl = document.getElementById('notificationsLoading');
    const emptyEl = document.getElementById('notificationsEmpty');

    try {
        const response = await fetch('/notifications');
        const data = await response.json();

        loadingEl.classList.add('hidden');

        if (data.data && data.data.length > 0) {
            emptyEl.classList.add('hidden');
            renderNotifications(data.data);
        } else {
            emptyEl.classList.remove('hidden');
        }
    } catch (error) {
        console.error('Error loading notifications:', error);
        loadingEl.classList.add('hidden');
        emptyEl.classList.remove('hidden');
    }
};

window.renderNotifications = function (notifications) {
    const listContainer = document.getElementById('notificationsList');
    const template = document.getElementById('notificationTemplate');

    // Clear existing notifications
    const existingNotifications = listContainer.querySelectorAll('.notification-item');
    existingNotifications.forEach(el => el.remove());

    notifications.forEach(notification => {
        const clone = template.content.cloneNode(true);
        const item = clone.querySelector('.notification-item');

        item.dataset.id = notification.id;

        // Set icon based on type
        const iconEl = clone.querySelector('.notification-icon i');
        const iconContainer = clone.querySelector('.notification-icon > div');

        switch (notification.type) {
            case 'welcome':
                iconContainer.classList.add('bg-primary/10');
                iconEl.classList.add('fa-solid', 'fa-hand-wave', 'text-primary');
                break;
            case 'team':
                iconContainer.classList.add('bg-blue-100');
                iconEl.classList.add('fa-solid', 'fa-users', 'text-blue-600');
                break;
            case 'payment':
                iconContainer.classList.add('bg-green-100');
                iconEl.classList.add('fa-solid', 'fa-dollar-sign', 'text-green-600');
                break;
            default:
                iconContainer.classList.add('bg-gray-100');
                iconEl.classList.add('fa-solid', 'fa-bell', 'text-gray-600');
        }

        // Set content
        const data = typeof notification.data === 'string' ? JSON.parse(notification.data) : notification.data;
        clone.querySelector('.notification-title').textContent = data.title || 'Notification';
        clone.querySelector('.notification-message').textContent = data.message || '';
        clone.querySelector('.notification-time').textContent = formatTime(notification.created_at);

        // Show unread indicator
        if (!notification.read_at) {
            clone.querySelector('.notification-unread').classList.remove('hidden');
        }

        // Add click handler to mark as read
        item.addEventListener('click', () => markNotificationAsRead(notification.id));

        listContainer.appendChild(clone);
    });
};

window.updateUnreadCount = async function () {
    try {
        const response = await fetch('/notifications/unread');
        const data = await response.json();

        const badge = document.getElementById('notificationBadge');
        const badgeCount = document.getElementById('notificationBadgeCount');

        if (data.count > 0) {
            badge.classList.remove('hidden');
            if (data.count > 9) {
                badgeCount.textContent = '9+';
                badgeCount.classList.remove('hidden');
                badge.classList.add('hidden');
            } else if (data.count > 0) {
                badgeCount.textContent = data.count;
                badgeCount.classList.remove('hidden');
                badge.classList.add('hidden');
            }
        } else {
            badge.classList.add('hidden');
            badgeCount.classList.add('hidden');
        }
    } catch (error) {
        console.error('Error updating unread count:', error);
    }
};

window.markNotificationAsRead = async function (id) {
    try {
        await fetch(`/notifications/${id}/read`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json',
            },
        });

        // Update UI
        const item = document.querySelector(`[data-id="${id}"]`);
        if (item) {
            item.querySelector('.notification-unread').classList.add('hidden');
        }

        updateUnreadCount();
    } catch (error) {
        console.error('Error marking notification as read:', error);
    }
};

window.markAllNotificationsAsRead = async function () {
    try {
        await fetch('/notifications/read-all', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json',
            },
        });

        // Update UI
        document.querySelectorAll('.notification-unread').forEach(el => {
            el.classList.add('hidden');
        });

        updateUnreadCount();
        showToast('All notifications marked as read');
    } catch (error) {
        console.error('Error marking all as read:', error);
    }
};

window.deleteNotification = async function (button) {
    const item = button.closest('.notification-item');
    const id = item.dataset.id;

    try {
        await fetch(`/notifications/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json',
            },
        });

        item.remove();
        updateUnreadCount();

        // Check if list is empty
        const remaining = document.querySelectorAll('.notification-item').length;
        if (remaining === 0) {
            document.getElementById('notificationsEmpty').classList.remove('hidden');
        }
    } catch (error) {
        console.error('Error deleting notification:', error);
    }
};

window.formatTime = function (timestamp) {
    const date = new Date(timestamp);
    const now = new Date();
    const diff = now - date;
    const seconds = Math.floor(diff / 1000);
    const minutes = Math.floor(seconds / 60);
    const hours = Math.floor(minutes / 60);
    const days = Math.floor(hours / 24);

    if (days > 0) return `${days}d ago`;
    if (hours > 0) return `${hours}h ago`;
    if (minutes > 0) return `${minutes}m ago`;
    return 'Just now';
};

// Toggle Password Visibility
window.togglePassword = function (inputId) {
    const input = document.getElementById(inputId);
    const icon = document.getElementById(inputId + '_icon');

    if (input && icon) {
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
};
