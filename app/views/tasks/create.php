<?php
$pageTitle = 'Add Task';
?>

<div class="mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-1">
            <li class="breadcrumb-item"><a href="<?= url('/dashboard') ?>" class="text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="<?= url('/tasks') ?>" class="text-decoration-none">Tasks</a></li>
            <li class="breadcrumb-item active" aria-current="page">Add Task</li>
        </ol>
    </nav>
    <h2 class="fw-bold mb-0 text-slate-800">Create New Task</h2>
    <p class="text-muted small mb-0">Define task requirements, assignment, priority, and timeline.</p>
</div>

<div class="row justify-content-center">
    <div class="col-lg-9 col-xl-8">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-white border-0 py-3 px-4 d-flex align-items-center gap-2">
                <div class="rounded-circle bg-primary-subtle text-primary p-2 d-inline-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                    <i class="bi bi-check2-square"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-0 text-slate-800">Task Information</h5>
                    <small class="text-muted">Fill out the task attributes below</small>
                </div>
            </div>
            
            <div class="card-body p-4">
                <form action="<?= url('/tasks/store') ?>" method="POST">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="module_id" class="form-label fw-semibold text-slate-800">
                                Target Module <span class="text-danger">*</span>
                            </label>
                            <select name="module_id" id="module_id" class="form-select" required>
                                <option value="">Select Module</option>
                                <?php foreach ($modules as $module): ?>
                                    <option value="<?= (int) $module['id'] ?>" <?= (isset($_GET['module_id']) && (int) $_GET['module_id'] === (int) $module['id']) ? 'selected' : '' ?>>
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
                                    <option value="<?= (int) $user['id'] ?>">
                                        <?= htmlspecialchars($user['name']) ?> (<?= htmlspecialchars($user['email']) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-12">
                            <label for="task_name" class="form-label fw-semibold text-slate-800">
                                Task Title <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="task_name" id="task_name" class="form-control" placeholder="e.g. Implement User Password Reset flow" required>
                        </div>

                        <div class="col-12">
                            <label for="description" class="form-label fw-semibold text-slate-800">Task Description</label>
                            <textarea name="description" id="description" rows="3" class="form-control" placeholder="Provide detailed steps or acceptance criteria for this task..."></textarea>
                        </div>

                        <div class="col-md-6">
                            <label for="start_date" class="form-label fw-semibold text-slate-800">Start Date</label>
                            <input type="date" name="start_date" id="start_date" class="form-control" value="<?= date('Y-m-d') ?>">
                        </div>

                        <div class="col-md-6">
                            <label for="expected_end_date" class="form-label fw-semibold text-slate-800">Expected End Date</label>
                            <input type="date" name="expected_end_date" id="expected_end_date" class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label for="expected_duration" class="form-label fw-semibold text-slate-800">Estimated Duration</label>
                            <input type="text" name="expected_duration" id="expected_duration" class="form-control" placeholder="e.g. 8 hours or 2 days">
                        </div>

                        <div class="col-md-6">
                            <label for="actual_duration" class="form-label fw-semibold text-slate-800">Actual Duration</label>
                            <input type="text" name="actual_duration" id="actual_duration" class="form-control" placeholder="e.g. 6 hours">
                        </div>

                        <div class="col-md-4">
                            <label for="status" class="form-label fw-semibold text-slate-800">Status</label>
                            <select name="status" id="status" class="form-select">
                                <option value="PENDING" selected>Pending</option>
                                <option value="IN_PROGRESS">In Progress</option>
                                <option value="COMPLETED">Completed</option>
                                <option value="ON_HOLD">On Hold</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label for="priority" class="form-label fw-semibold text-slate-800">Priority</label>
                            <select name="priority" id="priority" class="form-select">
                                <option value="LOW">Low</option>
                                <option value="MEDIUM" selected>Medium</option>
                                <option value="HIGH">High</option>
                                <option value="URGENT">Urgent</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label for="progress_percentage" class="form-label fw-semibold text-slate-800">Progress (%)</label>
                            <input type="number" name="progress_percentage" id="progress_percentage" class="form-control" min="0" max="100" value="0">
                        </div>

                        <div class="col-12">
                            <label for="remarks" class="form-label fw-semibold text-slate-800">Remarks / Internal Notes</label>
                            <textarea name="remarks" id="remarks" rows="2" class="form-control" placeholder="Additional notes, roadblocks, or requirements..."></textarea>
                        </div>
                    </div>

                    <hr class="my-4 text-muted">

                    <div class="d-flex justify-content-end gap-2">
                        <a href="<?= url('/tasks') ?>" class="btn btn-light border px-4">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4 d-inline-flex align-items-center gap-2">
                            <i class="bi bi-check-lg"></i>
                            <span>Save Task</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>