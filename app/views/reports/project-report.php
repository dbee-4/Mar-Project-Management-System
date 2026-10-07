<?php
$pageTitle = 'Executive Project Audit - ' . ($project['project_name'] ?? '');
$status = strtoupper($project['status'] ?? 'ACTIVE');
$badgeClass = match($status) {
    'COMPLETED' => 'bg-success text-white shadow-sm',
    'ACTIVE', 'IN_PROGRESS' => 'bg-primary text-white shadow-sm',
    'ON_HOLD' => 'bg-warning text-dark shadow-sm',
    default => 'bg-secondary text-white shadow-sm'
};
$progress = (int) ($project['progress_percentage'] ?? 0);
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3 d-print-none">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="<?= url('/dashboard') ?>" class="text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="<?= url('/reports') ?>" class="text-decoration-none">Reports & Audits</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($project['project_name'] ?? 'Project') ?></li>
            </ol>
        </nav>
        <h2 class="fw-bold mb-0 text-slate-900 d-flex align-items-center gap-2">
            <i class="bi bi-file-earmark-bar-graph-fill text-primary"></i>
            Executive Project Audit Report
        </h2>
        <p class="text-muted small mb-0">Consolidated analytics of scope governance, personnel assignments, module milestones, and work audits.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= url('/reports') ?>" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2 shadow-sm">
            <i class="bi bi-arrow-left"></i>
            <span>Back to Reports</span>
        </a>
        <a href="<?= url('/projects/view?id=' . (int)($project['id'] ?? 0)) ?>" class="btn btn-light border text-slate-800 d-inline-flex align-items-center gap-2 shadow-sm">
            <i class="bi bi-kanban"></i>
            <span>Project Board</span>
        </a>
        <button type="button" class="btn btn-primary d-inline-flex align-items-center gap-2 shadow-sm" onclick="window.print()">
            <i class="bi bi-printer-fill"></i>
            <span>Print / Export PDF</span>
        </button>
    </div>
</div>

<div class="executive-report-wrapper mb-5 print-card">
    <!-- Executive Header Banner -->
    <div class="executive-header-banner">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-4">
            <div style="max-width: 720px;">
                <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                    <span class="badge bg-slate-900 text-white px-3 py-1 font-monospace fs-8 letter-spacing">EXECUTIVE AUDIT</span>
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1 font-monospace fs-8">
                        <?= htmlspecialchars($project['project_code'] ?? 'PRJ-' . ($project['id'] ?? '0')) ?>
                    </span>
                    <span class="badge bg-light text-secondary border fs-8">
                        <i class="bi bi-shield-check text-success me-1"></i>Verified Record
                    </span>
                </div>
                <h1 class="fw-bold text-slate-950 mb-2" style="font-size: 1.85rem; letter-spacing: -0.02em;">
                    <?= htmlspecialchars($project['project_name'] ?? 'Project') ?>
                </h1>
                <p class="text-secondary small mb-0 leading-relaxed">
                    Client Organization: <strong class="text-dark fw-bold"><?= htmlspecialchars($project['client_name'] ?? 'Direct Client') ?></strong>
                    <?php if (!empty($project['client_address'])): ?>
                        <span class="mx-1 text-muted">&bull;</span>
                        <i class="bi bi-geo-alt-fill text-danger me-1"></i><?= htmlspecialchars($project['client_address']) ?>
                    <?php endif; ?>
                </p>
            </div>
            <div class="text-md-end">
                <span class="badge rounded-pill px-3 py-2 fw-semibold fs-6 mb-2 d-inline-flex align-items-center gap-1.5 <?= $badgeClass ?>">
                    <i class="bi bi-circle-fill" style="font-size: 0.55rem;"></i>
                    <?= htmlspecialchars(str_replace('_', ' ', $status)) ?>
                </span>
                <div class="text-muted small mt-1">
                    <i class="bi bi-calendar3 me-1"></i>Report Audit Date: <strong><?= date('F d, Y') ?></strong>
                </div>
                <div class="text-muted small" style="font-size: 0.75rem;">Audit ID: #AUD-<?= str_pad((string)($project['id'] ?? '1'), 5, '0', STR_PAD_LEFT) ?>-<?= date('Ym') ?></div>
            </div>
        </div>
    </div>

    <div class="p-4 p-md-5">
        <!-- Analytical KPI Highlights -->
        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-lg-3">
                <div class="executive-metric-card accent-primary">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="text-muted fw-bold text-uppercase fs-8" style="letter-spacing: 0.05em;">Execution Progress</span>
                        <div class="rounded-circle bg-primary-subtle text-primary p-2 d-inline-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                            <i class="bi bi-speedometer2"></i>
                        </div>
                    </div>
                    <div class="fs-2 fw-bold text-slate-950"><?= $progress ?>%</div>
                    <div class="progress mt-2" style="height: 6px;">
                        <div class="progress-bar <?= $progress >= 100 ? 'bg-success' : 'bg-primary' ?>" role="progressbar" style="width: <?= $progress ?>%"></div>
                    </div>
                    <small class="text-muted d-block mt-2" style="font-size: 0.74rem;">Overall Milestone Completion</small>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3">
                <div class="executive-metric-card accent-info">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="text-muted fw-bold text-uppercase fs-8" style="letter-spacing: 0.05em;">Project Modules</span>
                        <div class="rounded-circle bg-info-subtle text-info p-2 d-inline-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                            <i class="bi bi-boxes"></i>
                        </div>
                    </div>
                    <div class="fs-2 fw-bold text-slate-950"><?= count($modules ?? []) ?></div>
                    <div class="small text-muted mt-2 d-flex align-items-center gap-1">
                        <i class="bi bi-check2-circle text-success"></i>
                        <span>Defined Feature Modules</span>
                    </div>
                    <small class="text-muted d-block mt-1" style="font-size: 0.74rem;">Tracked Architecture Components</small>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3">
                <div class="executive-metric-card accent-purple">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="text-muted fw-bold text-uppercase fs-8" style="letter-spacing: 0.05em;">Total Tasks</span>
                        <div class="rounded-circle bg-purple-subtle text-purple p-2 d-inline-flex align-items-center justify-content-center" style="width: 32px; height: 32px; background: #f3e8ff; color: #7e22ce;">
                            <i class="bi bi-check2-square"></i>
                        </div>
                    </div>
                    <div class="fs-2 fw-bold text-slate-950"><?= count($tasks ?? []) ?></div>
                    <div class="small text-muted mt-2 d-flex align-items-center gap-1">
                        <i class="bi bi-diagram-3 text-primary"></i>
                        <span>Scheduled Work Packages</span>
                    </div>
                    <small class="text-muted d-block mt-1" style="font-size: 0.74rem;">Assigned deliverables & items</small>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3">
                <div class="executive-metric-card accent-success">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="text-muted fw-bold text-uppercase fs-8" style="letter-spacing: 0.05em;">Human Resources</span>
                        <div class="rounded-circle bg-success-subtle text-success p-2 d-inline-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                            <i class="bi bi-people-fill"></i>
                        </div>
                    </div>
                    <div class="fs-2 fw-bold text-slate-950"><?= count($people ?? []) ?></div>
                    <div class="small text-muted mt-2 d-flex align-items-center gap-1">
                        <i class="bi bi-person-check text-success"></i>
                        <span>Active Team Members</span>
                    </div>
                    <small class="text-muted d-block mt-1" style="font-size: 0.74rem;">Allocated personnel matrix</small>
                </div>
            </div>
        </div>

        <!-- Executive Governance & Project Specification Matrix -->
        <div class="executive-section-title">
            <div class="d-flex align-items-center">
                <span class="section-indicator bg-primary-subtle text-primary">
                    <i class="bi bi-shield-shaded"></i>
                </span>
                <span>Executive Governance & Project Specifications</span>
            </div>
            <span class="badge bg-light text-muted border fs-8">Audit Overview</span>
        </div>

        <div class="row g-3 mb-5">
            <!-- Client & Contacts Box -->
            <div class="col-md-6 col-lg-3">
                <div class="executive-spec-card">
                    <div class="spec-label"><i class="bi bi-building me-1 text-primary"></i>Client Details</div>
                    <div class="spec-value mb-1"><?= htmlspecialchars($project['client_name'] ?? 'Direct Client') ?></div>
                    <?php if (!empty($project['client_address'])): ?>
                        <div class="text-muted small mb-2">
                            <i class="bi bi-geo-alt me-1 text-danger"></i><?= htmlspecialchars($project['client_address']) ?>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($project['client_contact_person']) || !empty($project['client_contact_email']) || !empty($project['client_contact_phone'])): ?>
                        <div class="pt-2 border-top small">
                            <div class="fw-semibold text-slate-800"><i class="bi bi-person me-1 text-secondary"></i><?= htmlspecialchars($project['client_contact_person'] ?? 'Contact') ?></div>
                            <?php if (!empty($project['client_contact_email'])): ?>
                                <div class="text-muted"><i class="bi bi-envelope me-1"></i><?= htmlspecialchars($project['client_contact_email']) ?></div>
                            <?php endif; ?>
                            <?php if (!empty($project['client_contact_phone'])): ?>
                                <div class="text-muted"><i class="bi bi-telephone me-1"></i><?= htmlspecialchars($project['client_contact_phone']) ?></div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Source of Reception Box (Person Name Highlighted) -->
            <div class="col-md-6 col-lg-3">
                <div class="executive-spec-card" style="border-top: 3px solid #4f46e5; background: linear-gradient(180deg, #fafafa 0%, #ffffff 100%);">
                    <div class="spec-label text-primary">
                        <i class="bi bi-person-badge-fill me-1"></i>Source of Project Reception
                    </div>
                    <div class="spec-value text-slate-900 fs-6 mt-1 mb-1">
                        <?php if (!empty($project['reception_source'])): ?>
                            <div class="fw-bold text-primary">
                                <?= htmlspecialchars($project['reception_source']) ?>
                            </div>
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1 mt-1 small">
                                <i class="bi bi-check-circle-fill me-1"></i>Project Referrer
                            </span>
                        <?php else: ?>
                            <span class="text-muted fst-italic">Not specified</span>
                        <?php endif; ?>
                    </div>
                    <small class="text-muted d-block mt-2" style="font-size: 0.72rem; line-height: 1.35;">
                        Person who brought the project to the company from the client.
                    </small>
                </div>
            </div>

            <!-- Leadership Team Box -->
            <div class="col-md-6 col-lg-3">
                <div class="executive-spec-card">
                    <div class="spec-label"><i class="bi bi-people me-1 text-primary"></i>Project Leadership</div>
                    <div class="small mb-1">
                        <span class="text-muted d-block" style="font-size: 0.72rem;">Project Manager</span>
                        <strong class="text-slate-900"><?= htmlspecialchars($project['project_manager'] ?? '—') ?></strong>
                    </div>
                    <div class="small mb-1">
                        <span class="text-muted d-block" style="font-size: 0.72rem;">Executive Director</span>
                        <strong class="text-slate-900"><?= htmlspecialchars($project['director'] ?? '—') ?></strong>
                    </div>
                    <div class="small">
                        <span class="text-muted d-block" style="font-size: 0.72rem;">Staff Coordinator</span>
                        <strong class="text-slate-900"><?= htmlspecialchars($project['staff_coordinator'] ?? '—') ?></strong>
                    </div>
                </div>
            </div>

            <!-- Timeline Box -->
            <div class="col-md-6 col-lg-3">
                <div class="executive-spec-card">
                    <div class="spec-label"><i class="bi bi-calendar-range me-1 text-primary"></i>Audit Timeline</div>
                    <div class="small mb-1">
                        <span class="text-muted d-block" style="font-size: 0.72rem;">Project Start Date</span>
                        <strong class="text-slate-900"><i class="bi bi-play-circle me-1 text-primary"></i><?= !empty($project['start_date']) ? date('M d, Y', strtotime($project['start_date'])) : 'TBD' ?></strong>
                    </div>
                    <div class="small mb-1">
                        <span class="text-muted d-block" style="font-size: 0.72rem;">Expected Project End Date</span>
                        <strong class="text-slate-900"><i class="bi bi-flag me-1 text-warning"></i><?= !empty($project['expected_end_date']) ? date('M d, Y', strtotime($project['expected_end_date'])) : 'TBD' ?></strong>
                    </div>
                    <div class="small">
                        <span class="text-muted d-block" style="font-size: 0.72rem;">Actual Project End Date</span>
                        <?php if (!empty($project['actual_end_date'])): ?>
                            <span class="badge bg-success-subtle text-success border border-success-subtle fw-bold">
                                <i class="bi bi-check-circle-fill me-1"></i><?= date('M d, Y', strtotime($project['actual_end_date'])) ?>
                            </span>
                        <?php else: ?>
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                                <i class="bi bi-clock-history me-1"></i>In Progress / Active
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <?php if (isManager()): ?>
                <div class="col-12">
                    <div class="p-3 bg-light rounded-3 border d-flex flex-wrap align-items-center justify-content-between gap-3">
                        <div class="d-flex align-items-center gap-4 flex-wrap">
                            <div>
                                <span class="text-muted small d-block">Contract Budget:</span>
                                <strong class="fs-6 text-success"><i class="bi bi-cash-stack me-1"></i><?= !empty($project['budget']) ? '$' . number_format((float) $project['budget'], 2) : 'Unspecified' ?></strong>
                            </div>
                            <div>
                                <span class="text-muted small d-block">Payment Status:</span>
                                <span class="badge bg-white text-dark border px-2.5 py-1 fw-bold"><?= htmlspecialchars($project['payment_status'] ?? 'PENDING') ?></span>
                            </div>
                            <div>
                                <span class="text-muted small d-block">Project Classification:</span>
                                <span class="badge bg-white text-primary border px-2.5 py-1 fw-bold"><?= htmlspecialchars($project['project_type'] ?? 'STANDARD') ?></span>
                            </div>
                        </div>
                        <?php if (!empty($project['tech_stack'])): ?>
                            <div class="d-flex align-items-center gap-1 flex-wrap">
                                <span class="text-muted small me-1">Tech Stack:</span>
                                <?php foreach (explode(',', $project['tech_stack']) as $t): ?>
                                    <span class="badge bg-white text-slate-800 border fs-8"><i class="bi bi-code-slash text-primary me-1"></i><?= trim(htmlspecialchars($t)) ?></span>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (!empty($project['description'])): ?>
                <div class="col-12">
                    <div class="p-3 rounded-3 border-start border-4 border-primary bg-slate-50 small">
                        <strong class="text-slate-900 d-block mb-1">Executive Scope & Summary:</strong>
                        <p class="text-secondary mb-0 leading-relaxed"><?= nl2br(htmlspecialchars($project['description'])) ?></p>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Section 1: Assigned Personnel Table -->
        <div class="executive-section-title">
            <div class="d-flex align-items-center">
                <span class="section-indicator bg-primary text-white">
                    <i class="bi bi-people"></i>
                </span>
                <span>Project Personnel Matrix (<?= count($people ?? []) ?> Assigned)</span>
            </div>
            <span class="badge bg-primary-subtle text-primary border border-primary-subtle">Resource Allocation</span>
        </div>

        <?php if (empty($people)): ?>
            <div class="p-4 text-center text-muted fst-italic border rounded-3 mb-5 bg-slate-50">
                <i class="bi bi-person-x fs-2 d-block mb-1 text-secondary"></i>
                No team personnel recorded under this project yet.
            </div>
        <?php else: ?>
            <div class="table-executive-wrapper mb-5">
                <div class="table-responsive">
                    <table class="table-executive">
                        <thead>
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th>Personnel Member</th>
                                <th>Email Address</th>
                                <th>Assigned Role</th>
                                <th>Assignment Date</th>
                                <th class="text-end pe-4">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($people as $i => $p): ?>
                                <tr>
                                    <td class="text-muted font-monospace"><?= $i + 1 ?></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2.5">
                                            <div class="rounded-circle bg-primary-subtle text-primary fw-bold d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; font-size: 0.8rem;">
                                                <?= strtoupper(substr($p['user_name'] ?? 'U', 0, 1)) ?>
                                            </div>
                                            <div>
                                                <div class="fw-bold text-slate-900"><?= htmlspecialchars($p['user_name'] ?? '-') ?></div>
                                                <?php if (!empty($p['responsibility'])): ?>
                                                    <small class="text-muted d-block" style="font-size: 0.74rem;"><?= htmlspecialchars($p['responsibility']) ?></small>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="text-muted small">
                                            <i class="bi bi-envelope me-1"></i><?= htmlspecialchars($p['user_email'] ?? '—') ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-slate-100 text-dark border px-2.5 py-1">
                                            <i class="bi bi-person-badge text-primary me-1"></i><?= htmlspecialchars($p['role'] ?? 'Member') ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="small text-slate-700">
                                            <i class="bi bi-calendar3 me-1 text-muted"></i>
                                            <?= !empty($p['assigned_date']) ? date('M d, Y', strtotime($p['assigned_date'])) : '—' ?>
                                        </span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                                            <i class="bi bi-check-circle-fill me-1"></i>Active
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>

        <!-- Section 2: Modules Breakdown Table -->
        <div class="executive-section-title">
            <div class="d-flex align-items-center">
                <span class="section-indicator bg-info text-white">
                    <i class="bi bi-boxes"></i>
                </span>
                <span>Project Modules & Milestones (<?= count($modules ?? []) ?> Tracked)</span>
            </div>
            <span class="badge bg-info-subtle text-info border border-info-subtle">Milestone Breakdown</span>
        </div>

        <?php if (empty($modules)): ?>
            <div class="p-4 text-center text-muted fst-italic border rounded-3 mb-5 bg-slate-50">
                <i class="bi bi-inbox fs-2 d-block mb-1 text-secondary"></i>
                No modules defined for this project.
            </div>
        <?php else: ?>
            <div class="table-executive-wrapper mb-5">
                <div class="table-responsive">
                    <table class="table-executive">
                        <thead>
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th>Module Name</th>
                                <th>Assigned Members</th>
                                <th>Module Start Date</th>
                                <th>Expected Module End Date</th>
                                <th>Actual Module End Date</th>
                                <th>Status</th>
                                <th class="text-end pe-4" style="width: 140px;">Progress</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($modules as $i => $mod): ?>
                                <?php
                                    $modStatus = strtoupper($mod['status'] ?? 'PLANNED');
                                    $modBadge = match($modStatus) {
                                        'COMPLETED' => 'bg-success-subtle text-success border border-success-subtle',
                                        'IN_PROGRESS' => 'bg-primary-subtle text-primary border border-primary-subtle',
                                        'ON_HOLD' => 'bg-warning-subtle text-warning border border-warning-subtle',
                                        default => 'bg-secondary-subtle text-secondary border border-secondary-subtle'
                                    };
                                    $modProgress = (float)($mod['progress_percentage'] ?? 0);
                                ?>
                                <tr>
                                    <td class="text-muted font-monospace"><?= $i + 1 ?></td>
                                    <td>
                                        <div class="fw-bold text-slate-900 d-flex align-items-center gap-1.5">
                                            <i class="bi bi-box text-primary"></i>
                                            <?= htmlspecialchars($mod['module_name'] ?? '-') ?>
                                        </div>
                                        <?php if (!empty($mod['description'])): ?>
                                            <small class="text-muted d-block text-truncate" style="max-width: 260px; font-size: 0.74rem;">
                                                <?= htmlspecialchars($mod['description']) ?>
                                            </small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if (!empty($mod['assigned_members'])): ?>
                                            <div class="d-flex flex-wrap gap-1">
                                                <?php foreach (explode(',', $mod['assigned_members']) as $mName): ?>
                                                    <span class="executive-chip executive-chip-primary">
                                                        <i class="bi bi-person-fill"></i><?= htmlspecialchars(trim($mName)) ?>
                                                    </span>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php else: ?>
                                            <span class="text-muted small fst-italic">Unassigned</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="small text-slate-800">
                                            <i class="bi bi-calendar3 me-1 text-muted"></i>
                                            <?= !empty($mod['start_date']) ? date('M d, Y', strtotime($mod['start_date'])) : '<span class="text-muted">TBD</span>' ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="small text-slate-800">
                                            <i class="bi bi-calendar-event me-1 text-muted"></i>
                                            <?= !empty($mod['expected_end_date']) ? date('M d, Y', strtotime($mod['expected_end_date'])) : '<span class="text-muted">TBD</span>' ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if (!empty($mod['actual_end_date'])): ?>
                                            <span class="badge bg-success-subtle text-success border border-success-subtle fw-bold">
                                                <i class="bi bi-check-circle-fill me-1"></i><?= date('M d, Y', strtotime($mod['actual_end_date'])) ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-light text-secondary border">Open</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge rounded-pill px-2.5 py-1 fw-semibold <?= $modBadge ?>">
                                            <?= htmlspecialchars(str_replace('_', ' ', $modStatus)) ?>
                                        </span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="d-flex align-items-center justify-content-end gap-2">
                                            <div class="progress flex-grow-1" style="height: 6px; min-width: 60px;">
                                                <div class="progress-bar <?= $modProgress >= 100 ? 'bg-success' : 'bg-primary' ?>" style="width: <?= $modProgress ?>%"></div>
                                            </div>
                                            <span class="small fw-bold text-slate-700" style="min-width: 32px;"><?= (int)$modProgress ?>%</span>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>

        <!-- Section 3: Tasks Execution Table -->
        <div class="executive-section-title">
            <div class="d-flex align-items-center">
                <span class="section-indicator bg-purple text-white" style="background: #7e22ce;">
                    <i class="bi bi-list-check"></i>
                </span>
                <span>Work Packages & Task Deliverables (<?= count($tasks ?? []) ?>)</span>
            </div>
            <span class="badge bg-light text-muted border">Execution Velocity</span>
        </div>

        <?php if (empty($tasks)): ?>
            <div class="p-4 text-center text-muted fst-italic border rounded-3 mb-5 bg-slate-50">
                <i class="bi bi-check2-circle fs-2 d-block mb-1 text-secondary"></i>
                No tasks logged under this project.
            </div>
        <?php else: ?>
            <div class="table-executive-wrapper mb-5">
                <div class="table-responsive">
                    <table class="table-executive">
                        <thead>
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th>Task Deliverable</th>
                                <th>Parent Module</th>
                                <th>Assigned Member</th>
                                <th>Est. Duration</th>
                                <th>Task Status</th>
                                <th class="text-end pe-4" style="width: 140px;">Completion</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($tasks as $i => $t): ?>
                                <?php
                                    $tStatus = strtoupper($t['status'] ?? 'PLANNED');
                                    $tBadge = match($tStatus) {
                                        'COMPLETED' => 'bg-success-subtle text-success border border-success-subtle',
                                        'IN_PROGRESS' => 'bg-primary-subtle text-primary border border-primary-subtle',
                                        'ON_HOLD' => 'bg-warning-subtle text-warning border border-warning-subtle',
                                        default => 'bg-secondary-subtle text-secondary border border-secondary-subtle'
                                    };
                                    $tProgress = (int)($t['progress_percentage'] ?? 0);
                                ?>
                                <tr>
                                    <td class="text-muted font-monospace"><?= $i + 1 ?></td>
                                    <td>
                                        <div class="fw-bold text-slate-900"><?= htmlspecialchars($t['task_name'] ?? '-') ?></div>
                                    </td>
                                    <td>
                                        <span class="badge bg-slate-100 text-dark border">
                                            <i class="bi bi-box me-1 text-primary"></i><?= htmlspecialchars($t['module_name'] ?? '-') ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="executive-chip">
                                            <i class="bi bi-person-fill text-secondary"></i>
                                            <?= htmlspecialchars($t['user_name'] ?? 'Unassigned') ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="small text-muted">
                                            <i class="bi bi-stopwatch me-1"></i><?= htmlspecialchars($t['expected_duration'] ?? '—') ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge rounded-pill px-2.5 py-1 fw-semibold <?= $tBadge ?>">
                                            <?= htmlspecialchars(str_replace('_', ' ', $tStatus)) ?>
                                        </span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="d-flex align-items-center justify-content-end gap-2">
                                            <div class="progress flex-grow-1" style="height: 6px; min-width: 60px;">
                                                <div class="progress-bar <?= $tProgress >= 100 ? 'bg-success' : 'bg-primary' ?>" style="width: <?= $tProgress ?>%"></div>
                                            </div>
                                            <span class="small fw-bold text-slate-700" style="min-width: 32px;"><?= $tProgress ?>%</span>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>

        <!-- Section 4: Daily Work Logs & Audit Submissions -->
        <div class="executive-section-title">
            <div class="d-flex align-items-center">
                <span class="section-indicator bg-success text-white">
                    <i class="bi bi-clock-history"></i>
                </span>
                <span>Audit Work Submissions & Daily Logs (<?= count($dailyReports ?? []) ?> Records)</span>
            </div>
            <span class="badge bg-success-subtle text-success border border-success-subtle">Productivity Trail</span>
        </div>

        <?php if (empty($dailyReports)): ?>
            <div class="p-4 text-center text-muted fst-italic border rounded-3 bg-slate-50">
                <i class="bi bi-journal-x fs-2 d-block mb-1 text-secondary"></i>
                No daily work reports logged for this project yet.
            </div>
        <?php else: ?>
            <div class="table-executive-wrapper">
                <div class="table-responsive">
                    <table class="table-executive">
                        <thead>
                            <tr>
                                <th style="width: 120px;">Log Date</th>
                                <th>Reporting Member</th>
                                <th>Associated Task</th>
                                <th style="width: 110px;">Hours</th>
                                <th>Submission Status</th>
                                <th class="pe-4">Detailed Description / Deliverable</th>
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
                                            <div class="rounded-circle bg-light border text-primary fw-bold d-inline-flex align-items-center justify-content-center" style="width: 24px; height: 24px; font-size: 0.72rem;">
                                                <?= strtoupper(substr($r['user_name'] ?? 'M', 0, 1)) ?>
                                            </div>
                                            <span><?= htmlspecialchars($r['user_name'] ?? '-') ?></span>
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

        <!-- Footer Sign-off (for executive print and official record) -->
        <div class="mt-5 pt-4 border-top d-flex justify-content-between align-items-end flex-wrap gap-4">
            <div class="text-muted small">
                <div class="fw-bold text-slate-800">MAR Project Management System &bull; Governance & Audit Division</div>
                <div>Generated automatically on <?= date('Y-m-d H:i:s') ?> UTC &bull; Confidential Executive Document</div>
            </div>
            <div class="text-md-end text-muted small">
                <div class="border-bottom pb-1 mb-1" style="min-width: 180px;">
                    <strong>Executive Approval</strong>
                </div>
                <div>Signature & Official Stamp</div>
            </div>
        </div>
    </div>
</div>