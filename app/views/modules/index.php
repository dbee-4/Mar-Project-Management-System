<?php
$pageTitle = 'Modules';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="<?= url('/dashboard') ?>" class="text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= isTeamMember() && ($filter ?? '') === 'my' ? 'My Modules' : 'Modules' ?></li>
            </ol>
        </nav>
        <h2 class="fw-bold mb-0 text-slate-800">
            <i class="bi bi-boxes text-primary me-2"></i><?= isTeamMember() && ($filter ?? '') === 'my' ? 'My Assigned Modules' : 'Project Modules' ?>
        </h2>
        <p class="text-muted small mb-0">
            <?= isTeamMember() ? 'Modules and project milestones you are contributing to.' : 'Track and organize modules across all system projects.' ?>
        </p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <?php if (isTeamMember()): ?>
            <div class="btn-group btn-group-sm shadow-sm" role="group">
                <a href="<?= url('/modules?filter=my') ?>" class="btn <?= ($filter ?? 'my') === 'my' ? 'btn-primary' : 'btn-outline-secondary' ?>">
                    <i class="bi bi-person-check-fill me-1"></i> My Modules (<?= (int) ($myModulesCount ?? 0) ?>)
                </a>
                <a href="<?= url('/modules?filter=all') ?>" class="btn <?= ($filter ?? '') === 'all' ? 'btn-primary' : 'btn-outline-secondary' ?>">
                    <i class="bi bi-collection me-1"></i> All Modules (<?= (int) ($allModulesCount ?? 0) ?>)
                </a>
            </div>
        <?php endif; ?>

        <?php if (isManager()): ?>
            <a href="<?= url('/modules/create') ?>" class="btn btn-primary d-inline-flex align-items-center gap-2 shadow-sm">
                <i class="bi bi-plus-lg"></i>
                <span>Add Module</span>
            </a>
        <?php endif; ?>
    </div>
</div>

<?php if (empty($modules)): ?>
    <div class="card border-0 shadow-sm rounded-4 p-5 text-center">
        <div class="py-5">
            <div class="rounded-circle bg-primary-subtle text-primary d-inline-flex align-items-center justify-content-center mb-3" style="width: 72px; height: 72px;">
                <i class="bi bi-grid-3x3-gap fs-1"></i>
            </div>
            <h4 class="fw-bold text-slate-800 mb-2">No Modules Found</h4>
            <p class="text-muted mb-4 mx-auto" style="max-width: 420px;">
                <?= isTeamMember() && ($filter ?? '') === 'my' ? 'You currently do not have modules assigned to you.' : 'There are no project modules registered yet.' ?>
            </p>
            <?php if (isManager()): ?>
                <a href="<?= url('/modules/create') ?>" class="btn btn-primary px-4 py-2 shadow-sm">
                    <i class="bi bi-plus-lg me-1"></i> Create First Module
                </a>
            <?php else: ?>
                <a href="<?= url('/projects') ?>" class="btn btn-outline-primary px-4 py-2 shadow-sm">
                    <i class="bi bi-kanban me-1"></i> View Assigned Projects
                </a>
            <?php endif; ?>
        </div>
    </div>
<?php else: ?>
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
        <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0 text-slate-800">All Modules (<?= count($modules) ?>)</h5>
            <div class="text-muted small">Showing all active & planned modules</div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light text-uppercase text-muted small">
                    <tr>
                        <th class="ps-4" style="width: 50px;">#</th>
                        <th>Module Name</th>
                        <th>Project</th>
                        <th>Assigned Members</th>
                        <th>Timeline</th>
                        <th>Status</th>
                        <th class="text-end pe-4" style="width: 160px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($modules as $index => $module): ?>
                        <?php
                            $status = strtoupper($module['status'] ?? 'PLANNED');
                            $badgeClass = match($status) {
                                'COMPLETED' => 'bg-success-subtle text-success border border-success-subtle',
                                'IN_PROGRESS' => 'bg-primary-subtle text-primary border border-primary-subtle',
                                'ON_HOLD' => 'bg-warning-subtle text-warning border border-warning-subtle',
                                default => 'bg-secondary-subtle text-secondary border border-secondary-subtle'
                            };
                            $badgeIcon = match($status) {
                                'COMPLETED' => 'bi-check-circle-fill',
                                'IN_PROGRESS' => 'bi-arrow-repeat',
                                'ON_HOLD' => 'bi-pause-circle-fill',
                                default => 'bi-clock-fill'
                            };
                        ?>
                        <tr>
                            <td class="ps-4 text-muted fw-semibold"><?= $index + 1 ?></td>
                            <td>
                                <a href="<?= url('/modules/view?id=' . (int) $module['id']) ?>" class="fw-bold text-slate-800 text-decoration-none hover-primary">
                                    <?= htmlspecialchars($module['module_name'] ?? 'Untitled') ?>
                                </a>
                                <?php if (!empty($module['description'])): ?>
                                    <div class="text-muted small text-truncate" style="max-width: 240px;">
                                        <?= htmlspecialchars($module['description']) ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge bg-slate-100 text-dark fw-medium border">
                                    <i class="bi bi-folder me-1 text-primary"></i>
                                    <?= htmlspecialchars($module['project_name'] ?? 'General') ?>
                                </span>
                            </td>
                            <td>
                                <?php if (!empty($module['assigned_members'])): ?>
                                    <span class="small text-slate-700">
                                        <i class="bi bi-people-fill text-primary me-1"></i>
                                        <?= htmlspecialchars($module['assigned_members']) ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted small fst-italic">Unassigned</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="small text-slate-800">
                                    <i class="bi bi-calendar3 me-1 text-muted"></i>
                                    <span><?= !empty($module['start_date']) ? date('M d, Y', strtotime($module['start_date'])) : 'TBD' ?></span>
                                    <span class="text-muted mx-1">&rarr;</span>
                                    <span><?= !empty($module['expected_end_date']) ? date('M d, Y', strtotime($module['expected_end_date'])) : 'TBD' ?></span>
                                </div>
                                <?php if (!empty($module['actual_end_date'])): ?>
                                    <div class="small text-success mt-1">
                                        <i class="bi bi-check-circle me-1"></i>Actual: <?= date('M d, Y', strtotime($module['actual_end_date'])) ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge rounded-pill px-3 py-1 fw-semibold d-inline-flex align-items-center gap-1 <?= $badgeClass ?>">
                                    <i class="bi <?= $badgeIcon ?> small"></i>
                                    <?= htmlspecialchars(str_replace('_', ' ', $status)) ?>
                                </span>
                            </td>
                            <td class="text-end pe-4">
                                <div class="btn-group btn-group-sm">
                                    <a href="<?= url('/modules/view?id=' . (int) $module['id']) ?>" class="btn btn-light border text-primary" title="View Details">
                                        <i class="bi bi-eye"></i> <?= !isManager() ? 'View' : '' ?>
                                    </a>
                                    <?php if (isManager()): ?>
                                        <a href="<?= url('/modules/edit?id=' . (int) $module['id']) ?>" class="btn btn-light border text-secondary" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="<?= url('/modules/delete') ?>" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this module?');">
                                            <input type="hidden" name="id" value="<?= (int) $module['id'] ?>">
                                            <button type="submit" class="btn btn-light border text-danger" title="Delete">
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
    </div>
<?php endif; ?>