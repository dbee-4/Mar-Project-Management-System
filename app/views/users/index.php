<?php
$error = Session::flash('error');
$success = Session::flash('success');
?>
<div class="container-fluid py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h1 class="h4 fw-bold text-dark mb-1">
                <i class="bi bi-people-fill text-primary me-2"></i>Users &amp; Role Management
            </h1>
            <p class="text-muted small mb-0">View signup details and assign roles (Trainee, Team Member, Project Manager, Admin).</p>
        </div>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show small" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i><?= htmlspecialchars($error) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible fade show small" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i><?= htmlspecialchars($success) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white border-bottom py-2 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span class="small text-muted">Select users for bulk role/status update, or update individually per row.</span>
            <form method="POST" action="<?= url('/users/bulk-update-role') ?>" id="bulkUserRoleForm" class="d-flex flex-wrap align-items-center gap-2 m-0">
                <div id="bulkUserIdsContainer"></div>
                <select name="role" class="form-select form-select-sm" style="width: auto;">
                    <option value="TRAINEE">Trainee</option>
                    <option value="TEAM_MEMBER" selected>Team Member</option>
                    <option value="PROJECT_MANAGER">Project Manager</option>
                    <option value="ADMIN">Admin</option>
                </select>
                <select name="status" class="form-select form-select-sm" style="width: auto;">
                    <option value="ACTIVE">Active</option>
                    <option value="INACTIVE">Inactive</option>
                </select>
                <button type="submit" class="btn btn-sm btn-primary" id="bulkUserApplyBtn" disabled>
                    Apply to Selected (<span id="userSelectedCount">0</span>)
                </button>
            </form>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4" style="width: 36px;">
                                <input type="checkbox" class="form-check-input" id="userSelectAll">
                            </th>
                            <th>User</th>
                            <th>Contact &amp; Personal</th>
                            <th>Category / Academic</th>
                            <th>Joined / DOB</th>
                            <th>Role &amp; Status</th>
                            <th class="text-end pe-4">Update</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($users)): ?>
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">No users found.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($users as $u): ?>
                                <?php
                                    $photoPath = !empty($u['profile_photo']) ? asset('uploads/profiles/' . $u['profile_photo']) : null;
                                    $roleBadgeClass = match ($u['role']) {
                                        'ADMIN' => 'bg-danger-subtle text-danger',
                                        'PROJECT_MANAGER' => 'bg-primary-subtle text-primary',
                                        'TEAM_MEMBER' => 'bg-success-subtle text-success',
                                        default => 'bg-warning-subtle text-warning-emphasis',
                                    };
                                ?>
                                <tr>
                                    <td class="ps-4">
                                        <input type="checkbox" class="form-check-input user-row-cb" value="<?= (int) $u['id'] ?>">
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <?php if ($photoPath): ?>
                                                <img src="<?= htmlspecialchars($photoPath) ?>" alt="Avatar" class="rounded-circle object-fit-cover" style="width: 38px; height: 38px;">
                                            <?php else: ?>
                                                <div class="user-avatar-sm"><?= strtoupper(substr($u['name'], 0, 1)) ?></div>
                                            <?php endif; ?>
                                            <div>
                                                <div class="fw-semibold text-dark"><?= htmlspecialchars($u['name']) ?></div>
                                                <div class="text-muted small"><?= htmlspecialchars($u['email']) ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="small">
                                        <div><i class="bi bi-telephone me-1 text-muted"></i><?= htmlspecialchars($u['mobile_number'] ?: '-') ?></div>
                                        <div class="text-muted"><?= htmlspecialchars($u['gender'] ? ucfirst(strtolower($u['gender'])) : '-') ?></div>
                                    </td>
                                    <td class="small">
                                        <span class="badge bg-light text-dark border"><?= htmlspecialchars($u['category'] ?? 'STAFF') ?></span>
                                        <?php if (($u['category'] ?? '') === 'STUDENT'): ?>
                                            <div class="text-muted mt-1">
                                                <?= htmlspecialchars($u['department'] ?: '-') ?>
                                                <?php if (!empty($u['study_year'])): ?>
                                                    (<?= htmlspecialchars($u['study_year']) ?>)
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="small text-muted">
                                        <div>DOJ: <?= htmlspecialchars($u['date_of_joining'] ?: '-') ?></div>
                                        <div>DOB: <?= htmlspecialchars($u['date_of_birth'] ?: '-') ?></div>
                                    </td>
                                    <td>
                                        <span class="badge <?= $roleBadgeClass ?>"><?= htmlspecialchars(str_replace('_', ' ', $u['role'])) ?></span>
                                        <span class="badge <?= ($u['status'] === 'ACTIVE') ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' ?>">
                                            <?= htmlspecialchars($u['status']) ?>
                                        </span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <form method="POST" action="<?= url('/users/update-role') ?>" class="d-inline-flex align-items-center gap-2">
                                            <input type="hidden" name="user_id" value="<?= (int) $u['id'] ?>">
                                            <select name="role" class="form-select form-select-sm" style="width: auto;">
                                                <?php foreach (['TRAINEE' => 'Trainee', 'TEAM_MEMBER' => 'Team Member', 'PROJECT_MANAGER' => 'Project Manager', 'ADMIN' => 'Admin'] as $rVal => $rLabel): ?>
                                                    <option value="<?= $rVal ?>" <?= ($u['role'] === $rVal) ? 'selected' : '' ?>><?= $rLabel ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                            <select name="status" class="form-select form-select-sm" style="width: auto;">
                                                <option value="ACTIVE" <?= ($u['status'] === 'ACTIVE') ? 'selected' : '' ?>>Active</option>
                                                <option value="INACTIVE" <?= ($u['status'] === 'INACTIVE') ? 'selected' : '' ?>>Inactive</option>
                                            </select>
                                            <button type="submit" class="btn btn-sm btn-primary">Save</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const selectAll = document.getElementById('userSelectAll');
    const rowCbs = document.querySelectorAll('.user-row-cb');
    const applyBtn = document.getElementById('bulkUserApplyBtn');
    const countSpan = document.getElementById('userSelectedCount');
    const idsWrap = document.getElementById('bulkUserIdsContainer');

    function syncUserSelection() {
        const selected = Array.from(rowCbs).filter(cb => cb.checked).map(cb => cb.value);
        countSpan.textContent = selected.length;
        applyBtn.disabled = selected.length === 0;
        idsWrap.innerHTML = selected.map(id => `<input type="hidden" name="user_ids[]" value="${id}">`).join('');
    }

    if (selectAll) {
        selectAll.addEventListener('change', function () {
            rowCbs.forEach(cb => cb.checked = this.checked);
            syncUserSelection();
        });
    }
    rowCbs.forEach(cb => cb.addEventListener('change', syncUserSelection));
});
</script>
