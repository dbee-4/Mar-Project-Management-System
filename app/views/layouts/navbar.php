<?php
$user = Auth::user();
$userName = $user['name'] ?? 'Administrator';
$userEmail = $user['email'] ?? 'admin@gmail.com';
$userRole = $user['role'] ?? 'ADMIN';
?>
<header class="top-navbar sticky-top">
    <div class="navbar-container d-flex align-items-center justify-content-between px-3 px-lg-4 py-2">
        <div class="d-flex align-items-center gap-3">
            <button type="button" class="btn btn-light btn-sm sidebar-toggle-btn border shadow-sm" id="sidebarToggle" aria-label="Toggle Navigation">
                <i class="bi bi-list fs-5"></i>
            </button>
            <div class="d-none d-md-flex align-items-center gap-2 text-muted small">
                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2 py-1">
                    <i class="bi bi-circle-fill fs-8 me-1"></i> Connected
                </span>
                <span class="text-secondary">•</span>
                <span class="fw-semibold text-dark"><?= htmlspecialchars(APP_NAME) ?></span>
            </div>
        </div>

        <div class="d-flex align-items-center gap-2 gap-md-3">
            <!-- Quick Add Action Dropdown -->
            <div class="dropdown">
                <button class="btn btn-primary btn-sm dropdown-toggle rounded-pill px-3 d-flex align-items-center gap-1 shadow-sm" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-plus-lg"></i>
                    <span class="d-none d-sm-inline ms-1">New Entry</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 py-2">
                    <li><h6 class="dropdown-header text-uppercase fs-7 text-muted">Quick Actions</h6></li>
                    <?php if (isManager()): ?>
                        <li><a class="dropdown-item py-2" href="<?= url('/projects/create') ?>"><i class="bi bi-kanban text-primary me-2"></i>New Project</a></li>
                        <?php if (isAdmin()): ?>
                            <li><a class="dropdown-item py-2" href="<?= url('/clients/create') ?>"><i class="bi bi-buildings text-info me-2"></i>New Client</a></li>
                        <?php endif; ?>
                        <li><a class="dropdown-item py-2" href="<?= url('/tasks/create') ?>"><i class="bi bi-check2-square text-success me-2"></i>New Task</a></li>
                    <?php endif; ?>
                    <li><a class="dropdown-item py-2" href="<?= url('/daily-work-reports/create') ?>"><i class="bi bi-clock-history text-warning me-2"></i>Log Work Report</a></li>
                    <li><a class="dropdown-item py-2" href="<?= url('/documents/upload') ?>"><i class="bi bi-upload text-indigo me-2"></i>Upload Document</a></li>
                </ul>
            </div>

            <!-- User Menu Dropdown -->
            <?php if (Auth::check()): ?>
            <div class="dropdown">
                <button class="btn btn-light btn-sm d-flex align-items-center gap-2 rounded-pill border p-1 pe-3 shadow-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="user-avatar-sm">
                        <?= strtoupper(substr($userName, 0, 1)) ?>
                    </div>
                    <span class="d-none d-md-inline fw-semibold text-dark small"><?= htmlspecialchars($userName) ?></span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 py-2 mt-2 user-menu-dropdown">
                    <li class="px-3 py-2 border-bottom">
                        <div class="fw-bold text-dark"><?= htmlspecialchars($userName) ?></div>
                        <div class="text-muted small"><?= htmlspecialchars($userEmail) ?></div>
                        <span class="badge bg-primary-subtle text-primary mt-1"><?= htmlspecialchars($userRole) ?></span>
                    </li>
                    <li><a class="dropdown-item py-2" href="<?= url('/dashboard') ?>"><i class="bi bi-speedometer2 text-secondary me-2"></i>Dashboard</a></li>
                    <li><a class="dropdown-item py-2" href="<?= url('/reports') ?>"><i class="bi bi-pie-chart text-secondary me-2"></i>System Reports</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item py-2 text-danger" href="<?= url('/logout') ?>"><i class="bi bi-box-arrow-right text-danger me-2"></i>Sign Out</a></li>
                </ul>
            </div>
            <?php endif; ?>
        </div>
    </div>
</header>