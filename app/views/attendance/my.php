<div class="container-fluid py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h1 class="h4 fw-bold text-dark mb-1">
                <i class="bi bi-calendar-check text-primary me-2"></i>My Attendance
            </h1>
            <p class="text-muted small mb-0">Daily first-login attendance status and any Admin review notes.</p>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Date</th>
                            <th>First Login Time</th>
                            <th>Status</th>
                            <th>Reviewed By</th>
                            <th class="pe-4">Rejection Reason</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($records)): ?>
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">No attendance records yet.</td>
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
                                    <td><span class="badge <?= $badgeClass ?>"><?= htmlspecialchars($rec['status']) ?></span></td>
                                    <td class="small text-muted"><?= htmlspecialchars($rec['reviewer_name'] ?? '-') ?></td>
                                    <td class="pe-4 small">
                                        <?php if ($rec['status'] === 'REJECTED' && !empty($rec['rejection_reason'])): ?>
                                            <span class="text-danger fw-semibold">
                                                <i class="bi bi-exclamation-circle me-1"></i><?= htmlspecialchars($rec['rejection_reason']) ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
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
