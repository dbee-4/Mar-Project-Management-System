<?php
$pageTitle = 'Tasks';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="<?= url('/dashboard') ?>" class="text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= isTeamMember() && ($filter ?? '') === 'my' ? 'My Tasks' : 'Tasks Pipeline' ?></li>
            </ol>
        </nav>
        <h2 class="fw-bold mb-0 text-slate-800">
            <i class="bi bi-check2-square text-primary me-2"></i><?= isTeamMember() && ($filter ?? '') === 'my' ? 'My Assigned Tasks' : 'Task Management' ?>
        </h2>
        <p class="text-muted small mb-0">
            <?= isTeamMember() ? 'Track tasks assigned to your active queue and submit daily progress.' : 'Track execution, progress, assignments, and priorities across all projects.' ?>
        </p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <?php if (isTeamMember()): ?>
            <div class="btn-group btn-group-sm shadow-sm" role="group">
                <a href="<?= url('/tasks?filter=my') ?>" class="btn <?= ($filter ?? 'my') === 'my' ? 'btn-primary' : 'btn-outline-secondary' ?>">
                    <i class="bi bi-person-check-fill me-1"></i> My Tasks (<?= (int) ($myTasksCount ?? 0) ?>)
                </a>
                <a href="<?= url('/tasks?filter=all') ?>" class="btn <?= ($filter ?? '') === 'all' ? 'btn-primary' : 'btn-outline-secondary' ?>">
                    <i class="bi bi-collection me-1"></i> All Tasks (<?= (int) ($allTasksCount ?? 0) ?>)
                </a>
            </div>
            <a href="<?= url('/daily-work-reports/create') ?>" class="btn btn-primary btn-sm shadow-sm d-inline-flex align-items-center gap-1">
                <i class="bi bi-clock-history"></i>
                <span>Log Work</span>
            </a>
        <?php endif; ?>

        <?php if (isManager()): ?>
            <a href="<?= url('/tasks/create') ?>" class="btn btn-primary d-inline-flex align-items-center gap-2 shadow-sm">
                <i class="bi bi-plus-lg"></i>
                <span>Add Task</span>
            </a>
        <?php endif; ?>
    </div>
</div>

<?php if (empty($tasks)): ?>
    <div class="card border-0 shadow-sm rounded-4 p-5 text-center">
        <div class="py-5">
            <div class="rounded-circle bg-primary-subtle text-primary d-inline-flex align-items-center justify-content-center mb-3" style="width: 72px; height: 72px;">
                <i class="bi bi-check2-square fs-1"></i>
            </div>
            <h4 class="fw-bold text-slate-800 mb-2">No Tasks Found</h4>
            <p class="text-muted mb-4 mx-auto" style="max-width: 420px;">
                <?= isTeamMember() && ($filter ?? '') === 'my' ? 'You currently do not have any pending tasks assigned to you.' : 'There are no active tasks registered in the system.' ?>
            </p>
            <?php if (isManager()): ?>
                <a href="<?= url('/tasks/create') ?>" class="btn btn-primary px-4 py-2 shadow-sm">
                    <i class="bi bi-plus-lg me-1"></i> Create First Task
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
            <h5 class="fw-bold mb-0 text-slate-800">All Tasks (<?= count($tasks) ?>)</h5>
            <div class="text-muted small">Live progress and module distribution</div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light text-uppercase text-muted small">
                    <tr>
                        <th class="ps-4" style="width: 50px;">#</th>
                        <th>Task Name</th>
                        <th>Project & Module</th>
                        <th>Assignee</th>
                        <th>Status</th>
                        <th>Progress</th>
                        <th class="text-end pe-4" style="width: 170px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tasks as $index => $task): ?>
                        <?php
                            $status = strtoupper($task['status'] ?? 'PENDING');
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
                            $progress = (int) ($task['progress_percentage'] ?? 0);
                        ?>
                        <tr>
                            <td class="ps-4 text-muted fw-semibold"><?= $index + 1 ?></td>
                            <td>
                                <a href="<?= url('/tasks/view?id=' . (int) $task['id']) ?>" class="fw-bold text-slate-800 text-decoration-none hover-primary">
                                    <?= htmlspecialchars($task['task_name'] ?? 'Task') ?>
                                </a>
                                <?php if (!empty($task['priority'])): ?>
                                    <?php
                                        $priority = strtoupper($task['priority']);
                                        $pClass = match($priority) {
                                            'URGENT' => 'bg-danger text-white',
                                            'HIGH' => 'bg-danger-subtle text-danger border border-danger-subtle',
                                            'MEDIUM' => 'bg-warning-subtle text-warning border border-warning-subtle',
                                            default => 'bg-info-subtle text-info border border-info-subtle'
                                        };
                                    ?>
                                    <span class="badge rounded-pill ms-2 <?= $pClass ?>" style="font-size: 0.65rem;">
                                        <?= htmlspecialchars($priority) ?>
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="small fw-semibold text-slate-800">
                                    <i class="bi bi-folder text-muted me-1"></i><?= htmlspecialchars($task['project_name'] ?? '-') ?>
                                </div>
                                <div class="small text-muted">
                                    <i class="bi bi-grid-3x3-gap me-1"></i><?= htmlspecialchars($task['module_name'] ?? '-') ?>
                                </div>
                            </td>
                            <td>
                                <?php if (!empty($task['user_name'])): ?>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="rounded-circle bg-primary-subtle text-primary fw-bold d-inline-flex align-items-center justify-content-center" style="width: 28px; height: 28px; font-size: 0.75rem;">
                                            <?= strtoupper(substr($task['user_name'], 0, 1)) ?>
                                        </div>
                                        <span class="small fw-medium text-slate-800"><?= htmlspecialchars($task['user_name']) ?></span>
                                    </div>
                                <?php else: ?>
                                    <span class="text-muted small fst-italic">Unassigned</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge rounded-pill px-3 py-1 fw-semibold d-inline-flex align-items-center gap-1 <?= $badgeClass ?>">
                                    <i class="bi <?= $badgeIcon ?> small"></i>
                                    <?= htmlspecialchars(str_replace('_', ' ', $status)) ?>
                                </span>
                            </td>
                            <td style="min-width: 130px;">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="progress flex-grow-1" style="height: 6px;">
                                        <div class="progress-bar <?= $progress >= 100 ? 'bg-success' : 'bg-primary' ?>" role="progressbar" style="width: <?= $progress ?>%" aria-valuenow="<?= $progress ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                    <span class="small fw-bold text-muted" style="width: 35px;"><?= $progress ?>%</span>
                                </div>
                            </td>
                            <td class="text-end pe-4">
                                <div class="btn-group btn-group-sm">
                                    <a href="<?= url('/tasks/view?id=' . (int) $task['id']) ?>" class="btn btn-light border text-primary" title="View Details">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="<?= url('/daily-work-reports/create?task_id=' . (int) $task['id']) ?>" class="btn btn-light border text-success" title="Log Work on this Task">
                                        <i class="bi bi-clock-history"></i>
                                    </a>
                                    <?php if (isManager() || in_array((int) $task['id'], $userTaskIds ?? [])): ?>
                                        <a href="<?= url('/tasks/edit?id=' . (int) $task['id']) ?>" class="btn btn-light border text-secondary" title="Edit Task">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    <?php endif; ?>
                                    <?php if (isManager()): ?>
                                        <form action="<?= url('/tasks/delete') ?>" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this task?');">
                                            <input type="hidden" name="id" value="<?= (int) $task['id'] ?>">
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