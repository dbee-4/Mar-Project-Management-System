<?php
$pageTitle = 'Edit Task';
?>

<div class="mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-1">
            <li class="breadcrumb-item"><a href="<?= url('/dashboard') ?>" class="text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="<?= url('/tasks') ?>" class="text-decoration-none">Tasks</a></li>
            <li class="breadcrumb-item active" aria-current="page">Edit Task</li>
        </ol>
    </nav>
    <h2 class="fw-bold mb-0 text-slate-800">Edit Task</h2>
    <p class="text-muted small mb-0">Update progress, assignee, status, or details for this task.</p>
</div>

<div class="row justify-content-center">
    <div class="col-lg-9 col-xl-8">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-white border-0 py-3 px-4 d-flex align-items-center gap-2">
                <div class="rounded-circle bg-primary-subtle text-primary p-2 d-inline-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                    <i class="bi bi-pencil-square"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-0 text-slate-800">Update Task #<?= (int)$task['id'] ?></h5>
                    <small class="text-muted"><?= htmlspecialchars($task['task_name'] ?? '') ?></small>
                </div>
            </div>
            
            <div class="card-body p-4">
                <form action="<?= url('/tasks/update') ?>" method="POST">
                    <input type="hidden" name="id" value="<?= (int) $task['id'] ?>">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="module_id" class="form-label fw-semibold text-slate-800">
                                Target Module <span class="text-danger">*</span>
                            </label>
                            <select name="module_id" id="module_id" class="form-select" required>
                                <?php foreach ($modules as $module): ?>
                                    <option value="<?= (int) $module['id'] ?>" <?= ((int)$module['id'] === (int)$task['module_id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($module['module_name']) ?> (<?= htmlspecialchars($module['project_name'] ?? 'Project') ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="user_id" class="form-label fw-semibold text-slate-800">Assigned Team Member</label>
                            <select name="user_id" id="user_id" class="form-select">
                                <option value="">Unassigned</option>
                                <?php foreach ($users as $user): ?>
                                    <option value="<?= (int) $user['id'] ?>" <?= (isset($task['user_id']) && (int)$task['user_id'] === (int)$user['id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($user['name']) ?> (<?= htmlspecialchars($user['email']) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-12">
                            <label for="task_name" class="form-label fw-semibold text-slate-800">
                                Task Title <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="task_name" id="task_name" class="form-control" value="<?= htmlspecialchars($task['task_name'] ?? '') ?>" required>
                        </div>

                        <div class="col-12">
                            <label for="description" class="form-label fw-semibold text-slate-800">Task Description</label>
                            <textarea name="description" id="description" rows="3" class="form-control"><?= htmlspecialchars($task['description'] ?? '') ?></textarea>
                        </div>

                        <div class="col-md-6">
                            <label for="start_date" class="form-label fw-semibold text-slate-800">Start Date</label>
                            <input type="date" name="start_date" id="start_date" class="form-control" value="<?= htmlspecialchars($task['start_date'] ?? '') ?>">
                        </div>

                        <div class="col-md-6">
                            <label for="expected_end_date" class="form-label fw-semibold text-slate-800">Expected End Date</label>
                            <input type="date" name="expected_end_date" id="expected_end_date" class="form-control" value="<?= htmlspecialchars($task['expected_end_date'] ?? '') ?>">
                        </div>

                        <div class="col-md-6">
                            <label for="expected_duration" class="form-label fw-semibold text-slate-800">Estimated Duration</label>
                            <input type="text" name="expected_duration" id="expected_duration" class="form-control" value="<?= htmlspecialchars($task['expected_duration'] ?? '') ?>">
                        </div>

                        <div class="col-md-6">
                            <label for="actual_duration" class="form-label fw-semibold text-slate-800">Actual Duration</label>
                            <input type="text" name="actual_duration" id="actual_duration" class="form-control" value="<?= htmlspecialchars($task['actual_duration'] ?? '') ?>">
                        </div>

                        <div class="col-md-4">
                            <label for="status" class="form-label fw-semibold text-slate-800">Status</label>
                            <select name="status" id="status" class="form-select">
                                <option value="PENDING" <?= ($task['status'] ?? '') === 'PENDING' ? 'selected' : '' ?>>Pending</option>
                                <option value="IN_PROGRESS" <?= ($task['status'] ?? '') === 'IN_PROGRESS' ? 'selected' : '' ?>>In Progress</option>
                                <option value="COMPLETED" <?= ($task['status'] ?? '') === 'COMPLETED' ? 'selected' : '' ?>>Completed</option>
                                <option value="ON_HOLD" <?= ($task['status'] ?? '') === 'ON_HOLD' ? 'selected' : '' ?>>On Hold</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label for="priority" class="form-label fw-semibold text-slate-800">Priority</label>
                            <select name="priority" id="priority" class="form-select">
                                <option value="LOW" <?= ($task['priority'] ?? '') === 'LOW' ? 'selected' : '' ?>>Low</option>
                                <option value="MEDIUM" <?= ($task['priority'] ?? '') === 'MEDIUM' ? 'selected' : '' ?>>Medium</option>
                                <option value="HIGH" <?= ($task['priority'] ?? '') === 'HIGH' ? 'selected' : '' ?>>High</option>
                                <option value="URGENT" <?= ($task['priority'] ?? '') === 'URGENT' ? 'selected' : '' ?>>Urgent</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label for="progress_percentage" class="form-label fw-semibold text-slate-800">Progress (%)</label>
                            <input type="number" name="progress_percentage" id="progress_percentage" class="form-control" min="0" max="100" value="<?= (int)($task['progress_percentage'] ?? 0) ?>">
                        </div>

                        <div class="col-12">
                            <label for="remarks" class="form-label fw-semibold text-slate-800">Remarks / Internal Notes</label>
                            <textarea name="remarks" id="remarks" rows="2" class="form-control"><?= htmlspecialchars($task['remarks'] ?? '') ?></textarea>
                        </div>
                    </div>

                    <hr class="my-4 text-muted">

                    <div class="d-flex justify-content-end gap-2">
                        <a href="<?= url('/tasks') ?>" class="btn btn-light border px-4">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4 d-inline-flex align-items-center gap-2">
                            <i class="bi bi-check-lg"></i>
                            <span>Update Task</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>