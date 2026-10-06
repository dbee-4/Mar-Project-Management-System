/* ========================================
   MAR SOLUTIONS
   Dashboard JavaScript
   ======================================== */

document.addEventListener('DOMContentLoaded', function () {
    initializeProgressBars();
    initializeDashboardRefresh();
});

/*
 * Set progress bar widths safely
 */
function initializeProgressBars() {
    const progressBars = document.querySelectorAll(
        '[data-progress]'
    );

    progressBars.forEach(function (bar) {
        let progress = parseFloat(
            bar.getAttribute('data-progress')
        );

        if (isNaN(progress)) {
            progress = 0;
        }

        progress = Math.max(0, Math.min(100, progress));

        bar.style.width = progress + '%';
    });
}

/*
 * Optional dashboard refresh button
 */
function initializeDashboardRefresh() {
    const refreshButton = document.getElementById(
        'dashboardRefresh'
    );

    if (!refreshButton) {
        return;
    }

    refreshButton.addEventListener('click', function () {
        window.location.reload();
    });
}