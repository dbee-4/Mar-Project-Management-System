/**
 * MAR Solutions - Main Application JS
 */

document.addEventListener('DOMContentLoaded', function () {
    initializeSidebar();
    initializeAlerts();
    initializeTooltips();
});

function initializeSidebar() {
    const toggleButton = document.getElementById('sidebarToggle');
    const closeButton = document.getElementById('sidebarCloseBtn');
    const sidebar = document.getElementById('sidebar');
    const backdrop = document.getElementById('sidebarBackdrop');

    if (!sidebar) return;

    function isMobile() {
        return window.innerWidth < 992;
    }

    function toggleSidebar() {
        if (isMobile()) {
            if (sidebar.classList.contains('show')) {
                sidebar.classList.remove('show');
                if (backdrop) backdrop.classList.remove('show');
            } else {
                sidebar.classList.add('show');
                if (backdrop) backdrop.classList.add('show');
            }
        } else {
            document.body.classList.toggle('sidebar-collapsed');
        }
    }

    if (toggleButton) {
        toggleButton.addEventListener('click', function (e) {
            e.stopPropagation();
            toggleSidebar();
        });
    }

    if (closeButton) {
        closeButton.addEventListener('click', function () {
            sidebar.classList.remove('show');
            if (backdrop) backdrop.classList.remove('show');
        });
    }

    if (backdrop) {
        backdrop.addEventListener('click', function () {
            sidebar.classList.remove('show');
            backdrop.classList.remove('show');
        });
    }
}

function initializeAlerts() {
    const alerts = document.querySelectorAll('.alert-success, .alert-info');
    alerts.forEach(function (alert) {
        setTimeout(function () {
            alert.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-10px)';
            setTimeout(function () {
                alert.remove();
            }, 400);
        }, 5000);
    });
}

function initializeTooltips() {
    if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    }
}