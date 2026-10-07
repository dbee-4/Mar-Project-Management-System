<?php
$pageTitle = 'Task Details';
$status = strtoupper($task['status'] ?? 'PENDING');
$badgeClass = match($status) {
    'COMPLETED' => 'bg-success-subtle text-success border border-success-subtle',
    'IN_PROGRESS' => 'bg-primary-subtle text-primary border border-primary-subtle',
    'ON_HOLD' => 'bg-warning-subtle text-warning border border-warning-subtle',
    default => 'bg-secondary-subtle text-secondary border border-secondary-subtle'
};
$progress = (int) ($task['progress_percentage'] ?? 0);
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="<?= url('/dashboard') ?>" class="text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="<?= url('/tasks') ?>" class="text-decoration-none">Tasks</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($task['task_name'] ?? 'Task') ?></li>
            </ol>
        </nav>
        <div class="d-flex align-items-center gap-3">
            <h2 class="fw-bold mb-0 text-slate-800"><?= htmlspecialchars($task['task_name'] ?? 'Task Details') ?></h2>
            <span class="badge rounded-pill px-3 py-1 fw-semibold <?= $badgeClass ?>">
                <?= htmlspecialchars(str_replace('_', ' ', $status)) ?>
            </span>
        </div>
    </div>
    <div class="d-flex gap-2">
        <?php if (isManager() || (isset($task['user_name']) && $task['user_name'] === (Auth::user()['name'] ?? ''))): ?>
            <a href="<?= url('/tasks/edit?id=' . (int) $task['id']) ?>" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2">
                <i class="bi bi-pencil"></i>
                <span>Edit</span>
            </a>
        <?php endif; ?>
        <a href="<?= url('/daily-work-reports/create?task_id=' . (int) $task['id']) ?>" class="btn btn-primary d-inline-flex align-items-center gap-2 shadow-sm">
            <i class="bi bi-journal-plus"></i>
            <span>Add Work Report</span>
        </a>
    </div>
</div>

<div class="row g-4">
    <!-- Task Details Card -->
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 text-slate-800">Task Overview</h5>
                <?php if (!empty($task['priority'])): ?>
                    <?php
                        $priority = strtoupper($task['priority']);
                        $pClass = match($priority) {
                            'URGENT' => 'bg-danger text-white',
                            'HIGH' => 'bg-danger-subtle text-danger border border-danger-subtle',
                            'MEDIUM' => 'bg-warning-subtle text-warning border border-warning-subtle',
                            default => 'bg-info-subtle text-info border border-info-subtle'
                        };
                    ?>
                    <span class="badge rounded-pill px-3 py-1 <?= $pClass ?>">
                        Priority: <?= htmlspecialchars($priority) ?>
                    </span>
                <?php endif; ?>
            </div>
            <div class="card-body p-4 pt-0">
                <p class="text-secondary leading-relaxed mb-4">
                    <?= !empty($task['description']) ? nl2br(htmlspecialchars($task['description'])) : '<em class="text-muted">No description provided for this task.</em>' ?>
                </p>

                <!-- Progress Bar -->
                <div class="mb-4 p-3 bg-light rounded-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="small fw-bold text-slate-800">Completion Progress</span>
                        <span class="small fw-bold text-primary"><?= $progress ?>%</span>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar <?= $progress >= 100 ? 'bg-success' : 'bg-primary' ?>" role="progressbar" style="width: <?= $progress ?>%" aria-valuenow="<?= $progress ?>" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>

                <div class="row g-3 pt-2 border-top">
                    <div class="col-sm-6">
                        <small class="text-muted d-block mb-1">Project</small>
                        <a href="<?= url('/projects/view?id=' . (int)$task['project_id']) ?>" class="fw-semibold text-primary text-decoration-none">
                            <i class="bi bi-folder2-open me-1"></i>
                            <?= htmlspecialchars($task['project_name'] ?? '-') ?>
                        </a>
                    </div>
                    <div class="col-sm-6">
                        <small class="text-muted d-block mb-1">Module</small>
                        <a href="<?= url('/modules/view?id=' . (int)$task['module_id']) ?>" class="fw-semibold text-slate-800 text-decoration-none">
                            <i class="bi bi-grid-3x3-gap me-1 text-primary"></i>
                            <?= htmlspecialchars($task['module_name'] ?? '-') ?>
                        </a>
                    </div>
                    <div class="col-sm-6">
                        <small class="text-muted d-block mb-1">Assigned Assignee</small>
                        <div class="fw-semibold text-slate-800">
                            <i class="bi bi-person-circle me-1 text-muted"></i>
                            <?= htmlspecialchars($task['user_name'] ?? 'Unassigned') ?>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <small class="text-muted d-block mb-1">Timeline</small>
                        <div class="text-slate-800 small">
                            <?= !empty($task['start_date']) ? date('M d, Y', strtotime($task['start_date'])) : 'TBD' ?> &rarr; <?= !empty($task['expected_end_date']) ? date('M d, Y', strtotime($task['expected_end_date'])) : 'TBD' ?>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <small class="text-muted d-block mb-1">Expected Duration</small>
                        <span class="text-slate-800"><?= htmlspecialchars($task['expected_duration'] ?? 'Not specified') ?></span>
                    </div>
                    <div class="col-sm-6">
                        <small class="text-muted d-block mb-1">Actual Duration</small>
                        <span class="text-slate-800"><?= htmlspecialchars($task['actual_duration'] ?? 'Pending calculation') ?></span>
                    </div>
                </div>

                <?php if (!empty($task['remarks'])): ?>
                    <div class="mt-4 pt-3 border-top">
                        <small class="text-muted d-block mb-1 fw-bold">Internal Remarks</small>
                        <div class="p-3 bg-light rounded text-secondary small">
                            <?= nl2br(htmlspecialchars($task['remarks'])) ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Daily Work Reports Sub-Table -->
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 text-slate-800">Work Logs</h5>
                <a href="<?= url('/daily-work-reports/create?task_id=' . (int) $task['id']) ?>" class="btn btn-sm btn-light border text-primary">
                    <i class="bi bi-plus-lg me-1"></i>Log Work
                </a>
            </div>
            <div class="card-body p-0">
                <?php if (empty($dailyReports)): ?>
                    <div class="text-center py-4 px-3">
                        <i class="bi bi-journal-x fs-1 text-muted mb-2 d-block"></i>
                        <p class="text-muted small mb-3">No daily work reports logged for this task yet.</p>
                        <a href="<?= url('/daily-work-reports/create?task_id=' . (int) $task['id']) ?>" class="btn btn-sm btn-outline-primary">
                            Submit First Work Log
                        </a>
                    </div>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($dailyReports as $report): ?>
                            <div class="list-group-item px-4 py-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <div class="fw-semibold text-slate-800 small">
                                        <?= htmlspecialchars($report['user_name'] ?? 'Member') ?>
                                    </div>
                                    <span class="badge badge-hours px-2 py-1 small">
                                        <i class="bi bi-clock text-primary"></i>
                                        <?= htmlspecialchars($report['hours_spent'] ?? '0') ?> hrs
                                    </span>
                                </div>
                                <p class="text-muted small mb-2 text-truncate">
                                    <?= htmlspecialchars($report['work_description'] ?? '-') ?>
                                </p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted">
                                        <i class="bi bi-calendar3 me-1"></i>
                                        <?= !empty($report['report_date']) ? date('M d, Y', strtotime($report['report_date'])) : '-' ?>
                                    </small>
                                    <a href="<?= url('/daily-work-reports/view?id=' . (int) $report['id']) ?>" class="small text-decoration-none fw-semibold">
                                        Details &rarr;
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>