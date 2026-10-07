<?php
$pageTitle = 'Analytical Reports & Audits';

// Calculate summary stats
$totalProjects = count($projects);
$inProgressCount = 0;
$completedCount = 0;
foreach ($projects as $p) {
    $st = strtoupper($p['status'] ?? '');
    if ($st === 'COMPLETED') {
        $completedCount++;
    } else {
        $inProgressCount++;
    }
}
$totalMembers = count($members);
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="<?= url('/dashboard') ?>" class="text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Reports & Audits</li>
            </ol>
        </nav>
        <h2 class="fw-bold mb-0 text-slate-900 d-flex align-items-center gap-2">
            <i class="bi bi-graph-up-arrow text-primary"></i>
            Executive Analytics & Audit Center
        </h2>
        <p class="text-muted small mb-0">Generate comprehensive project milestone audits, personnel productivity assessments, and consolidated work logs.</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <div class="btn-group btn-group-sm shadow-sm" role="group">
            <a href="<?= url('/reports?filter=my') ?>" class="btn <?= ($filter ?? '') === 'my' ? 'btn-primary' : 'btn-outline-secondary' ?>">
                <i class="bi bi-person-check-fill me-1"></i> My Projects (<?= (int) ($myProjectsCount ?? 0) ?>)
            </a>
            <a href="<?= url('/reports?filter=all') ?>" class="btn <?= ($filter ?? '') === 'all' ? 'btn-primary' : 'btn-outline-secondary' ?>">
                <i class="bi bi-collection me-1"></i> All Projects (<?= (int) ($allProjectsCount ?? 0) ?>)
            </a>
        </div>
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

<!-- Analytical KPI Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="executive-metric-card accent-primary">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="text-muted fw-bold text-uppercase fs-8" style="letter-spacing: 0.05em;">Total Portfolio</span>
                <div class="rounded-circle bg-primary-subtle text-primary p-2 d-inline-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                    <i class="bi bi-kanban"></i>
                </div>
            </div>
            <div class="fs-2 fw-bold text-slate-950"><?= $totalProjects ?></div>
            <small class="text-muted d-block mt-2" style="font-size: 0.74rem;">Projects Registered for Audit</small>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="executive-metric-card accent-info">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="text-muted fw-bold text-uppercase fs-8" style="letter-spacing: 0.05em;">In Progress</span>
                <div class="rounded-circle bg-info-subtle text-info p-2 d-inline-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                    <i class="bi bi-hourglass-split"></i>
                </div>
            </div>
            <div class="fs-2 fw-bold text-slate-950"><?= $inProgressCount ?></div>
            <small class="text-muted d-block mt-2" style="font-size: 0.74rem;">Active Delivery Milestones</small>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="executive-metric-card accent-success">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="text-muted fw-bold text-uppercase fs-8" style="letter-spacing: 0.05em;">Completed</span>
                <div class="rounded-circle bg-success-subtle text-success p-2 d-inline-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                    <i class="bi bi-check2-all"></i>
                </div>
            </div>
            <div class="fs-2 fw-bold text-slate-950"><?= $completedCount ?></div>
            <small class="text-muted d-block mt-2" style="font-size: 0.74rem;">Delivered & Finalized Scope</small>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="executive-metric-card accent-purple">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="text-muted fw-bold text-uppercase fs-8" style="letter-spacing: 0.05em;">Audited Members</span>
                <div class="rounded-circle bg-purple-subtle text-purple p-2 d-inline-flex align-items-center justify-content-center" style="width: 32px; height: 32px; background: #f3e8ff; color: #7e22ce;">
                    <i class="bi bi-people-fill"></i>
                </div>
            </div>
            <div class="fs-2 fw-bold text-slate-950"><?= $totalMembers ?></div>
            <small class="text-muted d-block mt-2" style="font-size: 0.74rem;">Active Team Contributors</small>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Project Reports Table Panel -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
            <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-circle bg-primary-subtle text-primary p-2 d-inline-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                        <i class="bi bi-file-earmark-bar-graph"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-0 text-slate-800">
                            <?= isTeamMember() && ($filter ?? '') === 'my' ? 'My Assigned Project Audits' : 'Project Performance Audits' ?>
                        </h5>
                        <small class="text-muted">Consolidated milestones, personnel matrix, and delivery audit</small>
                    </div>
                </div>
                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2"><?= count($projects) ?> Projects</span>
            </div>

            <?php if (empty($projects)): ?>
                <div class="text-center py-5 px-3">
                    <div class="rounded-circle bg-light text-secondary d-inline-flex align-items-center justify-content-center mb-3" style="width: 56px; height: 56px;">
                        <i class="bi bi-inbox fs-3"></i>
                    </div>
                    <h6 class="fw-bold text-slate-800 mb-1">No Projects Available</h6>
                    <p class="text-muted small mb-0">No project records found under the current filter selection.</p>
                </div>
            <?php else: ?>
                <div class="table-executive-wrapper" style="border: none; border-radius: 0;">
                    <div class="table-responsive">
                        <table class="table-executive">
                            <thead>
                                <tr>
                                    <th class="ps-4">Project Information</th>
                                    <th>Client Organization</th>
                                    <th>Audit Status</th>
                                    <th style="width: 140px;">Completion</th>
                                    <th class="text-end pe-4" style="width: 150px;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($projects as $project): ?>
                                    <?php
                                        $status = strtoupper($project['status'] ?? 'ACTIVE');
                                        $badgeClass = match($status) {
                                            'COMPLETED' => 'bg-success-subtle text-success border border-success-subtle',
                                            'ACTIVE', 'IN_PROGRESS' => 'bg-primary-subtle text-primary border border-primary-subtle',
                                            'ON_HOLD' => 'bg-warning-subtle text-warning border border-warning-subtle',
                                            default => 'bg-secondary-subtle text-secondary border border-secondary-subtle'
                                        };
                                        $progress = (int) ($project['progress_percentage'] ?? 0);
                                    ?>
                                    <tr>
                                        <td class="ps-4">
                                            <div class="fw-bold text-slate-900">
                                                <a href="<?= url('/reports/project?id=' . (int) $project['id']) ?>" class="text-slate-900 text-decoration-none hover-primary">
                                                    <?= htmlspecialchars($project['project_name'] ?? 'Project') ?>
                                                </a>
                                            </div>
                                            <div class="d-flex align-items-center gap-1.5 mt-1 flex-wrap">
                                                <span class="badge bg-slate-100 text-dark border font-monospace fs-8">
                                                    <?= htmlspecialchars($project['project_code'] ?? 'PRJ-' . $project['id']) ?>
                                                </span>
                                                <?php if (!empty($project['reception_source'])): ?>
                                                    <span class="badge bg-light text-secondary border fs-8" title="Person who brought project">
                                                        <i class="bi bi-person-check text-primary me-1"></i><?= htmlspecialchars($project['reception_source']) ?>
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="text-slate-800 fw-semibold small d-block">
                                                <i class="bi bi-building me-1 text-primary"></i><?= htmlspecialchars($project['client_name'] ?? 'Direct Client') ?>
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
                                                <span class="small fw-bold text-slate-800" style="min-width: 32px;"><?= $progress ?>%</span>
                                            </div>
                                        </td>
                                        <td class="text-end pe-4">
                                            <a href="<?= url('/reports/project?id=' . (int) $project['id']) ?>" class="btn btn-sm btn-primary d-inline-flex align-items-center gap-1.5 shadow-sm">
                                                <i class="bi bi-file-earmark-bar-graph"></i>
                                                <span>Audit Report</span>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Team Member Audits Panel -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
            <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-circle bg-primary-subtle text-primary p-2 d-inline-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                        <i class="bi bi-person-lines-fill"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-0 text-slate-800"><?= isTeamMember() ? 'My Audit' : 'Team Member Audits' ?></h5>
                        <small class="text-muted"><?= isTeamMember() ? 'Personal performance & logged hours' : 'Individual productivity history' ?></small>
                    </div>
                </div>
            </div>

            <?php if (empty($members)): ?>
                <div class="text-center py-5 px-3">
                    <p class="text-muted small mb-0">No team members registered.</p>
                </div>
            <?php else: ?>
                <div class="list-group list-group-flush">
                    <?php foreach ($members as $member): ?>
                        <div class="list-group-item px-4 py-3 d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-circle bg-primary-subtle text-primary fw-bold d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; font-size: 0.95rem;">
                                    <?= strtoupper(substr($member['name'] ?? 'M', 0, 1)) ?>
                                </div>
                                <div>
                                    <div class="fw-bold text-slate-900">
                                        <?= htmlspecialchars($member['name'] ?? '-') ?>
                                        <?php if ((int)($member['id'] ?? 0) === Auth::id()): ?>
                                            <span class="badge bg-primary text-white ms-1" style="font-size: 0.65rem;">You</span>
                                        <?php endif; ?>
                                    </div>
                                    <small class="text-muted d-block" style="font-size: 0.75rem;">
                                        <?= htmlspecialchars(str_replace('_', ' ', $member['role'] ?? 'Member')) ?>
                                    </small>
                                </div>
                            </div>
                            <a href="<?= url('/reports/member?id=' . (int) $member['id']) ?>" class="btn btn-sm btn-light border text-primary d-inline-flex align-items-center gap-1 shadow-sm" title="Generate Member Audit Report">
                                <span>Audit</span>
                                <i class="bi bi-chevron-right"></i>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>