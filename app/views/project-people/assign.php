<?php
/**
 * MAR Solutions - Assign Project Person View
 */
$pageTitle = 'Assign Project Member';
$project = $project ?? null;
$projects = $projects ?? [];
$users = $users ?? [];
$flashError = Session::flash('error');
?>

<div class="page-header d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="h2 fw-bold text-dark mb-1">
            <i class="bi bi-person-plus-fill text-primary me-2"></i>Assign Team Member
        </h1>
        <p class="text-muted small mb-0">Allocate personnel to project governance and development.</p>
    </div>
    <div>
        <a href="<?= url('/project-people' . ($project ? '?project_id=' . (int) $project['id'] : '')) ?>" class="btn btn-outline-secondary btn-sm shadow-sm">
            <i class="bi bi-arrow-left me-1"></i> Back to Members
        </a>
    </div>
</div>

<?php if ($flashError): ?>
    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
        <div><?= htmlspecialchars($flashError) ?></div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-header bg-white py-3">
        <h2 class="h6 fw-bold mb-0 text-dark">Member Assignment Details</h2>
    </div>
    <div class="card-body p-4">
        <form method="POST" action="<?= url('/project-people/store') ?>">
            <div class="mb-3">
                <div class="btn-group btn-group-sm" role="group" aria-label="Assignment Mode">
                    <input type="radio" class="btn-check" name="assign_mode" id="ppModeSingle" value="single" checked>
                    <label class="btn btn-outline-primary" for="ppModeSingle">Single Member</label>
                    <input type="radio" class="btn-check" name="assign_mode" id="ppModeBulk" value="bulk">
                    <label class="btn btn-outline-primary" for="ppModeBulk">Bulk Members</label>
                </div>
            </div>
            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <label for="project_id" class="form-label fw-semibold text-secondary small">
                        Target Project <span class="text-danger">*</span>
                    </label>
                    <select class="form-select" name="project_id" id="project_id" required>
                        <option value="">Select project...</option>
                        <?php foreach ($projects ?? [] as $p): ?>
                            <option value="<?= (int) $p['id'] ?>" <?= ($project && (int) $project['id'] === (int) $p['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($p['project_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-12 col-md-6 pp-single-field">
                    <label for="user_id" class="form-label fw-semibold text-secondary small">
                        Registered User <span class="text-danger">*</span>
                    </label>
                    <select class="form-select" name="user_id" id="user_id">
                        <option value="">Select team member...</option>
                        <?php foreach ($users ?? [] as $u): ?>
                            <option value="<?= (int) $u['id'] ?>">
                                <?= htmlspecialchars($u['name']) ?> (<?= htmlspecialchars($u['role']) ?> &bull; <?= htmlspecialchars($u['email']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-12 col-md-6 pp-single-field">
                    <label for="person_name" class="form-label fw-semibold text-secondary small">
                        Custom Name (Optional override)
                    </label>
                    <input type="text" class="form-control" name="person_name" id="person_name" placeholder="Leave blank to use user's name">
                </div>

                <div class="col-12 pp-bulk-field d-none">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="form-label fw-semibold text-secondary small mb-0">
                            Select Multiple Users <span class="text-danger">*</span>
                        </label>
                        <div class="form-check form-check-inline mb-0">
                            <input class="form-check-input" type="checkbox" id="ppSelectAllUsers">
                            <label class="form-check-label small" for="ppSelectAllUsers">Select All</label>
                        </div>
                    </div>
                    <div class="border rounded-3 p-2 bg-light" style="max-height: 190px; overflow-y: auto;">
                        <?php foreach ($users ?? [] as $u): ?>
                            <div class="form-check">
                                <input class="form-check-input pp-bulk-user-cb" type="checkbox" name="user_ids[]" value="<?= (int) $u['id'] ?>" id="ppBulkUser<?= (int) $u['id'] ?>">
                                <label class="form-check-label small" for="ppBulkUser<?= (int) $u['id'] ?>">
                                    <?= htmlspecialchars($u['name']) ?> <span class="text-muted">(<?= htmlspecialchars($u['role']) ?> &bull; <?= htmlspecialchars($u['email']) ?>)</span>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <label for="role" class="form-label fw-semibold text-secondary small">
                        Assigned Project Role
                    </label>
                    <input type="text" class="form-control" name="role" id="role" placeholder="e.g. Lead Backend Engineer, UI Designer, QA">
                </div>

                <div class="col-12 col-md-6">
                    <label for="assigned_at" class="form-label fw-semibold text-secondary small">
                        Assignment Start Date
                    </label>
                    <input type="date" class="form-control" name="assigned_at" id="assigned_at" value="<?= date('Y-m-d') ?>">
                </div>

                <div class="col-12 col-md-6">
                    <label for="responsibility" class="form-label fw-semibold text-secondary small">
                        Specific Scope & Responsibility
                    </label>
                    <input type="text" class="form-control" name="responsibility" id="responsibility" placeholder="e.g. Database schema & microservices">
                </div>
            </div>

            <div class="d-flex align-items-center justify-content-end gap-2 mt-4 pt-3 border-top">
                <a href="<?= url('/project-people' . ($project ? '?project_id=' . (int) $project['id'] : '')) ?>" class="btn btn-secondary">
                    Cancel
                </a>
                <button type="submit" class="btn btn-primary shadow-sm">
                    <i class="bi bi-person-check-fill me-1"></i> Save Assignment
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const singleRadio = document.getElementById('ppModeSingle');
    const bulkRadio = document.getElementById('ppModeBulk');
    const singleFields = document.querySelectorAll('.pp-single-field');
    const bulkFields = document.querySelectorAll('.pp-bulk-field');
    const selectAll = document.getElementById('ppSelectAllUsers');

    function syncMode() {
        const isBulk = bulkRadio.checked;
        singleFields.forEach(el => el.classList.toggle('d-none', isBulk));
        bulkFields.forEach(el => el.classList.toggle('d-none', !isBulk));
    }

    singleRadio.addEventListener('change', syncMode);
    bulkRadio.addEventListener('change', syncMode);
    syncMode();

    if (selectAll) {
        selectAll.addEventListener('change', function () {
            document.querySelectorAll('.pp-bulk-user-cb').forEach(cb => cb.checked = this.checked);
        });
    }
});
</script>