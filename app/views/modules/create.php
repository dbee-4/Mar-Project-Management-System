<?php
$pageTitle = 'Add Module';
?>

<div class="mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-1">
            <li class="breadcrumb-item"><a href="<?= url('/dashboard') ?>" class="text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="<?= url('/modules') ?>" class="text-decoration-none">Modules</a></li>
            <li class="breadcrumb-item active" aria-current="page">Add Module</li>
        </ol>
    </nav>
    <h2 class="fw-bold mb-0 text-slate-800">Create New Module</h2>
    <p class="text-muted small mb-0">Define a feature module and link it to an existing project.</p>
</div>

<div class="row justify-content-center">
    <div class="col-lg-9 col-xl-8">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-white border-0 py-3 px-4 d-flex align-items-center gap-2">
                <div class="rounded-circle bg-primary-subtle text-primary p-2 d-inline-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                    <i class="bi bi-grid-3x3-gap"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-0 text-slate-800">Module Details</h5>
                    <small class="text-muted">Enter module specifications, timeline, and parent project</small>
                </div>
            </div>
            
            <div class="card-body p-4">
                <form action="<?= url('/modules/store') ?>" method="POST">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="project_id" class="form-label fw-semibold text-slate-800">
                                Parent Project <span class="text-danger">*</span>
                            </label>
                            <select name="project_id" id="project_id" class="form-select" required>
                                <option value="">Select Project</option>
                                <?php foreach ($projects as $project): ?>
                                    <option value="<?= (int) $project['id'] ?>" <?= (isset($_GET['project_id']) && (int)$_GET['project_id'] === (int)$project['id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($project['project_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="module_name" class="form-label fw-semibold text-slate-800">
                                Module Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="module_name" id="module_name" class="form-control" placeholder="e.g. Authentication & RBAC" required>
                        </div>

                        <div class="col-12">
                            <label for="description" class="form-label fw-semibold text-slate-800">Description</label>
                            <textarea name="description" id="description" rows="3" class="form-control" placeholder="Provide a summary of functionalities covered in this module..."></textarea>
                        </div>

                        <div class="col-md-4">
                            <label for="start_date" class="form-label fw-semibold text-slate-800">Start Date</label>
                            <input type="date" name="start_date" id="start_date" class="form-control" value="<?= date('Y-m-d') ?>">
                        </div>

                        <div class="col-md-4">
                            <label for="expected_end_date" class="form-label fw-semibold text-slate-800">Expected End Date</label>
                            <input type="date" name="expected_end_date" id="expected_end_date" class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label for="actual_end_date" class="form-label fw-semibold text-slate-800">Actual End Date</label>
                            <input type="date" name="actual_end_date" id="actual_end_date" class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label for="status" class="form-label fw-semibold text-slate-800">Initial Status</label>
                            <select name="status" id="status" class="form-select">
                                <option value="PLANNED" selected>Planned</option>
                                <option value="IN_PROGRESS">In Progress</option>
                                <option value="COMPLETED">Completed</option>
                                <option value="ON_HOLD">On Hold</option>
                            </select>
                        </div>
                    </div>

                    <hr class="my-4 text-muted">

                    <div class="d-flex justify-content-end gap-2">
                        <a href="<?= url('/modules') ?>" class="btn btn-light border px-4">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4 d-inline-flex align-items-center gap-2">
                            <i class="bi bi-check-lg"></i>
                            <span>Save Module</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>