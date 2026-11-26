<?php
$error = Session::flash('error');
$success = Session::flash('success');
?>
<div class="container-fluid py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h1 class="h4 fw-bold text-dark mb-1">
                <i class="bi bi-calendar2-check-fill text-primary me-2"></i>Attendance List (Admin)
            </h1>
            <p class="text-muted small mb-0">Daily first-login attendance submissions awaiting or completing Admin review.</p>
        </div>

        <form method="GET" action="<?= url('/attendance') ?>" class="d-flex flex-wrap gap-2 align-items-center">
            <select name="status" class="form-select form-select-sm" style="width: auto;">
                <option value="">All Statuses</option>
                <option value="PENDING" <?= ($filterStatus === 'PENDING') ? 'selected' : '' ?>>Pending</option>
                <option value="APPROVED" <?= ($filterStatus === 'APPROVED') ? 'selected' : '' ?>>Approved</option>
                <option value="REJECTED" <?= ($filterStatus === 'REJECTED') ? 'selected' : '' ?>>Rejected</option>
            </select>
            <input type="date" name="date" class="form-control form-control-sm" value="<?= htmlspecialchars($filterDate) ?>" style="width: auto;">
            <button type="submit" class="btn btn-sm btn-primary">Filter</button>
            <a href="<?= url('/attendance') ?>" class="btn btn-sm btn-outline-secondary">Reset</a>
        </form>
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
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Date</th>
                            <th>Login Time</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Rejection Reason</th>
                            <th class="text-end pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($records)): ?>
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">No attendance records found.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($records as $rec): ?>
                                <?php
                                    $badgeClass = match ($rec['status']) {
                                        'APPROVED' => 'bg-success-subtle text-success',
                                        'REJECTED' => 'bg-danger-subtle text-danger',
                                        default => 'bg-warning-subtle text-warning-emphasis',
                                    };
                                ?>
                                <tr>
                                    <td class="ps-4 fw-semibold"><?= htmlspecialchars($rec['attendance_date']) ?></td>
                                    <td><?= htmlspecialchars(date('h:i A', strtotime($rec['login_time']))) ?></td>
                                    <td><?= htmlspecialchars($rec['name']) ?></td>
                                    <td class="text-muted small"><?= htmlspecialchars($rec['email']) ?></td>
                                    <td><span class="badge bg-light text-dark border"><?= htmlspecialchars(str_replace('_', ' ', $rec['user_role'] ?? '-')) ?></span></td>
                                    <td><span class="badge <?= $badgeClass ?>"><?= htmlspecialchars($rec['status']) ?></span></td>
                                    <td class="small text-danger"><?= htmlspecialchars($rec['rejection_reason'] ?? '-') ?></td>
                                    <td class="text-end pe-4">
                                        <div class="d-inline-flex gap-1">
                                            <form method="POST" action="<?= url('/attendance/approve') ?>">
                                                <input type="hidden" name="id" value="<?= (int) $rec['id'] ?>">
                                                <button type="submit" class="btn btn-sm btn-success" <?= ($rec['status'] === 'APPROVED') ? 'disabled' : '' ?>>
                                                    <i class="bi bi-check-lg"></i> Approve
                                                </button>
                                            </form>
                                            <button
                                                type="button"
                                                class="btn btn-sm btn-outline-danger reject-attendance-btn"
                                                data-bs-toggle="modal"
                                                data-bs-target="#rejectAttendanceModal"
                                                data-id="<?= (int) $rec['id'] ?>"
                                                data-name="<?= htmlspecialchars($rec['name']) ?>"
                                                data-date="<?= htmlspecialchars($rec['attendance_date']) ?>"
                                            >
                                                <i class="bi bi-x-lg"></i> Reject
                                            </button>
                                        </div>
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

<!-- Reject Reason Modal -->
<div class="modal fade" id="rejectAttendanceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="<?= url('/attendance/reject') ?>" class="modal-content border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Reject Attendance</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" id="rejectAttendanceId">
                <p class="small text-muted mb-3">
                    Rejecting attendance for <strong id="rejectAttendanceName"></strong> on <strong id="rejectAttendanceDate"></strong>.
                </p>
                <label for="rejection_reason" class="form-label fw-semibold small">
                    Reason for Rejection <span class="text-danger">*</span>
                </label>
                <textarea id="rejection_reason" name="rejection_reason" class="form-control" rows="3" placeholder="Enter reason to display to the user..." required></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-danger">Confirm Rejection</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.reject-attendance-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('rejectAttendanceId').value = this.dataset.id;
            document.getElementById('rejectAttendanceName').textContent = this.dataset.name;
            document.getElementById('rejectAttendanceDate').textContent = this.dataset.date;
            document.getElementById('rejection_reason').value = '';
        });
    });
});
</script>
