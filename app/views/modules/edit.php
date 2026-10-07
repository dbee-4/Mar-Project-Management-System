<?php
$pageTitle = 'Edit Module';
?>

<div class="mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-1">
            <li class="breadcrumb-item"><a href="<?= url('/dashboard') ?>" class="text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="<?= url('/modules') ?>" class="text-decoration-none">Modules</a></li>
            <li class="breadcrumb-item active" aria-current="page">Edit Module</li>
        </ol>
    </nav>
    <h2 class="fw-bold mb-0 text-slate-800">Edit Module</h2>
    <p class="text-muted small mb-0">Update module details, status, or timeline.</p>
</div>

<div class="row justify-content-center">
    <div class="col-lg-9 col-xl-8">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-white border-0 py-3 px-4 d-flex align-items-center gap-2">
                <div class="rounded-circle bg-primary-subtle text-primary p-2 d-inline-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                    <i class="bi bi-pencil-square"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-0 text-slate-800">Update Module #<?= (int)$module['id'] ?></h5>
                    <small class="text-muted"><?= htmlspecialchars($module['module_name'] ?? '') ?></small>
                </div>
            </div>
            
            <div class="card-body p-4">
                <form action="<?= url('/modules/update') ?>" method="POST">
                    <input type="hidden" name="id" value="<?= (int) $module['id'] ?>">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="project_id" class="form-label fw-semibold text-slate-800">
                                Parent Project <span class="text-danger">*</span>
                            </label>
                            <select name="project_id" id="project_id" class="form-select" required>
                                <?php foreach ($projects as $project): ?>
                                    <option value="<?= (int) $project['id'] ?>" <?= ((int)$project['id'] === (int)$module['project_id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($project['project_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="module_name" class="form-label fw-semibold text-slate-800">
                                Module Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="module_name" id="module_name" class="form-control" value="<?= htmlspecialchars($module['module_name'] ?? '') ?>" required>
                        </div>

                        <div class="col-12">
                            <label for="description" class="form-label fw-semibold text-slate-800">Description</label>
                            <textarea name="description" id="description" rows="3" class="form-control"><?= htmlspecialchars($module['description'] ?? '') ?></textarea>
                        </div>

                        <div class="col-md-4">
                            <label for="start_date" class="form-label fw-semibold text-slate-800">Start Date</label>
                            <input type="date" name="start_date" id="start_date" class="form-control" value="<?= htmlspecialchars($module['start_date'] ?? '') ?>">
                        </div>

                        <div class="col-md-4">
                            <label for="expected_end_date" class="form-label fw-semibold text-slate-800">Expected End Date</label>
                            <input type="date" name="expected_end_date" id="expected_end_date" class="form-control" value="<?= htmlspecialchars($module['expected_end_date'] ?? '') ?>">
                        </div>

                        <div class="col-md-4">
                            <label for="actual_end_date" class="form-label fw-semibold text-slate-800">Actual End Date</label>
                            <input type="date" name="actual_end_date" id="actual_end_date" class="form-control" value="<?= htmlspecialchars($module['actual_end_date'] ?? '') ?>">
                        </div>

                        <div class="col-md-6">
                            <label for="status" class="form-label fw-semibold text-slate-800">Status</label>
                            <select name="status" id="status" class="form-select">
                                <option value="PLANNED" <?= ($module['status'] ?? '') === 'PLANNED' ? 'selected' : '' ?>>Planned</option>
                                <option value="IN_PROGRESS" <?= ($module['status'] ?? '') === 'IN_PROGRESS' ? 'selected' : '' ?>>In Progress</option>
                                <option value="COMPLETED" <?= ($module['status'] ?? '') === 'COMPLETED' ? 'selected' : '' ?>>Completed</option>
                                <option value="ON_HOLD" <?= ($module['status'] ?? '') === 'ON_HOLD' ? 'selected' : '' ?>>On Hold</option>
                            </select>
                        </div>
                    </div>

                    <hr class="my-4 text-muted">

                    <div class="d-flex justify-content-end gap-2">
                        <a href="<?= url('/modules') ?>" class="btn btn-light border px-4">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4 d-inline-flex align-items-center gap-2">
                            <i class="bi bi-check-lg"></i>
                            <span>Update Module</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>