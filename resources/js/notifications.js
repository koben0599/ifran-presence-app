class NotificationUtils {
    static async fetchWithCsrf(url, method = 'GET', body = null) {
        const headers = {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
        };
        const options = { method, headers };
        if (body) options.body = JSON.stringify(body);
        return fetch(url, options).then(response => response.json());
    }

    static getNotificationIcon(type) {
        const icons = {
            'info': 'fas fa-info-circle',
            'warning': 'fas fa-exclamation-triangle',
            'danger': 'fas fa-times-circle',
            'success': 'fas fa-check-circle',
            'system': 'fas fa-cog',
            'alerte': 'fas fa-exclamation',
            'seance': 'fas fa-calendar',
            'presence': 'fas fa-user-check'
        };
        return icons[type] || 'fas fa-bell';
    }

    static getNotificationColor(type) {
        const colors = {
            'info': 'text-blue-500',
            'warning': 'text-yellow-500',
            'danger': 'text-red-500',
            'success': 'text-green-500',
            'system': 'text-gray-500',
            'alerte': 'text-orange-500',
            'seance': 'text-purple-500',
            'presence': 'text-indigo-500'
        };
        return colors[type] || 'text-gray-500';
    }

    static getToastClasses(type) {
        const classes = {
            'info': 'bg-blue-50 border border-blue-200 text-blue-800',
            'warning': 'bg-yellow-50 border border-yellow-200 text-yellow-800',
            'danger': 'bg-red-50 border border-red-200 text-red-800',
            'success': 'bg-green-50 border border-green-200 text-green-800'
        };
        return classes[type] || classes['info'];
    }

    static getToastIcon(type) {
        const icons = {
            'info': 'fas fa-info-circle',
            'warning': 'fas fa-exclamation-triangle',
            'danger': 'fas fa-times-circle',
            'success': 'fas fa-check-circle'
        };
        return icons[type] || icons['info'];
    }

    static formatDate(dateString) {
        const date = new Date(dateString);
        const now = new Date();
        const diffInMinutes = Math.floor((now - date) / (1000 * 60));

        if (diffInMinutes < 1) {
            return 'À l\'instant';
        } else if (diffInMinutes < 60) {
            return `Il y a ${diffInMinutes} min`;
        } else if (diffInMinutes < 1440) {
            const hours = Math.floor(diffInMinutes / 60);
            return `Il y a ${hours}h`;
        } else {
            const days = Math.floor(diffInMinutes / 1440);
            return `Il y a ${days}j`;
        }
    }
}

// Notification Dropdown System
class NotificationSystem {
    constructor() {
        this.unreadCount = 0;
        this.notifications = [];
        this.isDropdownOpen = false;
        this.init();
    }

    init() {
        this.loadUnreadCount();
        this.setupEventListeners();
        this.startPolling();
    }

    setupEventListeners() {
        const notificationBtn = document.getElementById('notification-btn');
        if (notificationBtn) {
            notificationBtn.addEventListener('click', () => this.toggleDropdown());
        }

        document.addEventListener('click', (e) => {
            const dropdown = document.getElementById('notifications-dropdown');
            const btn = document.getElementById('notification-btn');
            if (dropdown && !dropdown.contains(e.target) && !btn.contains(e.target)) {
                this.closeDropdown();
            }
        });

        const markAllReadBtn = document.getElementById('mark-all-read');
        if (markAllReadBtn) {
            markAllReadBtn.addEventListener('click', () => this.markAllAsRead());
        }
    }

    async loadUnreadCount() {
        try {
            const data = await NotificationUtils.fetchWithCsrf('/notifications/unread-count');
            this.unreadCount = data.count || 0;
            this.updateBadge();
        } catch (error) {
            console.error('Erreur lors du chargement du compteur:', error);
        }
    }

    async loadNotifications() {
        try {
            const data = await NotificationUtils.fetchWithCsrf('/notifications');
            this.notifications = data.notifications || [];
            this.renderNotifications();
        } catch (error) {
            console.error('Erreur lors du chargement des notifications:', error);
        }
    }

    renderNotifications() {
        const container = document.getElementById('notifications-list');
        if (!container) return;

        if (this.notifications.length === 0) {
            container.innerHTML = `
                <div class="p-4 text-center text-gray-500">
                    <i class="fas fa-bell-slash text-2xl mb-2"></i>
                    <p>Aucune notification</p>
                </div>
            `;
            return;
        }

        container.innerHTML = this.notifications.map(notification => `
            <div class="p-4 hover:bg-gray-50 transition-colors border-b border-gray-100 ${notification.lu ? 'opacity-75' : ''}"
                 data-id="${notification.id}">
                <div class="flex items-start space-x-3">
                    <div class="flex-shrink-0">
                        <i class="${NotificationUtils.getNotificationIcon(notification.type)} text-lg ${NotificationUtils.getNotificationColor(notification.type)}"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h4 class="text-sm font-medium text-gray-900">
                            ${notification.titre}
                        </h4>
                        <p class="text-sm text-gray-600 mt-1">
                            ${notification.message}
                        </p>
                        <div class="flex items-center mt-2 space-x-4">
                            <span class="text-xs text-gray-500">
                                <i class="far fa-clock mr-1"></i>
                                ${NotificationUtils.formatDate(notification.created_at)}
                            </span>
                            ${notification.action_url ? `
                                <a href="${notification.action_url}" class="text-xs text-blue-600 hover:text-blue-800 font-medium">
                                    ${notification.action_text || 'Voir plus'}
                                    <i class="fas fa-arrow-right ml-1"></i>
                                </a>
                            ` : ''}
                        </div>
                    </div>
                    <div class="flex items-center space-x-2">
                        ${!notification.lu ? `
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                Nouveau
                            </span>
                        ` : ''}
                        <button onclick="notificationSystem.markAsRead('${notification.id}')"
                                class="text-gray-400 hover:text-gray-600" title="Marquer comme lu">
                            <i class="fas fa-check"></i>
                        </button>
                        <button onclick="notificationSystem.deleteNotification('${notification.id}')"
                                class="text-gray-400 hover:text-red-600" title="Supprimer">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        `).join('');
    }

    async markAsRead(notificationId) {
        try {
            const data = await NotificationUtils.fetchWithCsrf(`/notifications/${notificationId}/mark-read`, 'POST');
            if (data.success) {
                const notification = this.notifications.find(n => n.id === notificationId);
                if (notification) {
                    notification.lu = true;
                    this.renderNotifications();
                    this.loadUnreadCount();
                }
            }
        } catch (error) {
            console.error('Erreur lors du marquage comme lu:', error);
        }
    }

    async markAllAsRead() {
        try {
            const data = await NotificationUtils.fetchWithCsrf('/notifications/mark-all-read', 'POST');
            if (data.success) {
                this.notifications.forEach(notification => {
                    notification.lu = true;
                });
                this.renderNotifications();
                this.unreadCount = 0;
                this.updateBadge();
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
            const data = await NotificationUtils.fetchWithCsrf(`/notifications/${notificationId}`, 'DELETE');
            if (data.success) {
                const index = this.notifications.findIndex(n => n.id === notificationId);
                if (index > -1) {
                    this.notifications.splice(index, 1);
                    this.renderNotifications();
                    this.loadUnreadCount();
                }
            }
        } catch (error) {
            console.error('Erreur lors de la suppression:', error);
        }
    }

    toggleDropdown() {
        if (this.isDropdownOpen) {
            this.closeDropdown();
        } else {
            this.openDropdown();
        }
    }

    openDropdown() {
        const dropdown = document.getElementById('notifications-dropdown');
        if (dropdown) {
            dropdown.classList.remove('hidden');
            this.isDropdownOpen = true;
            this.loadNotifications();
        }
    }

    closeDropdown() {
        const dropdown = document.getElementById('notifications-dropdown');
        if (dropdown) {
            dropdown.classList.add('hidden');
            this.isDropdownOpen = false;
        }
    }

    updateBadge() {
        const badge = document.getElementById('notification-badge');
        if (badge) {
            if (this.unreadCount > 0) {
                badge.textContent = this.unreadCount > 99 ? '99+' : this.unreadCount;
                badge.classList.remove('hidden');
            } else {
                badge.classList.add('hidden');
            }
        }
    }

    showToast(message, type = 'info') {
        const toast = document.createElement('div');
        toast.className = `p-4 rounded-lg shadow-lg ${NotificationUtils.getToastClasses(type)}`;
        toast.innerHTML = `
            <div class="flex items-center">
                <i class="${NotificationUtils.getToastIcon(type)} mr-3"></i>
                <span>${message}</span>
                <button onclick="this.parentElement.parentElement.remove()" class="ml-auto text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        `;

        const container = document.getElementById('notifications-toast');
        if (container) {
            container.appendChild(toast);
            setTimeout(() => {
                if (toast.parentElement) {
                    toast.remove();
                }
            }, 5000);
        }
    }

    startPolling() {
        setInterval(() => {
            this.loadUnreadCount();
        }, 30000); // Check every 30 seconds
    }
}

// Initialize Notification System
let notificationSystem;
document.addEventListener('DOMContentLoaded', function() {
    notificationSystem = new NotificationSystem();
});

// Global function to show toasts
function showNotificationToast(message, type = 'info') {
    if (notificationSystem) {
        notificationSystem.showToast(message, type);
    }
}
document.addEventListener('DOMContentLoaded', function() {
    console.log('presence.js chargé');

    // Vérifier les éléments clés
    const presenceForm = document.getElementById('presenceForm');
    console.log('presenceForm trouvé:', presenceForm ? 'oui' : 'non');

    const masterCheckbox = document.getElementById('masterCheckbox');
    console.log('masterCheckbox trouvé:', masterCheckbox ? 'oui' : 'non');

    const studentCheckboxes = document.querySelectorAll('.student-checkbox');
    console.log('studentCheckboxes trouvés:', studentCheckboxes.length);

    const studentRows = document.querySelectorAll('.student-row');
    console.log('studentRows trouvés:', studentRows.length);

    const submitBtn = document.getElementById('submitBtn');
    console.log('submitBtn trouvé:', submitBtn ? 'oui' : 'non');

    const submitText = document.getElementById('submitText');
    console.log('submitText trouvé:', submitText ? 'oui' : 'non');

    const spinner = document.getElementById('spinner');
    console.log('spinner trouvé:', spinner ? 'oui' : 'non');

    const selectAllBtn = document.getElementById('selectAll');
    console.log('selectAllBtn trouvé:', selectAllBtn ? 'oui' : 'non');

    const deselectAllBtn = document.getElementById('deselectAll');
    console.log('deselectAllBtn trouvé:', deselectAllBtn ? 'oui' : 'non');

    const quickButtons = document.querySelectorAll('.quick-present, .quick-retard, .quick-absent');
    console.log('Boutons d\'action rapide trouvés:', quickButtons.length);

    // Gestion de la case principale
    if (masterCheckbox) {
        masterCheckbox.addEventListener('change', function() {
            console.log('masterCheckbox changé:', this.checked);
            studentCheckboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
                if (this.checked) {
                    const id = checkbox.getAttribute('data-student-id');
                    console.log('Mise à jour select pour étudiant:', id);
                    const select = document.querySelector(`select[name="presences[${id}]"]`);
                    if (select) {
                        select.value = 'present';
                        console.log(`Statut mis à jour pour ${id}: present`);
                    } else {
                        console.error(`Select non trouvé pour étudiant ${id}`);
                    }
                }
            });
        });
    }

    // Gestion de "Tout sélectionner"
    if (selectAllBtn) {
        selectAllBtn.addEventListener('click', function() {
            console.log('Clic sur Tout sélectionner');
            studentCheckboxes.forEach(checkbox => {
                checkbox.checked = true;
                const id = checkbox.getAttribute('data-student-id');
                console.log('Mise à jour select pour étudiant:', id);
                const select = document.querySelector(`select[name="presences[${id}]"]`);
                if (select) {
                    select.value = 'present';
                    console.log(`Statut mis à jour pour ${id}: present`);
                } else {
                    console.error(`Select non trouvé pour étudiant ${id}`);
                }
            });
            masterCheckbox.checked = true;
        });
    }

    // Gestion de "Tout désélectionner"
    if (deselectAllBtn) {
        deselectAllBtn.addEventListener('click', function() {
            console.log('Clic sur Tout désélectionner');
            studentCheckboxes.forEach(checkbox => {
                checkbox.checked = false;
            });
            masterCheckbox.checked = false;
        });
    }

    // Gestion des actions rapides
    quickButtons.forEach(button => {
        button.addEventListener('click', function() {
            const studentId = this.getAttribute('data-student-id');
            console.log('Clic sur bouton:', this.classList.toString(), 'pour étudiant:', studentId);
            const select = document.querySelector(`select[name="presences[${studentId}]"]`);
            if (select) {
                if (this.classList.contains('quick-present')) {
                    select.value = 'present';
                    select.classList.add('ring-2', 'ring-green-400');
                    console.log(`Statut mis à jour pour ${studentId}: present`);
                } else if (this.classList.contains('quick-retard')) {
                    select.value = 'retard';
                    select.classList.add('ring-2', 'ring-yellow-400');
                    console.log(`Statut mis à jour pour ${studentId}: retard`);
                } else if (this.classList.contains('quick-absent')) {
                    select.value = 'absent';
                    select.classList.add('ring-2', 'ring-red-400');
                    console.log(`Statut mis à jour pour ${studentId}: absent`);
                }
                setTimeout(() => select.classList.remove('ring-2', 'ring-green-400', 'ring-yellow-400', 'ring-red-400'), 500);
            } else {
                console.error(`Select non trouvé pour étudiant ${studentId}`);
            }
        });
    });

    // Gestion des cases individuelles
    studentCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            console.log('Checkbox changé pour étudiant:', this.getAttribute('data-student-id'));
            const allChecked = Array.from(studentCheckboxes).every(cb => cb.checked);
            const someChecked = Array.from(studentCheckboxes).some(cb => cb.checked);
            masterCheckbox.checked = allChecked;
            masterCheckbox.indeterminate = someChecked && !allChecked;
        });
    });

    // Gestion des surlignages des lignes
    studentCheckboxes.forEach((checkbox, idx) => {
        checkbox.addEventListener('change', function() {
            console.log('Surlignage ligne pour étudiant:', this.getAttribute('data-student-id'));
            if (this.checked) {
                studentRows[idx].classList.add('bg-blue-100');
            } else {
                studentRows[idx].classList.remove('bg-blue-100');
            }
        });
    });

    // Gestion de la soumission du formulaire
    if (presenceForm) {
        presenceForm.addEventListener('submit', function(e) {
            e.preventDefault();
            console.log('Soumission du formulaire');
            submitBtn.disabled = true;
            submitText.textContent = 'Enregistrement...';
            spinner.classList.remove('hidden');

            fetch(presenceForm.action, {
                method: 'POST',
                body: new FormData(presenceForm),
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                console.log('Réponse AJAX:', response.status);
                return response.json();
            })
            .then(data => {
                console.log('Données JSON:', data);
                if (data.success) {
                    window.location.href = '/enseignant';
                } else {
                    alert('Erreur lors de l\'enregistrement : ' + (data.message || 'Erreur inconnue'));
                }
            })
            .catch(error => {
                console.error('Erreur AJAX:', error);
                alert('Une erreur est survenue.');
            })
            .finally(() => {
                submitBtn.disabled = false;
                submitText.textContent = 'Enregistrer les présences';
                spinner.classList.add('hidden');
            });
        });
    }
});
