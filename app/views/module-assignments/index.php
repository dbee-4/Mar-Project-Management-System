<?php
$pageTitle = 'Module Assignments';
$module = $module ?? null;
$modules = $modules ?? [];
$people = $people ?? [];
$assignments = $assignments ?? [];
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="<?= url('/dashboard') ?>" class="text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="<?= url('/modules') ?>" class="text-decoration-none">Modules</a></li>
                <li class="breadcrumb-item active" aria-current="page">Assignments</li>
            </ol>
        </nav>
        <h2 class="fw-bold mb-0 text-slate-800">Module Assignments</h2>
        <p class="text-muted small mb-0">Assign project members to specific modules and define their responsibilities.</p>
    </div>
    <?php if ($module): ?>
        <div>
            <a href="<?= url('/modules/view?id=' . (int)$module['id']) ?>" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2">
                <i class="bi bi-arrow-left"></i>
                <span>Back to <?= htmlspecialchars($module['module_name']) ?></span>
            </a>
        </div>
    <?php endif; ?>
</div>

<div class="row g-4 mb-4">
    <?php if (isManager()): ?>
        <!-- Quick Assignment Form -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden sticky-top" style="top: 20px;">
                <div class="card-header bg-white border-0 py-3 px-4 d-flex align-items-center gap-2">
                    <div class="rounded-circle bg-primary-subtle text-primary p-2 d-inline-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                        <i class="bi bi-person-plus-fill"></i>
                    </div>
                    <h5 class="fw-bold mb-0 text-slate-800">Assign Member</h5>
                </div>
                <div class="card-body p-4 pt-0">
                    <form action="<?= url('/module-assignments/store') ?>" method="POST">
                        <div class="mb-3">
                            <div class="btn-group btn-group-sm w-100" role="group">
                                <input type="radio" class="btn-check" name="assign_mode" id="maModeSingle" value="single" checked>
                                <label class="btn btn-outline-primary" for="maModeSingle">Single</label>
                                <input type="radio" class="btn-check" name="assign_mode" id="maModeBulk" value="bulk">
                                <label class="btn btn-outline-primary" for="maModeBulk">Bulk</label>
                            </div>
                        </div>

                        <div class="mb-3 ma-single-field">
                            <label for="module_id" class="form-label fw-semibold text-slate-800">
                                Target Module <span class="text-danger">*</span>
                            </label>
                            <select name="module_id" id="module_id" class="form-select">
                                <option value="">Select Module</option>
                                <?php foreach ($modules as $m): ?>
                                    <option value="<?= (int) $m['id'] ?>" <?= ($module && (int)$module['id'] === (int)$m['id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($m['module_name']) ?> (<?= htmlspecialchars($m['project_name'] ?? 'Project') ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3 ma-single-field">
                            <label for="project_person_id" class="form-label fw-semibold text-slate-800">
                                Project Member <span class="text-danger">*</span>
                            </label>
                            <select name="project_person_id" id="project_person_id" class="form-select">
                                <option value="">Select Member</option>
                                <?php foreach ($people as $person): ?>
                                    <option value="<?= (int) $person['id'] ?>">
                                        <?= htmlspecialchars($person['user_name'] ?? $person['name'] ?? 'Member') ?> - <?= htmlspecialchars($person['role'] ?? 'Member') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="form-text small">Members available on this project.</div>
                        </div>

                        <div class="mb-3 ma-bulk-field d-none">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="form-label fw-semibold text-slate-800 mb-0">Modules <span class="text-danger">*</span></label>
                                <div class="form-check form-check-inline mb-0">
                                    <input class="form-check-input" type="checkbox" id="maSelectAllModules">
                                    <label class="form-check-label small" for="maSelectAllModules">All</label>
                                </div>
                            </div>
                            <div class="border rounded-3 p-2 bg-light" style="max-height: 130px; overflow-y: auto;">
                                <?php foreach ($modules as $m): ?>
                                    <div class="form-check">
                                        <input class="form-check-input ma-bulk-mod-cb" type="checkbox" name="module_ids[]" value="<?= (int) $m['id'] ?>" id="maBulkMod<?= (int) $m['id'] ?>" <?= ($module && (int)$module['id'] === (int)$m['id']) ? 'checked' : '' ?>>
                                        <label class="form-check-label small" for="maBulkMod<?= (int) $m['id'] ?>">
                                            <?= htmlspecialchars($m['module_name']) ?> (<?= htmlspecialchars($m['project_name'] ?? 'Project') ?>)
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="mb-3 ma-bulk-field d-none">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="form-label fw-semibold text-slate-800 mb-0">Project Members <span class="text-danger">*</span></label>
                                <div class="form-check form-check-inline mb-0">
                                    <input class="form-check-input" type="checkbox" id="maSelectAllPeople">
                                    <label class="form-check-label small" for="maSelectAllPeople">All</label>
                                </div>
                            </div>
                            <div class="border rounded-3 p-2 bg-light" style="max-height: 130px; overflow-y: auto;">
                                <?php foreach ($people as $person): ?>
                                    <div class="form-check">
                                        <input class="form-check-input ma-bulk-ppl-cb" type="checkbox" name="project_person_ids[]" value="<?= (int) $person['id'] ?>" id="maBulkPpl<?= (int) $person['id'] ?>">
                                        <label class="form-check-label small" for="maBulkPpl<?= (int) $person['id'] ?>">
                                            <?= htmlspecialchars($person['user_name'] ?? $person['name'] ?? 'Member') ?> - <?= htmlspecialchars($person['role'] ?? 'Member') ?>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="responsibility" class="form-label fw-semibold text-slate-800">Role / Responsibility</label>
                            <input type="text" name="responsibility" id="responsibility" class="form-control" placeholder="e.g. Lead Frontend Developer">
                        </div>

                        <div class="mb-4">
                            <label for="assigned_at" class="form-label fw-semibold text-slate-800">Assignment Date</label>
                            <input type="date" name="assigned_at" id="assigned_at" class="form-control" value="<?= date('Y-m-d') ?>">
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2 d-inline-flex align-items-center justify-content-center gap-2 shadow-sm">
                            <i class="bi bi-link-45deg fs-5"></i>
                            <span>Assign to Module</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Assignments List -->
    <div class="<?= isManager() ? 'col-lg-8' : 'col-12' ?>">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h5 class="fw-bold mb-0 text-slate-800">
                    Current Assignments 
                    <span class="badge bg-primary-subtle text-primary rounded-pill ms-2"><?= count($assignments) ?></span>
                </h5>
                <?php if ($module): ?>
                    <a href="<?= url('/module-assignments') ?>" class="btn btn-sm btn-light border text-muted">
                        <i class="bi bi-x-circle me-1"></i>Clear Filter
                    </a>
                <?php endif; ?>
            </div>

            <?php if (empty($assignments)): ?>
                <div class="text-center py-5 px-3">
                    <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center mb-3 text-muted" style="width: 64px; height: 64px;">
                        <i class="bi bi-people fs-2"></i>
                    </div>
                    <h5 class="fw-bold text-slate-800 mb-1">No Assignments Found</h5>
                    <p class="text-muted small mb-0">Use the form to assign team members to this module.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light text-uppercase text-muted small">
                            <tr>
                                <th class="ps-4">Member</th>
                                <th>Module</th>
                                <th>Project</th>
                                <th>Assigned Date</th>
                                <?php if (isManager()): ?>
                                    <th class="text-end pe-4">Action</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($assignments as $assignment): ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="rounded-circle bg-primary-subtle text-primary fw-bold d-inline-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                                                <?= strtoupper(substr($assignment['user_name'] ?? 'M', 0, 1)) ?>
                                            </div>
                                            <div>
                                                <div class="fw-semibold text-slate-800"><?= htmlspecialchars($assignment['user_name'] ?? '-') ?></div>
                                                <small class="text-muted"><?= htmlspecialchars($assignment['responsibility'] ?? 'Team Member') ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <a href="<?= url('/modules/view?id=' . (int)$assignment['module_id']) ?>" class="fw-semibold text-decoration-none text-slate-800 hover-primary">
                                            <?= htmlspecialchars($assignment['module_name'] ?? '-') ?>
                                        </a>
                                    </td>
                                    <td>
                                        <span class="badge bg-slate-100 text-dark border">
                                            <?= htmlspecialchars($assignment['project_name'] ?? '-') ?>
                                        </span>
                                    </td>
                                    <td>
                                        <small class="text-muted">
                                            <i class="bi bi-calendar3 me-1"></i>
                                            <?= !empty($assignment['assigned_at']) ? date('M d, Y', strtotime($assignment['assigned_at'])) : (!empty($assignment['assigned_date']) ? date('M d, Y', strtotime($assignment['assigned_date'])) : '-') ?>
                                        </small>
                                    </td>
                                    <?php if (isManager()): ?>
                                        <td class="text-end pe-4">
                                            <form action="<?= url('/module-assignments/delete') ?>" method="POST" class="d-inline" onsubmit="return confirm('Remove this member assignment?');">
                                                <input type="hidden" name="id" value="<?= (int) $assignment['id'] ?>">
                                                <button type="submit" class="btn btn-sm btn-light border text-danger" title="Remove Assignment">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    <?php endif; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const singleRadio = document.getElementById('maModeSingle');
    const bulkRadio = document.getElementById('maModeBulk');
    if (!singleRadio || !bulkRadio) return;

    const singleFields = document.querySelectorAll('.ma-single-field');
    const bulkFields = document.querySelectorAll('.ma-bulk-field');
    const modSel = document.getElementById('module_id');
    const pplSel = document.getElementById('project_person_id');

    function syncMode() {
        const isBulk = bulkRadio.checked;
        singleFields.forEach(el => el.classList.toggle('d-none', isBulk));
        bulkFields.forEach(el => el.classList.toggle('d-none', !isBulk));
        modSel.required = !isBulk;
        pplSel.required = !isBulk;
    }

    singleRadio.addEventListener('change', syncMode);
    bulkRadio.addEventListener('change', syncMode);
    syncMode();

    const allMods = document.getElementById('maSelectAllModules');
    if (allMods) allMods.addEventListener('change', function () {
        document.querySelectorAll('.ma-bulk-mod-cb').forEach(cb => cb.checked = this.checked);
    });

    const allPpl = document.getElementById('maSelectAllPeople');
    if (allPpl) allPpl.addEventListener('change', function () {
        document.querySelectorAll('.ma-bulk-ppl-cb').forEach(cb => cb.checked = this.checked);
    });
});
</script>