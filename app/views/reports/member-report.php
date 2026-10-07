<?php
$pageTitle = 'Member Performance Audit - ' . ($member['name'] ?? '');
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3 d-print-none">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="<?= url('/dashboard') ?>" class="text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="<?= url('/reports') ?>" class="text-decoration-none">Reports & Audits</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($member['name'] ?? 'Member') ?></li>
            </ol>
        </nav>
        <h2 class="fw-bold mb-0 text-slate-900 d-flex align-items-center gap-2">
            <i class="bi bi-person-badge-fill text-primary"></i>
            Executive Member Performance Audit
        </h2>
        <p class="text-muted small mb-0">Individual productivity audit, project resource allocations, and logged work verification.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= url('/reports') ?>" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2 shadow-sm">
            <i class="bi bi-arrow-left"></i>
            <span>Back to Reports</span>
        </a>
        <button type="button" class="btn btn-primary d-inline-flex align-items-center gap-2 shadow-sm" onclick="window.print()">
            <i class="bi bi-printer-fill"></i>
            <span>Print / Export PDF</span>
        </button>
    </div>
</div>

<div class="executive-report-wrapper mb-5 print-card">
    <!-- Header Profile Banner -->
    <div class="executive-header-banner">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-4">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-circle bg-primary text-white fw-bold d-flex align-items-center justify-content-center fs-2 shadow-sm" style="width: 64px; height: 64px; border: 3px solid #ffffff;">
                    <?= strtoupper(substr($member['name'] ?? 'U', 0, 1)) ?>
                </div>
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <span class="badge bg-slate-900 text-white px-2.5 py-1 font-monospace fs-8">PERSONNEL AUDIT</span>
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2.5 py-1 fw-bold">
                            <?= htmlspecialchars(str_replace('_', ' ', $member['role'] ?? 'Member')) ?>
                        </span>
                    </div>
                    <h1 class="fw-bold text-slate-950 mb-1" style="font-size: 1.75rem; letter-spacing: -0.02em;">
                        <?= htmlspecialchars($member['name'] ?? 'Member') ?>
                    </h1>
                    <div class="text-secondary small d-flex align-items-center gap-2 flex-wrap">
                        <span><i class="bi bi-envelope text-primary me-1"></i><?= htmlspecialchars($member['email'] ?? '-') ?></span>
                        <span class="text-muted">&bull;</span>
                        <span><i class="bi bi-shield-check text-success me-1"></i>Employee ID #<?= str_pad((string)($member['id'] ?? '1'), 4, '0', STR_PAD_LEFT) ?></span>
                    </div>
                </div>
            </div>
            <div class="text-md-end">
                <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-1.5 fw-semibold mb-2 d-inline-flex align-items-center gap-1">
                    <i class="bi bi-check-circle-fill"></i>Active Record
                </span>
                <div class="text-muted small">Generated on <strong><?= date('F d, Y') ?></strong></div>
            </div>
        </div>
    </div>

    <div class="p-4 p-md-5">
        <!-- KPI Metrics -->
        <?php
            $totalHours = 0;
            foreach ($dailyReports ?? [] as $r) {
                $totalHours += (float) ($r['hours_spent'] ?? 0);
            }
        ?>
        <div class="row g-3 mb-5">
            <div class="col-sm-4">
                <div class="executive-metric-card accent-primary">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="text-muted fw-bold text-uppercase fs-8" style="letter-spacing: 0.05em;">Allocated Projects</span>
                        <div class="rounded-circle bg-primary-subtle text-primary p-2 d-inline-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                            <i class="bi bi-kanban"></i>
                        </div>
                    </div>
                    <div class="fs-2 fw-bold text-slate-950"><?= count($projects ?? []) ?></div>
                    <small class="text-muted d-block mt-2" style="font-size: 0.74rem;">Active Portfolio Assignments</small>
                </div>
            </div>

            <div class="col-sm-4">
                <div class="executive-metric-card accent-info">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="text-muted fw-bold text-uppercase fs-8" style="letter-spacing: 0.05em;">Work Reports Logged</span>
                        <div class="rounded-circle bg-info-subtle text-info p-2 d-inline-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                            <i class="bi bi-file-earmark-check"></i>
                        </div>
                    </div>
                    <div class="fs-2 fw-bold text-slate-950"><?= count($dailyReports ?? []) ?></div>
                    <small class="text-muted d-block mt-2" style="font-size: 0.74rem;">Audited Work Submissions</small>
                </div>
            </div>

            <div class="col-sm-4">
                <div class="executive-metric-card accent-success">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="text-muted fw-bold text-uppercase fs-8" style="letter-spacing: 0.05em;">Total Billable Hours</span>
                        <div class="rounded-circle bg-success-subtle text-success p-2 d-inline-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                            <i class="bi bi-stopwatch"></i>
                        </div>
                    </div>
                    <div class="fs-2 fw-bold text-success"><?= number_format($totalHours, 1) ?> <span class="fs-5 text-muted fw-normal">hrs</span></div>
                    <small class="text-muted d-block mt-2" style="font-size: 0.74rem;">Consolidated Time Effort</small>
                </div>
            </div>
        </div>

        <!-- Section 1: Assigned Projects Section -->
        <div class="executive-section-title">
            <div class="d-flex align-items-center">
                <span class="section-indicator bg-primary text-white">
                    <i class="bi bi-briefcase"></i>
                </span>
                <span>Assigned Projects & Portfolio Responsibilities (<?= count($projects ?? []) ?>)</span>
            </div>
            <span class="badge bg-primary-subtle text-primary border border-primary-subtle">Portfolio</span>
        </div>

        <?php if (empty($projects)): ?>
            <div class="p-4 text-center text-muted fst-italic border rounded-3 mb-5 bg-slate-50">
                <i class="bi bi-inbox fs-2 d-block mb-1 text-secondary"></i>
                No project memberships recorded for this user.
            </div>
        <?php else: ?>
            <div class="table-executive-wrapper mb-5">
                <div class="table-responsive">
                    <table class="table-executive">
                        <thead>
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th>Project Name</th>
                                <th>Client Organization</th>
                                <th>Assigned Role</th>
                                <th>Status</th>
                                <th class="text-end pe-4" style="width: 140px;">Completion</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($projects as $i => $proj): ?>
                                <?php
                                    $pStatus = strtoupper($proj['status'] ?? 'ACTIVE');
                                    $pBadge = match($pStatus) {
                                        'COMPLETED' => 'bg-success-subtle text-success border border-success-subtle',
                                        'ACTIVE', 'IN_PROGRESS' => 'bg-primary-subtle text-primary border border-primary-subtle',
                                        'ON_HOLD' => 'bg-warning-subtle text-warning border border-warning-subtle',
                                        default => 'bg-secondary-subtle text-secondary border border-secondary-subtle'
                                    };
                                    $pProgress = (int)($proj['progress_percentage'] ?? 0);
                                ?>
                                <tr>
                                    <td class="text-muted font-monospace"><?= $i + 1 ?></td>
                                    <td>
                                        <div class="fw-bold text-slate-900 d-flex align-items-center gap-1.5">
                                            <i class="bi bi-folder2 text-primary"></i>
                                            <a href="<?= url('/reports/project?id=' . (int)($proj['id'] ?? 0)) ?>" class="text-slate-900 text-decoration-none hover-primary">
                                                <?= htmlspecialchars($proj['project_name'] ?? '-') ?>
                                            </a>
                                        </div>
                                        <?php if (!empty($proj['project_code'])): ?>
                                            <small class="text-muted font-monospace"><?= htmlspecialchars($proj['project_code']) ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="small text-slate-800 fw-medium">
                                            <i class="bi bi-building me-1 text-muted"></i><?= htmlspecialchars($proj['client_name'] ?? '-') ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-slate-100 text-dark border px-2.5 py-1">
                                            <?= htmlspecialchars($proj['role'] ?? 'Member') ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge rounded-pill px-2.5 py-1 fw-semibold <?= $pBadge ?>">
                                            <?= htmlspecialchars(str_replace('_', ' ', $pStatus)) ?>
                                        </span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="d-flex align-items-center justify-content-end gap-2">
                                            <div class="progress flex-grow-1" style="height: 6px; min-width: 60px;">
                                                <div class="progress-bar <?= $pProgress >= 100 ? 'bg-success' : 'bg-primary' ?>" style="width: <?= $pProgress ?>%"></div>
                                            </div>
                                            <span class="small fw-bold text-slate-700" style="min-width: 32px;"><?= $pProgress ?>%</span>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>

        <!-- Section 2: Submitted Daily Work Reports Section -->
        <div class="executive-section-title">
            <div class="d-flex align-items-center">
                <span class="section-indicator bg-success text-white">
                    <i class="bi bi-journal-text"></i>
                </span>
                <span>Submitted Daily Work Audit Trail (<?= count($dailyReports ?? []) ?> Records)</span>
            </div>
            <span class="badge bg-success-subtle text-success border border-success-subtle">Productivity Logs</span>
        </div>

        <?php if (empty($dailyReports)): ?>
            <div class="p-4 text-center text-muted fst-italic border rounded-3 bg-slate-50">
                <i class="bi bi-journal-x fs-2 d-block mb-1 text-secondary"></i>
                No daily work reports submitted by this member.
            </div>
        <?php else: ?>
            <div class="table-executive-wrapper">
                <div class="table-responsive">
                    <table class="table-executive">
                        <thead>
                            <tr>
                                <th style="width: 120px;">Log Date</th>
                                <th>Project Name</th>
                                <th>Task Description</th>
                                <th style="width: 110px;">Time (Hrs)</th>
                                <th>Status</th>
                                <th class="pe-4">Detailed Work Submission</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($dailyReports as $r): ?>
                                <tr>
                                    <td>
                                        <span class="badge bg-slate-100 text-dark border font-monospace">
                                            <i class="bi bi-calendar3 me-1 text-primary"></i>
                                            <?= !empty($r['report_date']) ? date('M d, Y', strtotime($r['report_date'])) : '-' ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="fw-bold text-slate-900 d-flex align-items-center gap-1.5">
                                            <i class="bi bi-folder-check text-primary"></i>
                                            <?= htmlspecialchars($r['project_name'] ?? '-') ?>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="small fw-semibold text-slate-800">
                                            <?= htmlspecialchars($r['task_name'] ?? '-') ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge badge-hours px-2.5 py-1">
                                            <i class="bi bi-clock-fill text-warning me-1"></i>
                                            <?= htmlspecialchars($r['hours_spent'] ?? '0') ?> hrs
                                        </span>
                                    </td>
                                    <td>
                                        <?php
                                            $rSt = strtoupper($r['status'] ?? 'SUBMITTED');
                                            $rStBadge = match($rSt) {
                                                'APPROVED', 'COMPLETED' => 'bg-success-subtle text-success border border-success-subtle',
                                                'REJECTED' => 'bg-danger-subtle text-danger border border-danger-subtle',
                                                default => 'bg-primary-subtle text-primary border border-primary-subtle'
                                            };
                                        ?>
                                        <span class="badge rounded-pill px-2.5 py-1 fw-semibold <?= $rStBadge ?>">
                                            <?= htmlspecialchars($rSt) ?>
                                        </span>
                                    </td>
                                    <td class="pe-4">
                                        <div class="p-2 rounded bg-slate-50 border small text-secondary leading-relaxed">
                                            <?= htmlspecialchars($r['work_description'] ?? 'Work logged successfully.') ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>

        <!-- Footer Sign-off -->
        <div class="mt-5 pt-4 border-top d-flex justify-content-between align-items-end flex-wrap gap-4">
            <div class="text-muted small">
                <div class="fw-bold text-slate-800">MAR Project Management System &bull; Human Capital & Audit Division</div>
                <div>Generated automatically on <?= date('Y-m-d H:i:s') ?> UTC &bull; Confidential Executive Document</div>
            </div>
            <div class="text-md-end text-muted small">
                <div class="border-bottom pb-1 mb-1" style="min-width: 180px;">
                    <strong>Supervisor Review</strong>
                </div>
                <div>Authorized Signatory</div>
            </div>
        </div>
    </div>
</div>