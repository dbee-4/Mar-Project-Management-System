<?php
$pageTitle = 'Add Daily Work Report';
?>

<div class="mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-1">
            <li class="breadcrumb-item"><a href="<?= url('/dashboard') ?>" class="text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="<?= url('/daily-work-reports') ?>" class="text-decoration-none">Daily Reports</a></li>
            <li class="breadcrumb-item active" aria-current="page">Log Work</li>
        </ol>
    </nav>
    <h2 class="fw-bold mb-0 text-slate-800">Submit Daily Work Report</h2>
    <p class="text-muted small mb-0">Record your daily contributions, hours spent, and progress status.</p>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-white border-0 py-3 px-4 d-flex align-items-center gap-2">
                <div class="rounded-circle bg-primary-subtle text-primary p-2 d-inline-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                    <i class="bi bi-clock-history"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-0 text-slate-800">Work Log Details</h5>
                    <small class="text-muted">Fill out what you accomplished today</small>
                </div>
            </div>
            
            <div class="card-body p-4">
                <form action="<?= url('/daily-work-reports/store') ?>" method="POST">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="report_date" class="form-label fw-semibold text-slate-800">
                                Date <span class="text-danger">*</span>
                            </label>
                            <input type="date" id="report_date" class="form-control bg-light" value="<?= date('Y-m-d') ?>" readonly disabled>
                            <input type="hidden" name="report_date" value="<?= date('Y-m-d') ?>">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-slate-800">
                                <?= isTeamMember() ? 'Logging As' : 'Team Member <span class="text-danger">*</span>' ?>
                            </label>
                            <?php if (isTeamMember()): ?>
                                <input type="hidden" name="user_id" value="<?= (int) Auth::id() ?>">
                                <div class="form-control bg-light d-flex align-items-center gap-2 py-2">
                                    <div class="rounded-circle bg-primary-subtle text-primary fw-bold d-inline-flex align-items-center justify-content-center" style="width: 28px; height: 28px; font-size: 0.75rem;">
                                        <?= strtoupper(substr(Auth::user()['name'] ?? 'M', 0, 1)) ?>
                                    </div>
                                    <span class="fw-semibold text-dark"><?= htmlspecialchars(Auth::user()['name'] ?? 'You') ?></span>
                                    <span class="badge bg-primary-subtle text-primary ms-auto">Current Contributor</span>
                                </div>
                            <?php else: ?>
                                <select name="user_id" id="user_id" class="form-select" required>
                                    <option value="">Select Member</option>
                                    <?php foreach ($users ?? [] as $user): ?>
                                        <option value="<?= (int) $user['id'] ?>" <?= (isset($_SESSION['user_id']) && (int)$_SESSION['user_id'] === (int)$user['id']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($user['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            <?php endif; ?>
                        </div>

                        <div class="col-12">
                            <label for="task_id" class="form-label fw-semibold text-slate-800">
                                Related Task <span class="text-danger">*</span>
                            </label>
                            <select name="task_id" id="task_id" class="form-select" required>
                                <option value="">Select Task</option>
                                <?php foreach ($tasks ?? [] as $task): ?>
                                    <option value="<?= (int) $task['id'] ?>" <?= (isset($_GET['task_id']) && (int) $_GET['task_id'] === (int) $task['id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($task['task_name']) ?> (<?= htmlspecialchars($task['project_name'] ?? 'Project') ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="hours_spent" class="form-label fw-semibold text-slate-800">
                                Time (Hrs) <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <input type="number" step="0.25" min="0.25" max="24" name="hours_spent" id="hours_spent" class="form-control" placeholder="e.g. 4.5" required>
                                <span class="input-group-text bg-light text-muted">hours</span>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="status" class="form-label fw-semibold text-slate-800">
                                Current Task Status <span class="text-danger">*</span>
                            </label>
                            <select name="status" id="status" class="form-select" required>
                                <option value="IN_PROGRESS" selected>In Progress</option>
                                <option value="COMPLETED">Completed</option>
                                <option value="BLOCKED">Blocked</option>
                                <option value="PLANNED">Planned</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label for="page_link" class="form-label fw-semibold text-slate-800">
                                Page Link
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted"><i class="bi bi-link-45deg"></i></span>
                                <input type="text" name="page_link" id="page_link" class="form-control" placeholder="e.g. /projects/view?id=1 or https://app.example.com/billing">
                            </div>
                            <small class="text-muted">Link to the feature, interface page, or pull request worked on.</small>
                        </div>

                        <div class="col-md-6">
                            <label for="tables_used" class="form-label fw-semibold text-slate-800">
                                Tables Used
                            </label>
                            <input type="text" name="tables_used" id="tables_used" class="form-control" placeholder="e.g. users, tasks, daily_work_reports">
                            <small class="text-muted">Database tables queried, modified, or impacted.</small>
                        </div>

                        <div class="col-md-6">
                            <label for="new_tables_fields" class="form-label fw-semibold text-slate-800">
                                New Table / Fields if any <span class="badge bg-secondary-subtle text-secondary fw-normal">Optional</span>
                            </label>
                            <input type="text" name="new_tables_fields" id="new_tables_fields" class="form-control" placeholder="e.g. Added page_link to daily_work_reports">
                            <small class="text-muted">New database tables, migrations, or schema columns introduced.</small>
                        </div>

                        <div class="col-12">
                            <label for="work_description" class="form-label fw-semibold text-slate-800">
                                Description <span class="text-danger">*</span>
                            </label>
                            <textarea name="work_description" id="work_description" rows="3" class="form-control" placeholder="Detail the features built, bugs fixed, or tasks addressed..." required></textarea>
                        </div>

                        <div class="col-12">
                            <label for="remarks" class="form-label fw-semibold text-slate-800">
                                Remarks <span class="badge bg-secondary-subtle text-secondary fw-normal">Optional</span>
                            </label>
                            <textarea name="remarks" id="remarks" rows="2" class="form-control" placeholder="Any blockers, dependencies, or notes for managers..."></textarea>
                        </div>
                    </div>

                    <?php if (!empty($_GET['redirect_to'])): ?>
                        <input type="hidden" name="redirect_to" value="<?= htmlspecialchars($_GET['redirect_to']) ?>">
                    <?php endif; ?>

                    <hr class="my-4 text-muted">

                    <div class="d-flex justify-content-end gap-2">
                        <a href="<?= url('/daily-work-reports') ?>" class="btn btn-light border px-4">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4 d-inline-flex align-items-center gap-2">
                            <i class="bi bi-send-check"></i>
                            <span>Submit Report</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>