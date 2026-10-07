<?php
$pageTitle = 'Daily Work Report Details';
$status = strtoupper($report['status'] ?? 'COMPLETED');
$badgeClass = match($status) {
    'COMPLETED' => 'bg-success-subtle text-success border border-success-subtle',
    'IN_PROGRESS' => 'bg-primary-subtle text-primary border border-primary-subtle',
    'BLOCKED' => 'bg-danger-subtle text-danger border border-danger-subtle',
    default => 'bg-secondary-subtle text-secondary border border-secondary-subtle'
};
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="<?= url('/dashboard') ?>" class="text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="<?= url('/daily-work-reports') ?>" class="text-decoration-none">Daily Reports</a></li>
                <li class="breadcrumb-item active" aria-current="page">Report #<?= (int)$report['id'] ?></li>
            </ol>
        </nav>
        <div class="d-flex align-items-center gap-3">
            <h2 class="fw-bold mb-0 text-slate-800">Daily Work Log</h2>
            <span class="badge rounded-pill px-3 py-1 fw-semibold <?= $badgeClass ?>">
                <?= htmlspecialchars(str_replace('_', ' ', $status)) ?>
            </span>
        </div>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= url('/daily-work-reports') ?>" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2">
            <i class="bi bi-arrow-left"></i>
            <span>Back to Reports</span>
        </a>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
            <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-circle bg-primary-subtle text-primary p-2 d-inline-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                        <i class="bi bi-person-fill"></i>
                    </div>
                    <span class="fw-bold text-slate-800"><?= htmlspecialchars($report['user_name'] ?? 'Member') ?></span>
                </div>
                <span class="badge bg-light text-slate-800 border px-3 py-2 fw-semibold">
                    <i class="bi bi-calendar3 me-1 text-muted"></i>
                    <?= !empty($report['report_date']) ? date('l, M d, Y', strtotime($report['report_date'])) : '-' ?>
                </span>
            </div>

            <div class="card-body p-4 pt-2">
                <div class="p-3 bg-light rounded-3 mb-4 d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted d-block mb-1">Associated Task</small>
                        <a href="<?= url('/tasks/view?id=' . (int)$report['task_id']) ?>" class="fw-bold text-primary text-decoration-none fs-6">
                            <i class="bi bi-check2-square me-1"></i>
                            <?= htmlspecialchars($report['task_name'] ?? 'View Task') ?>
                        </a>
                    </div>
                    <div class="text-end">
                        <span class="badge badge-hours fs-6 px-3 py-2">
                            <i class="bi bi-clock me-1 text-primary"></i>
                            <?= htmlspecialchars($report['hours_spent'] ?? '0') ?> hrs
                        </span>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 h-100 border">
                            <small class="text-muted d-block mb-1">Project & Module</small>
                            <div class="fw-bold text-slate-800">
                                <i class="bi bi-folder2 me-1 text-primary"></i>
                                <?= htmlspecialchars($report['project_name'] ?? 'Project') ?>
                            </div>
                            <small class="text-muted">
                                <i class="bi bi-boxes me-1 text-secondary"></i>
                                <?= htmlspecialchars($report['module_name'] ?? 'Module') ?>
                            </small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 h-100 border">
                            <small class="text-muted d-block mb-1">Page Link</small>
                            <?php if (!empty($report['page_link'])): ?>
                                <a href="<?= htmlspecialchars($report['page_link']) ?>" target="_blank" class="fw-semibold text-primary text-decoration-none text-truncate d-block" title="<?= htmlspecialchars($report['page_link']) ?>">
                                    <i class="bi bi-box-arrow-up-right me-1"></i>
                                    <?= htmlspecialchars($report['page_link']) ?>
                                </a>
                            <?php else: ?>
                                <span class="text-muted small fst-italic">No link specified</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <h6 class="fw-bold text-slate-800 mb-2">Work Performed (Description)</h6>
                    <div class="p-3 border rounded-3 bg-white text-secondary leading-relaxed">
                        <?= nl2br(htmlspecialchars($report['work_description'] ?? 'No work description submitted.')) ?>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 h-100 border">
                            <small class="text-muted d-block mb-1 fw-semibold">Tables Used</small>
                            <div class="font-monospace small text-dark">
                                <?= !empty($report['tables_used']) ? htmlspecialchars($report['tables_used']) : '<span class="text-muted fst-italic">—</span>' ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 h-100 border">
                            <small class="text-muted d-block mb-1 fw-semibold">New Table / Fields if any</small>
                            <div class="font-monospace small text-dark">
                                <?= !empty($report['new_tables_fields']) ? htmlspecialchars($report['new_tables_fields']) : '<span class="text-muted fst-italic">—</span>' ?>
                            </div>
                        </div>
                    </div>
                </div>

                <?php if (!empty($report['remarks'])): ?>
                    <div class="mb-4">
                        <h6 class="fw-bold text-slate-800 mb-2">Remarks & Notes</h6>
                        <div class="p-3 bg-light rounded-3 text-secondary small border">
                            <?= nl2br(htmlspecialchars($report['remarks'])) ?>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (isManager() || (int)($report['user_id'] ?? 0) === Auth::id()): ?>
                    <div class="d-flex justify-content-end pt-2 border-top">
                        <form action="<?= url('/daily-work-reports/delete') ?>" method="POST" onsubmit="return confirm('Are you sure you want to delete this work report entry?');">
                            <input type="hidden" name="id" value="<?= (int) $report['id'] ?>">
                            <button type="submit" class="btn btn-outline-danger btn-sm d-inline-flex align-items-center gap-2">
                                <i class="bi bi-trash"></i>
                                <span>Delete Report Entry</span>
                            </button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>