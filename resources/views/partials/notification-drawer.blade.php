<!-- Notification Drawer -->
<div id="notificationDrawer"
    class="hidden fixed inset-y-0 right-0 w-full sm:w-96 bg-white shadow-2xl z-50 transform transition-transform duration-300 translate-x-full">
    <div class="h-full flex flex-col">
        <!-- Header -->
        <div class="p-6 border-b border-gray-200 flex items-center justify-between">
            <h2 class="text-lg font-bold text-gray-900">Notifications</h2>
            <button onclick="toggleNotificationDrawer()" class="text-gray-400 hover:text-gray-600">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
        </div>

        <!-- Actions -->
        <div class="px-6 py-3 border-b border-gray-100 flex items-center justify-between">
            <button onclick="markAllNotificationsAsRead()" class="text-sm text-primary font-medium hover:underline">
                Mark all as read
            </button>
            <span id="notificationCount" class="text-xs text-gray-500"></span>
        </div>

        <!-- Notifications List -->
        <div id="notificationsList" class="flex-1 overflow-y-auto">
            <!-- Notifications will be loaded here dynamically -->
            <div id="notificationsLoading" class="flex items-center justify-center h-full">
                <div class="text-center">
                    <i class="fa-solid fa-spinner fa-spin text-3xl text-gray-400 mb-3"></i>
                    <p class="text-sm text-gray-500">Loading notifications...</p>
                </div>
            </div>

            <!-- Empty State -->
            <div id="notificationsEmpty" class="hidden flex items-center justify-center h-full">
                <div class="text-center px-6">
                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fa-regular fa-bell text-2xl text-gray-400"></i>
                    </div>
                    <h3 class="text-sm font-semibold text-gray-900 mb-1">No notifications</h3>
                    <p class="text-xs text-gray-500">You're all caught up!</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Notification Drawer Overlay -->
<div id="notificationDrawerOverlay" class="hidden fixed inset-0 bg-gray-900/50 z-40"
    onclick="toggleNotificationDrawer()"></div>

<!-- Notification Template (Hidden) -->
<template id="notificationTemplate">
    <div class="notification-item p-4 border-b border-gray-100 hover:bg-gray-50 transition-colors cursor-pointer"
        data-id="">
        <div class="flex gap-3">
            <div class="notification-icon flex-shrink-0">
                <div class="w-10 h-10 rounded-full flex items-center justify-center">
                    <i class="text-lg"></i>
                </div>
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex items-start justify-between gap-2 mb-1">
                    <h4 class="notification-title text-sm font-semibold text-gray-900"></h4>
                    <button class="delete-notification text-gray-400 hover:text-red-500 flex-shrink-0"
                        onclick="event.stopPropagation(); deleteNotification(this)">
                        <i class="fa-solid fa-trash text-xs"></i>
                    </button>
                </div>
                <p class="notification-message text-sm text-gray-600 mb-2"></p>
                <div class="flex items-center justify-between">
                    <span class="notification-time text-xs text-gray-400"></span>
                    <span class="notification-unread hidden">
                        <span class="w-2 h-2 bg-primary rounded-full inline-block"></span>
                    </span>
                </div>
            </div>
        </div>
    </div>
</template>