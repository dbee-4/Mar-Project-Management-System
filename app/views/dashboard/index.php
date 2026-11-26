<?php
/**
 * MAR Solutions - Modern Role-Based Dashboard View
 */
$pageTitle = isTeamMember() ? 'My Workspace' : (isAdmin() ? 'Executive Dashboard' : 'Project Management Hub');
$flashSuccess = Session::flash('success');
$flashError = Session::flash('error');
$user = Auth::user();
?>

<?php if (!empty($todayAttendance) && ($todayAttendance['status'] ?? '') === 'REJECTED'): ?>
    <div class="alert alert-danger border-0 shadow-sm mb-4 small d-flex align-items-start gap-2">
        <i class="bi bi-calendar-x-fill fs-5 mt-1"></i>
        <div>
            <div class="fw-bold">Today's Attendance Rejected (<?= htmlspecialchars($todayAttendance['attendance_date']) ?>)</div>
            <div><strong>Reason:</strong> <?= htmlspecialchars($todayAttendance['rejection_reason'] ?? 'No reason provided.') ?></div>
        </div>
    </div>
<?php elseif (!empty($todayAttendance)): ?>
    <div class="alert <?= ($todayAttendance['status'] === 'APPROVED') ? 'alert-success' : 'alert-warning' ?> border-0 shadow-sm mb-4 py-2 px-3 small d-flex justify-content-between align-items-center">
        <div>
            <i class="bi bi-calendar-check me-2"></i>
            Today's Attendance (<?= htmlspecialchars(date('h:i A', strtotime($todayAttendance['login_time']))) ?>):
            <strong><?= htmlspecialchars($todayAttendance['status']) ?></strong>
        </div>
        <a href="<?= url('/attendance/my') ?>" class="text-decoration-none fw-semibold">Details</a>
    </div>
<?php endif; ?>

<!-- Page Header with Role Greeting -->
<div class="page-header d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="h2 fw-bold text-dark mb-1">
            <?php if (isTeamMember()): ?>
                <i class="bi bi-person-workspace text-primary me-2"></i>Welcome, <?= htmlspecialchars($user['name'] ?? 'Team Member') ?>
            <?php elseif (isManager()): ?>
                <i class="bi bi-kanban-fill text-primary me-2"></i>Project Operations Center
            <?php else: ?>
                <i class="bi bi-speedometer2 text-primary me-2"></i>Executive Overview
            <?php endif; ?>
        </h1>
        <p class="text-muted small mb-0">
            <?php if (isTeamMember()): ?>
                Track your active task assignments, daily contributions, and project deliveries.
            <?php else: ?>
                Live operations, portfolio performance, and team activities.
            <?php endif; ?>
        </p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <span class="badge bg-white text-secondary border shadow-sm px-3 py-2 small d-none d-sm-inline-flex align-items-center">
            <i class="bi bi-calendar3 me-2 text-primary"></i> <?= date('l, d M Y') ?>
        </span>
        <a href="<?= url('/daily-work-reports/create') ?>" class="btn btn-primary btn-sm shadow-sm d-inline-flex align-items-center gap-1">
            <i class="bi bi-clock-history"></i>
            <span>Log Work</span>
        </a>
        <?php if (isManager()): ?>
            <a href="<?= url('/projects/create') ?>" class="btn btn-outline-secondary btn-sm shadow-sm d-inline-flex align-items-center gap-1">
                <i class="bi bi-plus-circle"></i>
                <span>Add Project</span>
            </a>
        <?php endif; ?>
    </div>
</div>

<?php if ($flashSuccess): ?>
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
        <i class="bi bi-check-circle-fill me-2 fs-5"></i>
        <div><?= htmlspecialchars($flashSuccess) ?></div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<?php if ($flashError): ?>
    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
        <div><?= htmlspecialchars($flashError) ?></div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<?php if (isTeamMember()): ?>
    <!-- ========================================== -->
    <!-- TEAM MEMBER VIEW                           -->
    <!-- ========================================== -->

    <!-- Personalized KPI Cards -->
    <div class="row g-3 mb-4">
        <!-- My Assigned Tasks -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="kpi-card h-100">
                <div class="kpi-card-header">
                    <span class="kpi-label">Assigned Tasks</span>
                    <div class="kpi-icon kpi-icon-primary">
                        <i class="bi bi-check2-square"></i>
                    </div>
                </div>
                <div class="kpi-value"><?= (int) ($myStats['my_tasks'] ?? 0) ?></div>
                <div class="kpi-footer">
                    <span class="text-muted small">
                        <strong class="text-warning"><?= (int) ($myStats['my_pending_tasks'] ?? 0) ?></strong> pending &bull;
                        <strong class="text-success"><?= (int) ($myStats['my_completed_tasks'] ?? 0) ?></strong> done
                    </span>
                    <a href="<?= url('/tasks') ?>" class="kpi-link">View <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </div>

        <!-- My Projects Count -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="kpi-card h-100">
                <div class="kpi-card-header">
                    <span class="kpi-label">My Projects</span>
                    <div class="kpi-icon kpi-icon-info">
                        <i class="bi bi-kanban"></i>
                    </div>
                </div>
                <div class="kpi-value"><?= (int) ($myStats['my_projects_count'] ?? 0) ?></div>
                <div class="kpi-footer">
                    <span class="text-muted small">Active memberships</span>
                    <a href="<?= url('/projects') ?>" class="kpi-link">Browse <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </div>

        <!-- My Logged Hours -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="kpi-card h-100">
                <div class="kpi-card-header">
                    <span class="kpi-label">Hours Contributed</span>
                    <div class="kpi-icon kpi-icon-success">
                        <i class="bi bi-clock"></i>
                    </div>
                </div>
                <div class="kpi-value"><?= htmlspecialchars((string)($myStats['my_hours_logged'] ?? 0)) ?> <span class="fs-6 fw-normal text-muted">hrs</span></div>
                <div class="kpi-footer">
                    <span class="text-muted small">Total logged time</span>
                    <a href="<?= url('/daily-work-reports') ?>" class="kpi-link">Logs <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </div>

        <!-- Completed Tasks -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="kpi-card h-100">
                <div class="kpi-card-header">
                    <span class="kpi-label">Milestones Done</span>
                    <div class="kpi-icon kpi-icon-warning">
                        <i class="bi bi-trophy"></i>
                    </div>
                </div>
                <div class="kpi-value"><?= (int) ($myStats['my_completed_tasks'] ?? 0) ?></div>
                <div class="kpi-footer">
                    <span class="text-muted small">Completed deliverables</span>
                    <span class="badge bg-success-subtle text-success">Good work</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Team Member Work Area: My Tasks & Project Memberships -->
    <div class="row g-4 mb-4">
        <!-- My Active Tasks Table -->
        <div class="col-12 col-xl-8">
            <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                <div class="card-header bg-white py-3 px-4 d-flex align-items-center justify-content-between">
                    <h2 class="h6 fw-bold mb-0 text-dark">
                        <i class="bi bi-list-task text-primary me-2"></i>My Active Tasks
                    </h2>
                    <a href="<?= url('/tasks') ?>" class="btn btn-outline-secondary btn-sm">
                        View All My Tasks <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>

                <?php if (empty($myTasks)): ?>
                    <div class="empty-state py-5 text-center">
                        <div class="rounded-circle bg-primary-subtle text-primary d-inline-flex align-items-center justify-content-center mb-3" style="width: 56px; height: 56px;">
                            <i class="bi bi-check2-circle fs-2"></i>
                        </div>
                        <h5 class="fw-bold text-dark">No tasks assigned currently</h5>
                        <p class="text-muted small mb-0">You are all caught up! When a project manager assigns a task, it will appear here.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light small text-uppercase text-muted">
                                <tr>
                                    <th class="ps-4">Task Details</th>
                                    <th>Project</th>
                                    <th>Status</th>
                                    <th style="width: 140px;">Progress</th>
                                    <th class="text-end pe-4">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($myTasks as $task): ?>
                                    <?php
                                        $status = strtoupper($task['status'] ?? 'PENDING');
                                        $badgeClass = match($status) {
                                            'COMPLETED' => 'bg-success-subtle text-success border border-success-subtle',
                                            'IN_PROGRESS' => 'bg-primary-subtle text-primary border border-primary-subtle',
                                            'ON_HOLD' => 'bg-warning-subtle text-warning border border-warning-subtle',
                                            default => 'bg-secondary-subtle text-secondary border border-secondary-subtle'
                                        };
                                        $progress = (int) ($task['progress_percentage'] ?? 0);
                                    ?>
                                    <tr>
                                        <td class="ps-4">
                                            <a href="<?= url('/tasks/view?id=' . (int) $task['id']) ?>" class="fw-bold text-dark text-decoration-none">
                                                <?= htmlspecialchars($task['task_name']) ?>
                                            </a>
                                            <div class="text-muted small">
                                                <i class="bi bi-grid-3x3-gap me-1"></i><?= htmlspecialchars($task['module_name'] ?? 'General Module') ?>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-slate-100 text-dark border">
                                                <?= htmlspecialchars($task['project_name'] ?? 'Project') ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge rounded-pill px-3 py-1 fw-semibold <?= $badgeClass ?>">
                                                <?= htmlspecialchars(str_replace('_', ' ', $status)) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="progress flex-grow-1" style="height: 6px;">
                                                    <div class="progress-bar <?= $progress >= 100 ? 'bg-success' : 'bg-primary' ?>" role="progressbar" style="width: <?= $progress ?>%"></div>
                                                </div>
                                                <span class="small fw-bold text-muted"><?= $progress ?>%</span>
                                            </div>
                                        </td>
                                        <td class="text-end pe-4">
                                            <a href="<?= url('/daily-work-reports/create?task_id=' . (int) $task['id']) ?>" class="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-1 shadow-sm" title="Log Work for this Task">
                                                <i class="bi bi-clock-history"></i>
                                                <span>Log</span>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Right Side: My Projects & Work Submissions -->
        <div class="col-12 col-xl-4">
            <!-- My Associated Projects -->
            <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
                <div class="card-header bg-white py-3 px-4 d-flex align-items-center justify-content-between">
                    <h2 class="h6 fw-bold mb-0 text-dark">
                        <i class="bi bi-kanban text-primary me-2"></i>My Project Teams
                    </h2>
                    <a href="<?= url('/projects') ?>" class="text-muted small text-decoration-none">View All</a>
                </div>
                <div class="card-body p-0">
                    <?php if (empty($myProjects)): ?>
                        <div class="p-4 text-center text-muted small">
                            You are not currently enrolled in any project teams.
                        </div>
                    <?php else: ?>
                        <ul class="list-group list-group-flush">
                            <?php foreach ($myProjects as $proj): ?>
                                <li class="list-group-item px-4 py-3 d-flex justify-content-between align-items-center">
                                    <div>
                                        <a href="<?= url('/projects/view?id=' . (int)$proj['id']) ?>" class="fw-bold text-dark text-decoration-none">
                                            <?= htmlspecialchars($proj['project_name']) ?>
                                        </a>
                                        <div class="text-muted small"><?= htmlspecialchars($proj['client_name'] ?? 'Client') ?></div>
                                    </div>
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                                        <?= htmlspecialchars($proj['my_role'] ?? 'Member') ?>
                                    </span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>

            <!-- My Recent Work Submissions -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white py-3 px-4 d-flex align-items-center justify-content-between">
                    <h2 class="h6 fw-bold mb-0 text-dark">
                        <i class="bi bi-clock-history text-success me-2"></i>My Recent Logs
                    </h2>
                    <a href="<?= url('/daily-work-reports') ?>" class="text-muted small text-decoration-none">All</a>
                </div>
                <div class="card-body p-0">
                    <?php if (empty($recentReports)): ?>
                        <div class="p-4 text-center text-muted small">
                            No work reports logged yet. Start today!
                        </div>
                    <?php else: ?>
                        <ul class="list-group list-group-flush small">
                            <?php foreach ($recentReports as $rep): ?>
                                <li class="list-group-item px-4 py-3">
                                    <div class="d-flex align-items-center justify-content-between mb-1">
                                        <span class="fw-bold text-dark text-truncate" style="max-width: 180px;">
                                            <?= htmlspecialchars($rep['task_name'] ?? 'Task') ?>
                                        </span>
                                        <span class="badge badge-hours px-2 py-1">
                                            <i class="bi bi-clock text-primary"></i>
                                            <?= htmlspecialchars($rep['hours_spent'] ?? '0') ?> hrs
                                        </span>
                                    </div>
                                    <div class="text-muted text-truncate" title="<?= htmlspecialchars($rep['work_description'] ?? '') ?>">
                                        <?= htmlspecialchars($rep['work_description'] ?? '-') ?>
                                    </div>
                                    <div class="text-secondary fs-8 mt-1">
                                        <?= !empty($rep['report_date']) ? date('M d, Y', strtotime($rep['report_date'])) : '-' ?>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

<?php else: ?>
    <!-- ========================================== -->
    <!-- ADMIN & PROJECT MANAGER VIEW               -->
    <!-- ========================================== -->

    <!-- Primary KPI Metrics -->
    <div class="row g-3 mb-4">
        <!-- Total Projects -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="kpi-card h-100">
                <div class="kpi-card-header">
                    <span class="kpi-label">Total Projects</span>
                    <div class="kpi-icon kpi-icon-primary">
                        <i class="bi bi-kanban"></i>
                    </div>
                </div>
                <div class="kpi-value"><?= (int) ($stats['total_projects'] ?? 0) ?></div>
                <div class="kpi-footer">
                    <span class="text-muted small">
                        <strong class="text-success"><?= (int) ($stats['active_projects'] ?? 0) ?></strong> Active &bull;
                        <strong class="text-secondary"><?= (int) ($stats['completed_projects'] ?? 0) ?></strong> Done
                    </span>
                    <a href="<?= url('/projects') ?>" class="kpi-link">View <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </div>

        <!-- Active Projects -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="kpi-card h-100">
                <div class="kpi-card-header">
                    <span class="kpi-label">Active Work</span>
                    <div class="kpi-icon kpi-icon-info">
                        <i class="bi bi-arrow-repeat"></i>
                    </div>
                </div>
                <div class="kpi-value"><?= (int) ($stats['active_projects'] ?? 0) ?></div>
                <div class="kpi-footer">
                    <span class="text-muted small">Ongoing sprints</span>
                    <a href="<?= url('/projects') ?>" class="kpi-link">Browse <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </div>

        <!-- Total Clients / Team Size -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="kpi-card h-100">
                <div class="kpi-card-header">
                    <span class="kpi-label"><?= isAdmin() ? 'Corporate Clients' : 'Team Members' ?></span>
                    <div class="kpi-icon kpi-icon-success">
                        <i class="bi <?= isAdmin() ? 'bi-buildings' : 'bi-people' ?>"></i>
                    </div>
                </div>
                <div class="kpi-value"><?= isAdmin() ? (int) ($stats['total_clients'] ?? 0) : (int) ($stats['total_team_members'] ?? 0) ?></div>
                <div class="kpi-footer">
                    <span class="text-muted small"><?= isAdmin() ? 'Managed accounts' : 'Active personnel' ?></span>
                    <a href="<?= url(isAdmin() ? '/clients' : '/project-people') ?>" class="kpi-link">Manage <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </div>

        <!-- Tasks Pipeline -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="kpi-card h-100">
                <div class="kpi-card-header">
                    <span class="kpi-label">Tasks Pipeline</span>
                    <div class="kpi-icon kpi-icon-warning">
                        <i class="bi bi-check2-square"></i>
                    </div>
                </div>
                <div class="kpi-value"><?= (int) ($stats['total_tasks'] ?? 0) ?></div>
                <div class="kpi-footer">
                    <span class="text-muted small">
                        <strong class="text-warning"><?= (int) ($stats['pending_tasks'] ?? 0) ?></strong> open &bull;
                        <strong class="text-success"><?= (int) ($stats['completed_tasks'] ?? 0) ?></strong> closed
                    </span>
                    <a href="<?= url('/tasks') ?>" class="kpi-link">Tasks <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>

    <!-- Active Projects Table & Shortcuts -->
    <div class="row g-4 mb-4">
        <!-- Recent Projects Table -->
        <div class="col-12 col-xl-8">
            <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                <div class="card-header bg-white py-3 px-4 d-flex align-items-center justify-content-between">
                    <h2 class="h6 fw-bold mb-0 text-dark">
                        <i class="bi bi-briefcase-fill text-primary me-2"></i>Active & Recent Projects
                    </h2>
                    <a href="<?= url('/projects') ?>" class="btn btn-outline-secondary btn-sm">
                        View All Projects <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>

                <?php if (empty($recentProjects)): ?>
                    <div class="empty-state py-5 text-center">
                        <div class="empty-state-icon"><i class="bi bi-kanban fs-1 text-muted"></i></div>
                        <h5>No projects found</h5>
                        <p class="text-muted small">Get started by creating your first project.</p>
                        <a href="<?= url('/projects/create') ?>" class="btn btn-primary btn-sm">Create Project</a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light small text-uppercase text-muted">
                                <tr>
                                    <th class="ps-4">Project</th>
                                    <th>Client</th>
                                    <th>Status</th>
                                    <th style="width: 140px;">Progress</th>
                                    <th class="text-end pe-4">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentProjects as $project): ?>
                                    <tr>
                                        <td class="ps-4">
                                            <div class="fw-bold text-dark">
                                                <a href="<?= url('/projects/view?id=' . (int) $project['id']) ?>" class="text-dark text-decoration-none">
                                                    <?= htmlspecialchars($project['project_name']) ?>
                                                </a>
                                            </div>
                                            <div class="text-muted small font-monospace">
                                                <?= htmlspecialchars($project['project_code'] ?? 'PRJ-' . $project['id']) ?>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="text-secondary small fw-semibold">
                                                <i class="bi bi-building me-1 text-muted"></i>
                                                <?= htmlspecialchars($project['client_name'] ?? 'Direct Client') ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php $st = strtoupper($project['status'] ?? 'PLANNED'); ?>
                                            <span class="badge-status status-<?= $st ?>">
                                                <?= htmlspecialchars($project['status'] ?? 'PLANNED') ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php $pct = (float) ($project['progress_percentage'] ?? 0); ?>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="progress flex-grow-1" style="height: 6px;">
                                                    <div class="progress-bar <?= $pct >= 100 ? 'bg-success' : ($pct >= 50 ? 'bg-primary' : 'bg-warning') ?>"
                                                         role="progressbar" style="width: <?= $pct ?>%"></div>
                                                </div>
                                                <span class="small fw-semibold text-muted" style="min-width: 32px;"><?= (int) $pct ?>%</span>
                                            </div>
                                        </td>
                                        <td class="text-end pe-4">
                                            <a href="<?= url('/projects/view?id=' . (int) $project['id']) ?>" class="btn btn-outline-primary btn-sm">
                                                Details
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Quick Shortcuts & Daily Work Activity -->
        <div class="col-12 col-xl-4">
            <!-- Quick Action Shortcuts Card -->
            <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
                <div class="card-header bg-white py-3 px-4">
                    <h2 class="h6 fw-bold mb-0 text-dark">
                        <i class="bi bi-lightning-charge-fill text-warning me-2"></i>Quick Navigation
                    </h2>
                </div>
                <div class="card-body p-3">
                    <div class="d-grid gap-2">
                        <a href="<?= url('/projects/create') ?>" class="btn btn-light text-start border p-2 d-flex align-items-center gap-2">
                            <i class="bi bi-plus-circle-fill text-primary fs-5"></i>
                            <div>
                                <div class="fw-semibold text-dark small">New Project</div>
                                <div class="text-muted fs-8">Define scope, client & timeline</div>
                            </div>
                        </a>
                        <a href="<?= url('/daily-work-reports/create') ?>" class="btn btn-light text-start border p-2 d-flex align-items-center gap-2">
                            <i class="bi bi-clock-history text-warning fs-5"></i>
                            <div>
                                <div class="fw-semibold text-dark small">Log Daily Work</div>
                                <div class="text-muted fs-8">Record hours and accomplishments</div>
                            </div>
                        </a>
                        <a href="<?= url('/documents/upload') ?>" class="btn btn-light text-start border p-2 d-flex align-items-center gap-2">
                            <i class="bi bi-file-earmark-arrow-up-fill text-success fs-5"></i>
                            <div>
                                <div class="fw-semibold text-dark small">Upload Document</div>
                                <div class="text-muted fs-8">Specs, blueprints & attachments</div>
                            </div>
                        </a>
                        <a href="<?= url('/reports') ?>" class="btn btn-light text-start border p-2 d-flex align-items-center gap-2">
                            <i class="bi bi-bar-chart-line-fill text-info fs-5"></i>
                            <div>
                                <div class="fw-semibold text-dark small">Analytics & Audits</div>
                                <div class="text-muted fs-8">Export project & member reports</div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Recent Work Reports Summary -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white py-3 px-4 d-flex align-items-center justify-content-between">
                    <h2 class="h6 fw-bold mb-0 text-dark">
                        <i class="bi bi-person-lines-fill text-info me-2"></i>Team Activity Feed
                    </h2>
                    <a href="<?= url('/daily-work-reports') ?>" class="btn btn-link btn-sm text-decoration-none p-0 text-primary small">
                        All <i class="bi bi-chevron-right"></i>
                    </a>
                </div>
                <div class="card-body p-0">
                    <?php if (empty($recentReports)): ?>
                        <div class="p-4 text-center text-muted small">
                            <i class="bi bi-calendar-x fs-4 d-block mb-1 text-secondary"></i>
                            No recent daily logs recorded.
                        </div>
                    <?php else: ?>
                        <ul class="list-group list-group-flush small">
                            <?php foreach ($recentReports as $rep): ?>
                                <li class="list-group-item px-4 py-3">
                                    <div class="d-flex align-items-center justify-content-between mb-1">
                                        <span class="fw-bold text-dark">
                                            <i class="bi bi-person-circle text-secondary me-1"></i>
                                            <?= htmlspecialchars($rep['user_name'] ?? 'Team Member') ?>
                                        </span>
                                        <span class="badge badge-hours px-2 py-1">
                                            <i class="bi bi-clock text-primary"></i>
                                            <?= htmlspecialchars($rep['hours_spent'] ?? $rep['hours_worked'] ?? '0') ?> hrs
                                        </span>
                                    </div>
                                    <div class="text-muted text-truncate" title="<?= htmlspecialchars($rep['work_description'] ?? '') ?>">
                                        <?= htmlspecialchars($rep['work_description'] ?? 'Work logged') ?>
                                    </div>
                                    <div class="text-secondary fs-8 mt-1">
                                        <?= htmlspecialchars($rep['task_name'] ?? 'Task') ?> &bull; <?= htmlspecialchars($rep['report_date'] ?? date('Y-m-d')) ?>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>