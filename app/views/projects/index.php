<?php
/**
 * MAR Solutions - Projects List View
 */
$pageTitle = 'Projects Portfolio';
$flashSuccess = Session::flash('success');
$flashError = Session::flash('error');
?>

<div class="page-header d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="h2 fw-bold text-dark mb-1">
            <i class="bi bi-kanban-fill text-primary me-2"></i><?= isTeamMember() && ($filter ?? '') === 'my' ? 'My Assigned Projects' : 'Projects Portfolio' ?>
        </h1>
        <p class="text-muted small mb-0">
            <?= isTeamMember() ? 'Overview of projects and initiatives you are directly contributing to.' : 'Track and manage active deliverables, client contracts, and past milestones.' ?>
        </p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <?php if (isTeamMember()): ?>
            <div class="btn-group btn-group-sm shadow-sm" role="group">
                <a href="<?= url('/projects?filter=my') ?>" class="btn <?= ($filter ?? 'my') === 'my' ? 'btn-primary' : 'btn-outline-secondary' ?>">
                    <i class="bi bi-person-check-fill me-1"></i> My Projects (<?= (int) ($myProjectsCount ?? 0) ?>)
                </a>
                <a href="<?= url('/projects?filter=all') ?>" class="btn <?= ($filter ?? '') === 'all' ? 'btn-primary' : 'btn-outline-secondary' ?>">
                    <i class="bi bi-collection me-1"></i> All Projects (<?= (int) ($allProjectsCount ?? 0) ?>)
                </a>
            </div>
        <?php endif; ?>

        <?php if (isManager()): ?>
            <a href="<?= url('/projects/create') ?>" class="btn btn-primary btn-sm shadow-sm">
                <i class="bi bi-plus-circle me-1"></i> Add New Project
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

<div class="card shadow-sm">
    <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
        <h2 class="h6 fw-bold mb-0 text-dark">
            <?= isTeamMember() && ($filter ?? '') === 'my' ? 'My Projects' : 'Projects List' ?> (<?= count($projects ?? []) ?>)
        </h2>
    </div>

    <?php if (empty($projects)): ?>
        <div class="empty-state py-5">
            <div class="empty-state-icon"><i class="bi bi-kanban"></i></div>
            <h4>No projects registered yet</h4>
            <p>Start managing your delivery lifecycle by creating a project.</p>
            <a href="<?= url('/projects/create') ?>" class="btn btn-primary btn-sm">Create New Project</a>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3" style="width: 50px;">#</th>
                        <th>Project & Code</th>
                        <th>Client</th>
                        <th>Timeline</th>
                        <th>Status</th>
                        <th style="width: 140px;">Progress</th>
                        <th class="text-end pe-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($projects as $index => $project): ?>
                        <tr>
                            <td class="ps-3 text-muted small font-monospace">
                                <?= $index + 1 ?>
                            </td>
                            <td>
                                <div class="fw-bold text-dark">
                                    <a href="<?= url('/projects/view?id=' . (int) $project['id']) ?>" class="text-dark text-decoration-none">
                                        <?= htmlspecialchars($project['project_name']) ?>
                                    </a>
                                </div>
                                <div class="d-flex align-items-center gap-2 mt-1 flex-wrap">
                                    <span class="badge bg-light text-secondary border font-monospace fs-8">
                                        <?= htmlspecialchars($project['project_code'] ?? 'PRJ-' . $project['id']) ?>
                                    </span>
                                    <?php if (!empty($project['my_role']) || in_array((int) $project['id'], $userProjectIds ?? [])): ?>
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle fs-8">
                                            <i class="bi bi-person-check-fill me-1"></i><?= htmlspecialchars($project['my_role'] ?? 'Assigned') ?>
                                        </span>
                                    <?php endif; ?>
                                    <?php if (($project['project_type'] ?? '') === 'PAST'): ?>
                                        <span class="badge bg-secondary-subtle text-secondary fs-8">Historical</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <span class="fw-semibold text-secondary small d-block">
                                    <i class="bi bi-building me-1 text-muted"></i>
                                    <?= htmlspecialchars($project['client_name'] ?? 'Direct Client') ?>
                                </span>
                                <?php if (!empty($project['reception_source'])): ?>
                                    <small class="text-muted d-block mt-1" title="Person who brought the project to company">
                                        <i class="bi bi-person-badge text-primary me-1"></i><?= htmlspecialchars($project['reception_source']) ?>
                                    </small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="small text-secondary">
                                    <i class="bi bi-calendar-event me-1 text-muted"></i>
                                    <?= htmlspecialchars($project['start_date'] ?? 'TBD') ?>
                                    <?php if (!empty($project['expected_end_date']) || !empty($project['actual_end_date'])): ?>
                                        &rarr; <?= htmlspecialchars($project['actual_end_date'] ?? $project['expected_end_date']) ?>
                                    <?php endif; ?>
                                </div>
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
                                             role="progressbar" style="width: <?= $pct ?>%" aria-valuenow="<?= $pct ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                    <span class="small fw-semibold text-muted" style="min-width: 32px;"><?= (int) $pct ?>%</span>
                                </div>
                            </td>
                            <td class="text-end pe-3">
                                <div class="action-buttons">
                                    <a href="<?= url('/projects/view?id=' . (int) $project['id']) ?>" class="btn btn-outline-info btn-sm" title="View details">
                                        <i class="bi bi-eye"></i> <?= isTeamMember() ? 'Details' : '' ?>
                                    </a>
                                    <?php if (isManager()): ?>
                                        <a href="<?= url('/projects/edit?id=' . (int) $project['id']) ?>" class="btn btn-outline-secondary btn-sm" title="Edit project">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="<?= url('/projects/delete') ?>" method="POST" style="display:inline;"
                                              onsubmit="return confirm('Are you sure you want to delete project: <?= addslashes(htmlspecialchars($project['project_name'])) ?>?');">
                                            <input type="hidden" name="id" value="<?= (int) $project['id'] ?>">
                                            <button type="submit" class="btn btn-outline-danger btn-sm" title="Delete project">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>