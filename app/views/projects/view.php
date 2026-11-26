<?php
/**
 * MAR Solutions - Project View Details
 */
$pageTitle = 'Project: ' . ($project['project_name'] ?? 'Details');
$pct = (float) ($project['progress_percentage'] ?? 0);
$st = strtoupper($project['status'] ?? 'PLANNED');
?>

<div class="page-header d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <span class="badge bg-light text-dark border font-monospace"><?= htmlspecialchars($project['project_code'] ?? 'PRJ-' . $project['id']) ?></span>
            <span class="badge-status status-<?= $st ?>"><?= htmlspecialchars($project['status'] ?? 'PLANNED') ?></span>
            <?php if (!empty($project['priority'])): ?>
                <span class="badge priority-<?= strtoupper($project['priority']) ?>">
                    <i class="bi bi-flag-fill me-1"></i><?= htmlspecialchars($project['priority']) ?>
                </span>
            <?php endif; ?>
        </div>
        <h1 class="h2 fw-bold text-dark mb-0"><?= htmlspecialchars($project['project_name'] ?? 'Project') ?></h1>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="<?= url('/reports/project?id=' . (int) $project['id']) ?>" class="btn btn-outline-primary btn-sm shadow-sm">
            <i class="bi bi-file-earmark-bar-graph me-1"></i> Full Report
        </a>
        <?php if (isManager()): ?>
            <a href="<?= url('/projects/edit?id=' . (int) $project['id']) ?>" class="btn btn-outline-secondary btn-sm shadow-sm">
                <i class="bi bi-pencil me-1"></i> Edit
            </a>
        <?php endif; ?>
        <a href="<?= url('/projects') ?>" class="btn btn-outline-secondary btn-sm shadow-sm">
            <i class="bi bi-arrow-left me-1"></i> Back
        </a>
    </div>
</div>

<!-- Project Overview Card -->
<div class="card shadow-sm mb-4">
    <div class="card-body p-4">
        <!-- Progress Bar Strip -->
        <div class="d-flex align-items-center justify-content-between mb-2">
            <span class="small fw-bold text-uppercase text-muted">Overall Completion Progress</span>
            <span class="fw-bold fs-6 text-primary"><?= (int) $pct ?>%</span>
        </div>
        <div class="progress mb-4" style="height: 10px;">
            <div class="progress-bar <?= $pct >= 100 ? 'bg-success' : ($pct >= 50 ? 'bg-primary' : 'bg-warning') ?> progress-bar-striped progress-bar-animated"
                 role="progressbar" style="width: <?= $pct ?>%" aria-valuenow="<?= $pct ?>" aria-valuemin="0" aria-valuemax="100"></div>
        </div>

        <!-- Client & Reception Details Card -->
        <div class="p-3 bg-light rounded-3 mb-4 border">
            <div class="row g-3">
                <div class="col-md-6 col-lg-3">
                    <div class="text-muted small text-uppercase fw-bold">Client Organization</div>
                    <div class="fw-bold text-dark mt-1">
                        <i class="bi bi-building me-1 text-primary"></i> <?= htmlspecialchars($project['client_name'] ?? 'Direct Client') ?>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="text-muted small text-uppercase fw-bold">Client Address</div>
                    <div class="small text-secondary mt-1">
                        <i class="bi bi-geo-alt me-1 text-danger"></i>
                        <?= !empty($project['client_address']) ? htmlspecialchars($project['client_address']) : '<span class="text-muted fst-italic">Not specified</span>' ?>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="text-muted small text-uppercase fw-bold">Client Contact Details</div>
                    <div class="small text-dark mt-1">
                        <?php if (!empty($project['client_contact_person']) || !empty($project['client_contact_email']) || !empty($project['client_contact_phone'])): ?>
                            <div class="fw-semibold"><i class="bi bi-person me-1 text-secondary"></i><?= htmlspecialchars($project['client_contact_person'] ?? 'Primary Contact') ?></div>
                            <?php if (!empty($project['client_contact_email'])): ?>
                                <div class="text-muted"><i class="bi bi-envelope me-1"></i><?= htmlspecialchars($project['client_contact_email']) ?></div>
                            <?php endif; ?>
                            <?php if (!empty($project['client_contact_phone'])): ?>
                                <div class="text-muted"><i class="bi bi-telephone me-1"></i><?= htmlspecialchars($project['client_contact_phone']) ?></div>
                            <?php endif; ?>
                        <?php else: ?>
                            <span class="text-muted fst-italic">No contact details on file</span>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="text-muted small text-uppercase fw-bold">Source of Project Reception (Person Name)</div>
                    <div class="mt-1">
                        <?php if (!empty($project['reception_source'])): ?>
                            <div class="fw-bold text-slate-800 fs-6">
                                <i class="bi bi-person-badge-fill text-primary me-1"></i>
                                <?= htmlspecialchars($project['reception_source']) ?>
                            </div>
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1 mt-1 small">
                                <i class="bi bi-person-check me-1"></i>Brought Project From Client
                            </span>
                        <?php else: ?>
                            <span class="text-muted fst-italic">Not specified</span>
                        <?php endif; ?>
                        <small class="text-muted d-block mt-1" style="font-size: 0.72rem;">Person who brought the project to the company from the client</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-6 col-md-3">
                <div class="text-muted small text-uppercase fw-bold">Project Manager</div>
                <div class="fw-semibold text-dark mt-1">
                    <i class="bi bi-person-badge me-1 text-secondary"></i> <?= htmlspecialchars($project['project_manager'] ?? '—') ?>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="text-muted small text-uppercase fw-bold">Project Start Date</div>
                <div class="fw-semibold text-dark mt-1">
                    <i class="bi bi-calendar-check me-1 text-primary"></i> 
                    <?= !empty($project['start_date']) ? date('M d, Y', strtotime($project['start_date'])) : 'TBD' ?>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="text-muted small text-uppercase fw-bold">Expected Project End Date</div>
                <div class="fw-semibold text-dark mt-1">
                    <i class="bi bi-calendar-event me-1 text-warning"></i> 
                    <?= !empty($project['expected_end_date']) ? date('M d, Y', strtotime($project['expected_end_date'])) : 'TBD' ?>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="text-muted small text-uppercase fw-bold">Actual Project End Date</div>
                <div class="fw-semibold mt-1">
                    <?php if (!empty($project['actual_end_date'])): ?>
                        <span class="text-success"><i class="bi bi-flag-fill me-1"></i><?= date('M d, Y', strtotime($project['actual_end_date'])) ?></span>
                    <?php else: ?>
                        <span class="badge bg-primary-subtle text-primary">Active / Open</span>
                    <?php endif; ?>
                </div>
            </div>

            <?php if (isManager()): ?>
                <div class="col-6 col-md-3">
                    <div class="text-muted small text-uppercase fw-bold">Contract Budget</div>
                    <div class="fw-semibold text-dark mt-1">
                        <i class="bi bi-cash-stack me-1 text-success"></i>
                        <?= !empty($project['budget']) ? '$' . number_format((float) $project['budget'], 2) : '—' ?>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="text-muted small text-uppercase fw-bold">Payment Status</div>
                    <div class="fw-semibold mt-1">
                        <span class="badge bg-light text-dark border"><?= htmlspecialchars($project['payment_status'] ?? 'PENDING') ?></span>
                    </div>
                </div>
                <?php if (!empty($project['payment_date'])): ?>
                    <div class="col-6 col-md-3">
                        <div class="text-muted small text-uppercase fw-bold">Payment Date</div>
                        <div class="fw-semibold text-dark mt-1">
                            <i class="bi bi-calendar-check me-1 text-success"></i>
                            <?= date('M d, Y', strtotime($project['payment_date'])) ?>
                        </div>
                    </div>
                <?php endif; ?>
                <?php if ($project['payment_status'] === 'PARTIAL' && isset($project['remaining_amount'])): ?>
                    <div class="col-6 col-md-3">
                        <div class="text-muted small text-uppercase fw-bold">Remaining Amount</div>
                        <div class="fw-semibold text-danger mt-1">
                            <i class="bi bi-cash me-1"></i>
                            $<?= number_format((float) $project['remaining_amount'], 2) ?>
                        </div>
                    </div>
                <?php endif; ?>
                <?php if (!empty($project['remaining_payment_date'])): ?>
                    <div class="col-6 col-md-3">
                        <div class="text-muted small text-uppercase fw-bold">Remaining Payment Due</div>
                        <div class="fw-semibold text-warning mt-1">
                            <i class="bi bi-calendar-event me-1"></i>
                            <?= date('M d, Y', strtotime($project['remaining_payment_date'])) ?>
                        </div>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <div class="col-6 col-md-3">
                    <div class="text-muted small text-uppercase fw-bold">Current Status</div>
                    <div class="fw-semibold mt-1">
                        <span class="badge-status status-<?= $st ?>"><?= htmlspecialchars($project['status'] ?? 'PLANNED') ?></span>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="text-muted small text-uppercase fw-bold">Priority Level</div>
                    <div class="fw-semibold mt-1">
                        <span class="badge bg-light text-secondary border"><?= htmlspecialchars($project['priority'] ?? 'Standard') ?></span>
                    </div>
                </div>
            <?php endif; ?>

            <div class="col-6 col-md-3">
                <div class="text-muted small text-uppercase fw-bold">Executive Director</div>
                <div class="fw-semibold text-dark mt-1"><?= htmlspecialchars($project['director'] ?? '—') ?></div>
            </div>
            <div class="col-6 col-md-3">
                <div class="text-muted small text-uppercase fw-bold">Staff Coordinator</div>
                <div class="fw-semibold text-dark mt-1"><?= htmlspecialchars($project['staff_coordinator'] ?? '—') ?></div>
            </div>
        </div>

        <?php if (!empty($project['tech_stack'])): ?>
            <div class="mt-4 pt-3 border-top">
                <div class="text-muted small text-uppercase fw-bold mb-2">Technology Stack</div>
                <div class="d-flex flex-wrap gap-1">
                    <?php foreach (explode(',', $project['tech_stack']) as $t): ?>
                        <span class="badge bg-light text-dark border"><i class="bi bi-code-slash me-1 text-primary"></i><?= trim(htmlspecialchars($t)) ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <?php if (!empty($project['description']) || !empty($project['purpose']) || !empty($project['scope'])): ?>
            <div class="mt-4 pt-3 border-top">
                <div class="row g-3">
                    <?php if (!empty($project['purpose'])): ?>
                        <div class="col-12 col-md-6">
                            <strong class="text-muted small text-uppercase">Mission & Objectives</strong>
                            <p class="small text-secondary mt-1 mb-0"><?= nl2br(htmlspecialchars($project['purpose'])) ?></p>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($project['scope'])): ?>
                        <div class="col-12 col-md-6">
                            <strong class="text-muted small text-uppercase">Scope Definition</strong>
                            <p class="small text-secondary mt-1 mb-0"><?= nl2br(htmlspecialchars($project['scope'])) ?></p>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($project['description'])): ?>
                        <div class="col-12">
                            <strong class="text-muted small text-uppercase">General Description</strong>
                            <p class="small text-secondary mt-1 mb-0"><?= nl2br(htmlspecialchars($project['description'])) ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Project Modules Section -->
<div class="card shadow-sm mb-4">
    <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
        <h2 class="h6 fw-bold mb-0 text-dark">
            <i class="bi bi-boxes me-2 text-primary"></i>Modules (<?= count($modules ?? []) ?>)
        </h2>
        <?php if (isManager()): ?>
            <a href="<?= url('/modules/create?project_id=' . (int) $project['id']) ?>" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-circle me-1"></i> Add Module
            </a>
        <?php endif; ?>
    </div>
    <div class="card-body p-0">
        <?php if (empty($modules)): ?>
            <div class="p-4 text-center text-muted small">
                <i class="bi bi-inbox fs-4 d-block mb-1 text-secondary"></i>
                No modules defined for this project yet.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light text-uppercase text-muted small">
                        <tr>
                            <th class="ps-3">Module Name</th>
                            <th>Assigned Members</th>
                            <th>Module Start Date</th>
                            <th>Expected End Date</th>
                            <th>Actual End Date</th>
                            <th>Status</th>
                            <th style="width: 120px;">Progress</th>
                            <th class="text-end pe-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($modules as $mod): ?>
                            <tr>
                                <td class="ps-3 fw-bold text-dark">
                                    <a href="<?= url('/modules/view?id=' . (int) $mod['id']) ?>" class="text-dark text-decoration-none">
                                        <i class="bi bi-box me-1 text-primary"></i>
                                        <?= htmlspecialchars($mod['module_name']) ?>
                                    </a>
                                </td>
                                <td>
                                    <?php if (!empty($mod['assigned_members'])): ?>
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                                            <i class="bi bi-people-fill me-1"></i>
                                            <?= htmlspecialchars($mod['assigned_members']) ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted small fst-italic">No members assigned</span>
                                    <?php endif; ?>
                                </td>
                                <td class="small text-secondary">
                                    <i class="bi bi-calendar-event me-1 text-muted"></i>
                                    <?= !empty($mod['start_date']) ? date('M d, Y', strtotime($mod['start_date'])) : '—' ?>
                                </td>
                                <td class="small text-secondary">
                                    <i class="bi bi-calendar-check me-1 text-muted"></i>
                                    <?= !empty($mod['expected_end_date']) ? date('M d, Y', strtotime($mod['expected_end_date'])) : '—' ?>
                                </td>
                                <td class="small">
                                    <?php if (!empty($mod['actual_end_date'])): ?>
                                        <span class="text-success fw-semibold"><i class="bi bi-flag-fill me-1"></i><?= date('M d, Y', strtotime($mod['actual_end_date'])) ?></span>
                                    <?php else: ?>
                                        <span class="badge bg-light text-secondary border">Open</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php $mst = strtoupper($mod['status'] ?? 'PLANNED'); ?>
                                    <span class="badge-status status-<?= $mst ?>">
                                        <?= htmlspecialchars($mod['status'] ?? 'PLANNED') ?>
                                    </span>
                                </td>
                                <td>
                                    <?php $mpct = (float) ($mod['progress_percentage'] ?? 0); ?>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="progress flex-grow-1" style="height: 6px;">
                                            <div class="progress-bar <?= $mpct >= 100 ? 'bg-success' : 'bg-primary' ?>"
                                                 role="progressbar" style="width: <?= $mpct ?>%"></div>
                                        </div>
                                        <span class="small fw-semibold text-muted" style="min-width: 32px;"><?= (int) $mpct ?>%</span>
                                    </div>
                                </td>
                                <td class="text-end pe-3">
                                    <a href="<?= url('/modules/view?id=' . (int) $mod['id']) ?>" class="btn btn-outline-info btn-sm">
                                        Tasks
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

<!-- Project Members & Documents Row -->
<div class="row g-4">
    <!-- Project People -->
    <div class="col-12 col-lg-6">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
                <h2 class="h6 fw-bold mb-0 text-dark">
                    <i class="bi bi-people-fill me-2 text-primary"></i>Assigned Members (<?= count($people ?? []) ?>)
                </h2>
                <?php if (isManager()): ?>
                    <a href="<?= url('/project-people/assign?project_id=' . (int) $project['id']) ?>" class="btn btn-primary btn-sm">
                        <i class="bi bi-person-plus me-1"></i> Assign
                    </a>
                <?php endif; ?>
            </div>
            <div class="card-body p-0">
                <?php if (empty($people)): ?>
                    <div class="p-4 text-center text-muted small">
                        No team members assigned yet.
                    </div>
                <?php else: ?>
                    <ul class="list-group list-group-flush small">
                        <?php foreach ($people as $p): ?>
                            <li class="list-group-item d-flex align-items-center justify-content-between px-3 py-2">
                                <div>
                                    <div class="fw-bold text-dark">
                                        <i class="bi bi-person-circle text-primary me-1"></i>
                                        <?= htmlspecialchars($p['user_name'] ?? 'Member') ?>
                                    </div>
                                    <div class="text-muted fs-8">
                                        <?= htmlspecialchars($p['role'] ?? 'Contributor') ?>
                                        <?php if (!empty($p['responsibility'])): ?>
                                            &bull; <?= htmlspecialchars($p['responsibility']) ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <span class="badge bg-light text-muted border">
                                    <?= htmlspecialchars($p['assigned_date'] ?? date('Y-m-d')) ?>
                                </span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Project Documents -->
    <div class="col-12 col-lg-6">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
                <h2 class="h6 fw-bold mb-0 text-dark">
                    <i class="bi bi-folder2-open me-2 text-primary"></i>Documents & Assets (<?= count($documents ?? []) ?>)
                </h2>
                <a href="<?= url('/documents/upload?project_id=' . (int) $project['id']) ?>" class="btn btn-primary btn-sm">
                    <i class="bi bi-upload me-1"></i> Upload
                </a>
            </div>
            <div class="card-body p-0">
                <?php if (empty($documents)): ?>
                    <div class="p-4 text-center text-muted small">
                        No documents uploaded for this project.
                    </div>
                <?php else: ?>
                    <ul class="list-group list-group-flush small">
                        <?php foreach ($documents as $doc): ?>
                            <li class="list-group-item d-flex align-items-center justify-content-between px-3 py-2">
                                <div>
                                    <div class="fw-bold text-dark text-truncate" style="max-width: 250px;">
                                        <i class="bi bi-file-earmark-text text-secondary me-1"></i>
                                        <?= htmlspecialchars($doc['document_name'] ?? $doc['original_name'] ?? 'File') ?>
                                    </div>
                                    <div class="text-muted fs-8">
                                        <?= htmlspecialchars($doc['file_type'] ?? 'document') ?> &bull; <?= htmlspecialchars($doc['created_at'] ?? '') ?>
                                    </div>
                                </div>
                                <div>
                                    <a href="<?= asset($doc['file_path']) ?>" target="_blank" class="btn btn-outline-secondary btn-sm py-0 px-2 fs-8">
                                        Open
                                    </a>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>