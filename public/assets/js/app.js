/* ========================================
   MAR SOLUTIONS
   Main Application JavaScript
   ======================================== */

document.addEventListener('DOMContentLoaded', function () {
    initializeSidebar();
    initializeAlerts();
    initializeDeleteConfirmation();
});

/*
 * Sidebar toggle
 */
function initializeSidebar() {
    const toggleButton = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');

    if (!toggleButton || !sidebar) {
        return;
    }

    toggleButton.addEventListener('click', function () {
        sidebar.classList.toggle('open');
    });

    /*
     * Close sidebar when clicking outside on small screens
     */
    document.addEventListener('click', function (event) {
        if (window.innerWidth > 900) {
            return;
        }

        if (
            !sidebar.contains(event.target) &&
            !toggleButton.contains(event.target)
        ) {
            sidebar.classList.remove('open');
        }
    });
}

/*
 * Automatically hide success/info alerts
 */
function initializeAlerts() {
    const alerts = document.querySelectorAll(
        '.alert-success, .alert-info'
    );

    alerts.forEach(function (alert) {
        setTimeout(function () {
            alert.style.transition = 'opacity 0.3s ease';
            alert.style.opacity = '0';

            setTimeout(function () {
                alert.remove();
            }, 300);
        }, 4000);
    });
}

/*
 * Confirmation for delete forms
 */
function initializeDeleteConfirmation() {
    const deleteForms = document.querySelectorAll(
        'form[data-confirm-delete]'
    );

    deleteForms.forEach(function (form) {
        form.addEventListener('submit', function (event) {
            const message =
                form.getAttribute('data-confirm-delete') ||
                'Are you sure you want to delete this record?';

            if (!window.confirm(message)) {
                event.preventDefault();
            }
        });
    });
}

/*
 * Generic confirmation helper
 */
function confirmAction(message) {
    return window.confirm(
        message || 'Are you sure you want to continue?'
    );
}