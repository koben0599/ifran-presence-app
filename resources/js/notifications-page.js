class NotificationPageSystem {
    constructor() {
        this.init();
    }

    init() {
        this.setupEventListeners();
        this.updateNotificationCount(); // Initial count update
    }

    setupEventListeners() {
        // Mark a single notification as read
        document.querySelectorAll('.mark-read-btn').forEach(btn => {
            btn.addEventListener('click', () => this.markAsRead(btn.dataset.id));
        });

        // Mark all notifications as read
        const markAllReadBtn = document.getElementById('markAllRead');
        if (markAllReadBtn) {
            markAllReadBtn.addEventListener('click', () => this.markAllAsRead());
        }

        // Delete a notification
        document.querySelectorAll('.delete-notification-btn').forEach(btn => {
            btn.addEventListener('click', () => this.deleteNotification(btn.dataset.id));
        });
    }

    async markAsRead(notificationId) {
        try {
            const response = await fetch(`/notifications/${notificationId}/mark-read`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                }
            });
            const data = await response.json();
            if (data.success) {
                const notificationItem = document.querySelector(`.notification-item[data-id="${notificationId}"]`);
                if (notificationItem) {
                    notificationItem.classList.add('opacity-75');
                    const newBadge = notificationItem.querySelector('.bg-red-100');
                    if (newBadge) {
                        newBadge.remove();
                    }
                    this.updateNotificationCount();
                }
            }
        } catch (error) {
            console.error('Erreur lors du marquage comme lu:', error);
        }
    }

    async markAllAsRead() {
        try {
            const response = await fetch('/notifications/mark-all-read', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                }
            });
            const data = await response.json();
            if (data.success) {
                document.querySelectorAll('.notification-item').forEach(item => {
                    item.classList.add('opacity-75');
                    const newBadge = item.querySelector('.bg-red-100');
                    if (newBadge) {
                        newBadge.remove();
                    }
                });
                this.updateNotificationCount();
            }
        } catch (error) {
            console.error('Erreur lors du marquage de toutes les notifications:', error);
        }
    }

    async deleteNotification(notificationId) {
        if (!confirm('Êtes-vous sûr de vouloir supprimer cette notification ?')) {
            return;
        }

        try {
            const response = await fetch(`/notifications/${notificationId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                }
            });
            const data = await response.json();
            if (data.success) {
                const notificationItem = document.querySelector(`.notification-item[data-id="${notificationId}"]`);
                if (notificationItem) {
                    notificationItem.remove();
                    this.updateNotificationCount();
                    // Reload page if no notifications remain
                    if (document.querySelectorAll('.notification-item').length === 0) {
                        location.reload();
                    }
                }
            }
        } catch (error) {
            console.error('Erreur lors de la suppression:', error);
        }
    }

    async updateNotificationCount() {
        try {
            const response = await fetch('/notifications/unread-count');
            const data = await response.json();
            const badge = document.getElementById('notification-badge');
            if (badge) {
                if (data.count > 0) {
                    badge.textContent = data.count > 99 ? '99+' : data.count;
                    badge.classList.remove('hidden');
                } else {
                    badge.classList.add('hidden');
                }
            }
        } catch (error) {
            console.error('Erreur lors du chargement du compteur:', error);
        }
    }
}
