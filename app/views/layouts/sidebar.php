<?php
$currentUri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$basePath = getBaseUrl();
if ($basePath !== '' && str_starts_with($currentUri, $basePath)) {
    $currentUri = substr($currentUri, strlen($basePath));
}
$currentUri = '/' . trim($currentUri, '/');
$user = Auth::user();
$userName = $user['name'] ?? 'Administrator';
$userRole = $user['role'] ?? 'TEAM_MEMBER';
$userId = (int) ($user['id'] ?? 0);
?>
<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand-wrapper">
        <a href="<?= url('/dashboard') ?>" class="sidebar-brand text-decoration-none">
            <div class="brand-icon-box">
                <i class="bi bi-layers-half"></i>
            </div>
            <div class="brand-text">
                <span class="brand-title"><?= htmlspecialchars(APP_NAME) ?></span>
                <span class="brand-subtitle">Project Management</span>
            </div>
        </a>
        <button type="button" class="btn-close btn-close-white d-lg-none" id="sidebarCloseBtn" aria-label="Close sidebar"></button>
    </div>

    <div class="sidebar-nav-container">
        <!-- Common Overview -->
        <div class="nav-section-label">OVERVIEW</div>
        <ul class="nav flex-column sidebar-nav">
            <li class="nav-item">
                <a href="<?= url('/dashboard') ?>" class="nav-link <?= ($currentUri === '/' || $currentUri === '/dashboard') ? 'active' : '' ?>">
                    <i class="bi bi-grid-1x2-fill nav-icon"></i>
                    <span><?= isTeamMember() ? 'My Workspace' : 'Dashboard' ?></span>
                </a>
            </li>
        </ul>

        <?php if (isManager()): ?>
            <!-- Admin / Project Manager Navigation -->
            <div class="nav-section-label">PORTFOLIO</div>
            <ul class="nav flex-column sidebar-nav">
                <?php if (isAdmin()): ?>
                    <li class="nav-item">
                        <a href="<?= url('/clients') ?>" class="nav-link <?= str_starts_with($currentUri, '/clients') ? 'active' : '' ?>">
                            <i class="bi bi-buildings-fill nav-icon"></i>
                            <span>Clients</span>
                        </a>
                    </li>
                <?php endif; ?>
                <li class="nav-item">
                    <a href="<?= url('/projects') ?>" class="nav-link <?= str_starts_with($currentUri, '/projects') ? 'active' : '' ?>">
                        <i class="bi bi-kanban-fill nav-icon"></i>
                        <span>Projects</span>
                    </a>
                </li>
            </ul>

            <div class="nav-section-label">EXECUTION</div>
            <ul class="nav flex-column sidebar-nav">
                <li class="nav-item">
                    <a href="<?= url('/project-people') ?>" class="nav-link <?= str_starts_with($currentUri, '/project-people') ? 'active' : '' ?>">
                        <i class="bi bi-people-fill nav-icon"></i>
                        <span>Project People</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= url('/modules') ?>" class="nav-link <?= str_starts_with($currentUri, '/modules') ? 'active' : '' ?>">
                        <i class="bi bi-boxes nav-icon"></i>
                        <span>Modules</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= url('/module-assignments') ?>" class="nav-link <?= str_starts_with($currentUri, '/module-assignments') ? 'active' : '' ?>">
                        <i class="bi bi-person-check-fill nav-icon"></i>
                        <span>Assignments</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= url('/tasks') ?>" class="nav-link <?= str_starts_with($currentUri, '/tasks') ? 'active' : '' ?>">
                        <i class="bi bi-check2-square nav-icon"></i>
                        <span>Tasks Pipeline</span>
                    </a>
                </li>
            </ul>

            <div class="nav-section-label">TRACKING & ASSETS</div>
            <ul class="nav flex-column sidebar-nav">
                <li class="nav-item">
                    <a href="<?= url('/daily-work-reports/sheet') ?>" class="nav-link <?= str_starts_with($currentUri, '/daily-work-reports/sheet') ? 'active' : '' ?>">
                        <i class="bi bi-file-earmark-spreadsheet-fill nav-icon text-success"></i>
                        <span>Daily Work Sheet</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= url('/daily-work-reports') ?>" class="nav-link <?= ($currentUri === '/daily-work-reports') ? 'active' : '' ?>">
                        <i class="bi bi-clock-history nav-icon"></i>
                        <span>Daily Work Logs</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= url('/documents') ?>" class="nav-link <?= str_starts_with($currentUri, '/documents') ? 'active' : '' ?>">
                        <i class="bi bi-folder2-open nav-icon"></i>
                        <span>Documents</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= url('/reports') ?>" class="nav-link <?= str_starts_with($currentUri, '/reports') ? 'active' : '' ?>">
                        <i class="bi bi-graph-up-arrow nav-icon"></i>
                        <span>Reports & Audits</span>
                    </a>
                </li>
            </ul>
        <?php else: ?>
            <!-- Team Member Focused Navigation -->
            <div class="nav-section-label">MY WORKSPACE</div>
            <ul class="nav flex-column sidebar-nav">
                <li class="nav-item">
                    <a href="<?= url('/daily-work-reports/sheet') ?>" class="nav-link <?= str_starts_with($currentUri, '/daily-work-reports/sheet') ? 'active' : '' ?>">
                        <i class="bi bi-file-earmark-spreadsheet-fill nav-icon text-success"></i>
                        <span>Daily Work Sheet</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= url('/tasks') ?>" class="nav-link <?= str_starts_with($currentUri, '/tasks') ? 'active' : '' ?>">
                        <i class="bi bi-check2-square nav-icon"></i>
                        <span>My Assigned Tasks</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= url('/projects') ?>" class="nav-link <?= str_starts_with($currentUri, '/projects') ? 'active' : '' ?>">
                        <i class="bi bi-kanban-fill nav-icon"></i>
                        <span>My Projects</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= url('/modules') ?>" class="nav-link <?= str_starts_with($currentUri, '/modules') ? 'active' : '' ?>">
                        <i class="bi bi-boxes nav-icon"></i>
                        <span>My Modules</span>
                    </a>
                </li>
            </ul>

            <div class="nav-section-label">DAILY LOGS & FILES</div>
            <ul class="nav flex-column sidebar-nav">
                <li class="nav-item">
                    <a href="<?= url('/daily-work-reports') ?>" class="nav-link <?= ($currentUri === '/daily-work-reports') ? 'active' : '' ?>">
                        <i class="bi bi-clock-history nav-icon"></i>
                        <span>My Work Reports</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= url('/documents') ?>" class="nav-link <?= str_starts_with($currentUri, '/documents') ? 'active' : '' ?>">
                        <i class="bi bi-folder2-open nav-icon"></i>
                        <span>Project Files</span>
                    </a>
                </li>
                <?php if ($userId > 0): ?>
                    <li class="nav-item">
                        <a href="<?= url('/reports/member?id=' . $userId) ?>" class="nav-link <?= ($currentUri === '/reports/member') ? 'active' : '' ?>">
                            <i class="bi bi-person-badge-fill nav-icon"></i>
                            <span>My Performance</span>
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        <?php endif; ?>
    </div>

    <div class="sidebar-user-footer">
        <div class="user-pill d-flex align-items-center">
            <div class="user-avatar-circle">
                <?= strtoupper(substr($userName, 0, 1)) ?>
            </div>
            <div class="user-pill-info text-truncate">
                <div class="user-pill-name text-truncate"><?= htmlspecialchars($userName) ?></div>
                <div class="user-pill-role badge bg-primary-subtle text-primary"><?= htmlspecialchars(str_replace('_', ' ', $userRole)) ?></div>
            </div>
            <a href="<?= url('/logout') ?>" class="btn-logout-icon ms-auto text-decoration-none" title="Log out">
                <i class="bi bi-box-arrow-right"></i>
            </a>
        </div>
    </div>
</aside>
<div class="sidebar-backdrop" id="sidebarBackdrop"></div>