<?php
$pageTitle = 'Module Details';
$status = strtoupper($module['status'] ?? 'PLANNED');
$badgeClass = match($status) {
    'COMPLETED' => 'bg-success-subtle text-success border border-success-subtle',
    'IN_PROGRESS' => 'bg-primary-subtle text-primary border border-primary-subtle',
    'ON_HOLD' => 'bg-warning-subtle text-warning border border-warning-subtle',
    default => 'bg-secondary-subtle text-secondary border border-secondary-subtle'
};
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="<?= url('/dashboard') ?>" class="text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="<?= url('/modules') ?>" class="text-decoration-none">Modules</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($module['module_name'] ?? 'Module') ?></li>
            </ol>
        </nav>
        <div class="d-flex align-items-center gap-3">
            <h2 class="fw-bold mb-0 text-slate-800"><?= htmlspecialchars($module['module_name'] ?? 'Module Details') ?></h2>
            <span class="badge rounded-pill px-3 py-1 fw-semibold <?= $badgeClass ?>">
                <?= htmlspecialchars(str_replace('_', ' ', $status)) ?>
            </span>
        </div>
    </div>
    <div class="d-flex gap-2">
        <?php if (isManager()): ?>
            <a href="<?= url('/modules/edit?id=' . (int) $module['id']) ?>" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2">
                <i class="bi bi-pencil"></i>
                <span>Edit</span>
            </a>
            <a href="<?= url('/module-assignments?module_id=' . (int) $module['id']) ?>" class="btn btn-primary d-inline-flex align-items-center gap-2 shadow-sm">
                <i class="bi bi-people"></i>
                <span>Manage Team</span>
            </a>
        <?php else: ?>
            <a href="<?= url('/tasks?module_id=' . (int) $module['id']) ?>" class="btn btn-primary d-inline-flex align-items-center gap-2 shadow-sm">
                <i class="bi bi-check2-square"></i>
                <span>View Tasks</span>
            </a>
        <?php endif; ?>
    </div>
</div>

<div class="row g-4">
    <!-- Module Specs -->
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white border-0 py-3 px-4">
                <h5 class="fw-bold mb-0 text-slate-800">Module Overview</h5>
            </div>
            <div class="card-body p-4 pt-0">
                <p class="text-secondary leading-relaxed mb-4">
                    <?= !empty($module['description']) ? nl2br(htmlspecialchars($module['description'])) : '<em class="text-muted">No description provided for this module.</em>' ?>
                </p>

                <div class="row g-3 pt-2 border-top">
                    <div class="col-sm-6">
                        <small class="text-muted d-block mb-1">Project</small>
                        <a href="<?= url('/projects/view?id=' . (int)$module['project_id']) ?>" class="fw-semibold text-primary text-decoration-none">
                            <i class="bi bi-folder2-open me-1"></i>
                            <?= htmlspecialchars($module['project_name'] ?? 'View Project') ?>
                        </a>
                    </div>
                    <div class="col-sm-6">
                        <small class="text-muted d-block mb-1">Current Status</small>
                        <span class="fw-semibold text-slate-800"><?= htmlspecialchars($module['status'] ?? 'PLANNED') ?></span>
                    </div>
                    <div class="col-sm-6">
                        <small class="text-muted d-block mb-1">Start Date</small>
                        <span class="text-slate-800"><i class="bi bi-calendar-event me-1 text-muted"></i> <?= !empty($module['start_date']) ? date('M d, Y', strtotime($module['start_date'])) : 'Not set' ?></span>
                    </div>
                    <div class="col-sm-6">
                        <small class="text-muted d-block mb-1">Expected End Date</small>
                        <span class="text-slate-800"><i class="bi bi-calendar-check me-1 text-muted"></i> <?= !empty($module['expected_end_date']) ? date('M d, Y', strtotime($module['expected_end_date'])) : 'Not set' ?></span>
                    </div>
                    <div class="col-sm-6">
                        <small class="text-muted d-block mb-1">Actual Completion Date</small>
                        <span class="text-slate-800"><i class="bi bi-flag me-1 text-muted"></i> <?= !empty($module['actual_end_date']) ? date('M d, Y', strtotime($module['actual_end_date'])) : 'In Progress / Open' ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Assigned Team Members -->
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 text-slate-800">Assigned Team</h5>
                <a href="<?= url('/module-assignments?module_id=' . (int) $module['id']) ?>" class="btn btn-sm btn-light border text-primary">
                    <i class="bi bi-plus-lg me-1"></i>Assign
                </a>
            </div>
            <div class="card-body p-0">
                <?php if (empty($assignments)): ?>
                    <div class="text-center py-4 px-3">
                        <i class="bi bi-person-x fs-1 text-muted mb-2 d-block"></i>
                        <p class="text-muted small mb-3">No members assigned to this module yet.</p>
                        <a href="<?= url('/module-assignments?module_id=' . (int) $module['id']) ?>" class="btn btn-sm btn-outline-primary">
                            Assign Team Member
                        </a>
                    </div>
                <?php else: ?>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($assignments as $assignment): ?>
                            <li class="list-group-item px-4 py-3 d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-circle bg-primary-subtle text-primary fw-bold d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                                        <?= strtoupper(substr($assignment['user_name'] ?? 'U', 0, 1)) ?>
                                    </div>
                                    <div>
                                        <div class="fw-semibold text-slate-800"><?= htmlspecialchars($assignment['user_name'] ?? '-') ?></div>
                                        <small class="text-muted">
                                            <?= htmlspecialchars($assignment['responsibility'] ?? 'Developer') ?>
                                        </small>
                                    </div>
                                </div>
                                <span class="badge bg-light text-muted border">
                                    <?= !empty($assignment['assigned_at']) ? date('M d, Y', strtotime($assignment['assigned_at'])) : (!empty($assignment['assigned_date']) ? date('M d, Y', strtotime($assignment['assigned_date'])) : 'Assigned') ?>
                                </span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>