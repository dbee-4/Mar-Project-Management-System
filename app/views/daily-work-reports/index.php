<?php
$pageTitle = 'Daily Work Reports';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="<?= url('/dashboard') ?>" class="text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Daily Work Reports</li>
            </ol>
        </nav>
        <h2 class="fw-bold mb-0 text-slate-800">
            <?= isTeamMember() && ($filter ?? '') === 'my' ? 'My Daily Work Reports' : 'Daily Work Reports' ?>
        </h2>
        <p class="text-muted small mb-0">
            <?= isTeamMember() ? 'Review and manage your daily effort, logged hours, and task execution submissions.' : 'Review daily effort, logged hours, and task execution submitted by members.' ?>
        </p>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2">
        <a href="<?= url('/daily-work-reports/sheet') ?>" class="btn btn-outline-success btn-sm d-inline-flex align-items-center gap-1 shadow-sm">
            <i class="bi bi-file-earmark-spreadsheet-fill text-success"></i>
            <span>Daily Work Sheet (Multi-Tab)</span>
        </a>
        <div class="btn-group btn-group-sm shadow-sm" role="group">
            <a href="<?= url('/daily-work-reports?filter=my' . (!empty($_GET['task_id']) ? '&task_id=' . (int)$_GET['task_id'] : '')) ?>" class="btn <?= ($filter ?? '') === 'my' ? 'btn-primary' : 'btn-outline-secondary' ?>">
                <i class="bi bi-person-check-fill me-1"></i> My Reports (<?= (int) ($myReportsCount ?? 0) ?>)
            </a>
            <a href="<?= url('/daily-work-reports?filter=all' . (!empty($_GET['task_id']) ? '&task_id=' . (int)$_GET['task_id'] : '')) ?>" class="btn <?= ($filter ?? '') === 'all' ? 'btn-primary' : 'btn-outline-secondary' ?>">
                <i class="bi bi-collection me-1"></i> All Reports (<?= (int) ($allReportsCount ?? 0) ?>)
            </a>
        </div>
        <a href="<?= url('/daily-work-reports/create' . (!empty($_GET['task_id']) ? '?task_id=' . (int)$_GET['task_id'] : '')) ?>" class="btn btn-primary btn-sm d-inline-flex align-items-center gap-2 shadow-sm">
            <i class="bi bi-plus-lg"></i>
            <span>Log Work Report</span>
        </a>
    </div>
</div>

<?php 
$flashSuccess = flash('success');
$flashError = flash('error');
?>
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

<?php if (empty($reports)): ?>
    <div class="card border-0 shadow-sm rounded-4 p-5 text-center">
        <div class="py-5">
            <div class="rounded-circle bg-primary-subtle text-primary d-inline-flex align-items-center justify-content-center mb-3" style="width: 72px; height: 72px;">
                <i class="bi bi-journal-text fs-1"></i>
            </div>
            <h4 class="fw-bold text-slate-800 mb-2">No Reports Logged</h4>
            <p class="text-muted mb-4 mx-auto" style="max-width: 420px;">No daily work logs have been submitted yet. Keep your project tracking accurate by logging daily hours.</p>
            <a href="<?= url('/daily-work-reports/create') ?>" class="btn btn-primary px-4 py-2 shadow-sm">
                <i class="bi bi-plus-lg me-1"></i> Submit First Report
            </a>
        </div>
    </div>
<?php else: ?>
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
        <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0 text-slate-800">Submitted Reports (<?= count($reports) ?>)</h5>
            <div class="text-muted small">Daily activity logs</div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light text-uppercase text-muted small">
                    <tr>
                        <th class="ps-4" style="width: 120px;">Date</th>
                        <th>Team Member</th>
                        <th>Task & Work Done</th>
                        <th>Hours Logged</th>
                        <th>Status</th>
                        <th class="text-end pe-4" style="width: 100px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reports as $report): ?>
                        <?php
                            $status = strtoupper($report['status'] ?? 'COMPLETED');
                            $badgeClass = match($status) {
                                'COMPLETED' => 'bg-success-subtle text-success border border-success-subtle',
                                'IN_PROGRESS' => 'bg-primary-subtle text-primary border border-primary-subtle',
                                'BLOCKED' => 'bg-danger-subtle text-danger border border-danger-subtle',
                                default => 'bg-secondary-subtle text-secondary border border-secondary-subtle'
                            };
                        ?>
                        <tr>
                            <td class="ps-4">
                                <span class="fw-semibold text-slate-800 d-block">
                                    <i class="bi bi-calendar3 me-1 text-muted"></i>
                                    <?= !empty($report['report_date']) ? date('M d, Y', strtotime($report['report_date'])) : '-' ?>
                                </span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle bg-primary-subtle text-primary fw-bold d-inline-flex align-items-center justify-content-center" style="width: 32px; height: 32px; font-size: 0.8rem;">
                                        <?= strtoupper(substr($report['user_name'] ?? 'U', 0, 1)) ?>
                                    </div>
                                    <span class="fw-semibold text-slate-800"><?= htmlspecialchars($report['user_name'] ?? '-') ?></span>
                                </div>
                            </td>
                            <td>
                                <div class="fw-semibold text-slate-800">
                                    <?= htmlspecialchars($report['task_name'] ?? 'Task') ?>
                                </div>
                                <div class="text-muted small text-truncate" style="max-width: 320px;">
                                    <?= htmlspecialchars($report['work_description'] ?? '-') ?>
                                </div>
                            </td>
                            <td>
                                <span class="badge badge-hours px-3 py-2">
                                    <i class="bi bi-clock me-1 text-primary"></i>
                                    <?= htmlspecialchars($report['hours_spent'] ?? '0') ?> hrs
                                </span>
                            </td>
                            <td>
                                <span class="badge rounded-pill px-3 py-1 fw-semibold <?= $badgeClass ?>">
                                    <?= htmlspecialchars(str_replace('_', ' ', $status)) ?>
                                </span>
                            </td>
                            <td class="text-end pe-4">
                                <a href="<?= url('/daily-work-reports/view?id=' . (int) $report['id']) ?>" class="btn btn-sm btn-light border text-primary" title="View Details">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>