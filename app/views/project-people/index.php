<?php
/**
 * MAR Solutions - Project People Index View
 */
$pageTitle = 'Project Members';
$flashSuccess = Session::flash('success');
$flashError = Session::flash('error');
?>

<div class="page-header d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="h2 fw-bold text-dark mb-1">
            <i class="bi bi-people-fill text-primary me-2"></i>Project People & Teams
        </h1>
        <p class="text-muted small mb-0">
            <?= $project ? 'Members allocated to ' . htmlspecialchars($project['project_name']) : 'All personnel allocations across active and upcoming projects.' ?>
        </p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <?php if (isManager()): ?>
            <a href="<?= url('/project-people/assign' . ($project ? '?project_id=' . (int) $project['id'] : '')) ?>" class="btn btn-primary btn-sm shadow-sm">
                <i class="bi bi-person-plus-fill me-1"></i> Assign Member
            </a>
        <?php endif; ?>
        <?php if ($project): ?>
            <a href="<?= url('/project-people') ?>" class="btn btn-outline-secondary btn-sm shadow-sm">
                View All People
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
            Assigned Personnel (<?= count($people ?? []) ?>)
        </h2>
    </div>

    <?php if (empty($people)): ?>
        <div class="empty-state py-5">
            <div class="empty-state-icon"><i class="bi bi-people"></i></div>
            <h4>No members assigned yet</h4>
            <p>Allocate developers, managers, designers, or QA engineers to projects.</p>
            <a href="<?= url('/project-people/assign' . ($project ? '?project_id=' . (int) $project['id'] : '')) ?>" class="btn btn-primary btn-sm">
                Assign First Member
            </a>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3" style="width: 50px;">#</th>
                        <th>Member Details</th>
                        <th>Project</th>
                        <th>Role & Responsibility</th>
                        <th>Assigned Date</th>
                        <th class="text-end pe-3">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($people as $index => $person): ?>
                        <tr>
                            <td class="ps-3 text-muted small font-monospace">
                                <?= $index + 1 ?>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="user-avatar-sm">
                                        <?= strtoupper(substr($person['user_name'] ?? 'M', 0, 1)) ?>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark">
                                            <?= htmlspecialchars($person['user_name'] ?? 'Team Member') ?>
                                        </div>
                                        <?php if (!empty($person['user_email'])): ?>
                                            <div class="text-muted fs-8"><?= htmlspecialchars($person['user_email']) ?></div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="fw-semibold text-secondary small">
                                    <i class="bi bi-kanban me-1 text-primary"></i>
                                    <?= htmlspecialchars($person['project_name'] ?? '—') ?>
                                </span>
                            </td>
                            <td>
                                <div class="badge bg-primary-subtle text-primary mb-1">
                                    <?= htmlspecialchars($person['role'] ?? 'Contributor') ?>
                                </div>
                                <?php if (!empty($person['responsibility'])): ?>
                                    <div class="text-muted fs-8 text-truncate" style="max-width: 250px;" title="<?= htmlspecialchars($person['responsibility']) ?>">
                                        <?= htmlspecialchars($person['responsibility']) ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="small text-secondary">
                                    <i class="bi bi-calendar3 me-1 text-muted"></i>
                                    <?= htmlspecialchars($person['assigned_date'] ?? '—') ?>
                                </span>
                            </td>
                            <td class="text-end pe-3">
                                <?php if (isManager()): ?>
                                    <form action="<?= url('/project-people/delete') ?>" method="POST" style="display:inline;"
                                          onsubmit="return confirm('Remove member <?= addslashes(htmlspecialchars($person['user_name'] ?? '')) ?> from this project?');">
                                        <input type="hidden" name="id" value="<?= (int) $person['id'] ?>">
                                        <button type="submit" class="btn btn-outline-danger btn-sm" title="Remove member">
                                            <i class="bi bi-person-x me-1"></i> Remove
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <span class="badge bg-light text-muted border">Active</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>