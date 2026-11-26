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
        <a href="<?= url('/dashboard') ?>" class="sidebar-brand text-decoration-none w-100">
            <div class="d-flex flex-column w-100">
                <div class="bg-white rounded-3 px-2 py-1 d-flex align-items-center justify-content-center shadow-sm" style="max-width: 100%;">
                    <img src="<?= asset('images/logo.jpg') ?>" alt="<?= htmlspecialchars(APP_NAME) ?>" class="img-fluid" style="max-height: 44px; width: auto; object-fit: contain;">
                </div>
                <span class="brand-subtitle mt-1 text-center">Project Management</span>
            </div>
        </a>
        <button type="button" class="btn-close btn-close-white d-lg-none" id="sidebarCloseBtn" aria-label="Close sidebar"></button>
    </div>

    <div class="sidebar-nav-container">
        <?php if (isTrainee()): ?>
            <!-- Trainee Restricted Workspace Navigation -->
            <div class="nav-section-label">TRAINEE WORKSPACE</div>
            <ul class="nav flex-column sidebar-nav">
                <li class="nav-item">
                    <a href="<?= url('/dashboard') ?>" class="nav-link <?= ($currentUri === '/' || $currentUri === '/dashboard') ? 'active' : '' ?>">
                        <i class="bi bi-grid-1x2-fill nav-icon"></i>
                        <span>My Workspace</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= url('/attendance/my') ?>" class="nav-link <?= str_starts_with($currentUri, '/attendance') ? 'active' : '' ?>">
                        <i class="bi bi-calendar-check nav-icon"></i>
                        <span>My Attendance</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= url('/bug-sheet') ?>" class="nav-link <?= str_starts_with($currentUri, '/bug-sheet') ? 'active' : '' ?>">
                        <i class="bi bi-bug-fill nav-icon text-danger"></i>
                        <span>QA &amp; Bug Sheet</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= url('/profile') ?>" class="nav-link <?= str_starts_with($currentUri, '/profile') ? 'active' : '' ?>">
                        <i class="bi bi-person-circle nav-icon"></i>
                        <span>Edit Profile</span>
                    </a>
                </li>
            </ul>
        <?php else: ?>
        <!-- Common Overview -->
        <div class="nav-section-label">OVERVIEW</div>
        <ul class="nav flex-column sidebar-nav">
            <li class="nav-item">
                <a href="<?= url('/dashboard') ?>" class="nav-link <?= ($currentUri === '/' || $currentUri === '/dashboard') ? 'active' : '' ?>">
                    <i class="bi bi-grid-1x2-fill nav-icon"></i>
                    <span><?= isTeamMember() ? 'My Workspace' : 'Dashboard' ?></span>
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= url('/attendance/my') ?>" class="nav-link <?= ($currentUri === '/attendance/my') ? 'active' : '' ?>">
                    <i class="bi bi-calendar-check nav-icon"></i>
                    <span>My Attendance</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= url('/bug-sheet') ?>" class="nav-link <?= str_starts_with($currentUri, '/bug-sheet') ? 'active' : '' ?>">
                    <i class="bi bi-bug-fill nav-icon text-danger"></i>
                    <span>QA &amp; Bug Sheet</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= url('/profile') ?>" class="nav-link <?= str_starts_with($currentUri, '/profile') ? 'active' : '' ?>">
                    <i class="bi bi-person-circle nav-icon"></i>
                    <span>Edit Profile</span>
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

            <div class="nav-section-label">FINANCE &amp; ADMIN</div>
            <ul class="nav flex-column sidebar-nav">
                <li class="nav-item">
                    <a href="<?= url('/accounting') ?>" class="nav-link <?= str_starts_with($currentUri, '/accounting') ? 'active' : '' ?>">
                        <i class="bi bi-cash-stack nav-icon text-success"></i>
                        <span>Accounting</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= url('/account-headers') ?>" class="nav-link <?= str_starts_with($currentUri, '/account-headers') ? 'active' : '' ?>">
                        <i class="bi bi-tags-fill nav-icon"></i>
                        <span>Account Headers</span>
                    </a>
                </li>
                <?php if (isAdmin()): ?>
                    <li class="nav-item">
                        <a href="<?= url('/attendance') ?>" class="nav-link <?= ($currentUri === '/attendance') ? 'active' : '' ?>">
                            <i class="bi bi-calendar2-check-fill nav-icon text-warning"></i>
                            <span>Attendance List</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= url('/users') ?>" class="nav-link <?= str_starts_with($currentUri, '/users') ? 'active' : '' ?>">
                            <i class="bi bi-person-lines-fill nav-icon"></i>
                            <span>Users &amp; Roles</span>
                        </a>
                    </li>
                <?php endif; ?>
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
        <?php endif; ?>
    </div>

    <div class="sidebar-user-footer">
        <div class="user-pill d-flex align-items-center">
            <?php if (!empty($user['profile_photo'])): ?>
                <img src="<?= htmlspecialchars(asset('uploads/profiles/' . $user['profile_photo'])) ?>" alt="Avatar" class="rounded-circle object-fit-cover me-2" style="width: 36px; height: 36px; flex-shrink: 0;">
            <?php else: ?>
                <div class="user-avatar-circle">
                    <?= strtoupper(substr($userName, 0, 1)) ?>
                </div>
            <?php endif; ?>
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