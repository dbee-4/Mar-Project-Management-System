<?php
$error = Session::flash('error');
$success = Session::flash('success');
$photoUrl = !empty($user['profile_photo']) ? asset('uploads/profiles/' . $user['profile_photo']) : null;
?>
<div class="container-fluid py-3">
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

    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-primary-subtle">
        <div class="card-body p-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <span class="badge bg-warning text-dark mb-2">Trainee Workspace (Restricted Access)</span>
                <h1 class="h4 fw-bold text-dark mb-1">Welcome, <?= htmlspecialchars($user['name'] ?? 'Trainee') ?>!</h1>
                <p class="text-muted small mb-0">
                    Your account is currently assigned the <strong>Trainee</strong> role. Project modules and company tools are restricted until an Administrator updates your role.
                </p>
            </div>
            <a href="<?= url('/profile') ?>" class="btn btn-primary btn-sm">
                <i class="bi bi-person-gear me-1"></i> Edit My Profile
            </a>
        </div>
    </div>

    <div class="row g-4">
        <!-- Profile Summary -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <?php if ($photoUrl): ?>
                            <img src="<?= htmlspecialchars($photoUrl) ?>" alt="Profile" class="rounded-circle object-fit-cover border" style="width: 64px; height: 64px;">
                        <?php else: ?>
                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold" style="width: 64px; height: 64px; font-size: 1.5rem;">
                                <?= strtoupper(substr($user['name'] ?? 'T', 0, 1)) ?>
                            </div>
                        <?php endif; ?>
                        <div>
                            <h5 class="fw-bold mb-0"><?= htmlspecialchars($user['name'] ?? '') ?></h5>
                            <div class="text-muted small"><?= htmlspecialchars($user['email'] ?? '') ?></div>
                            <span class="badge bg-light text-dark border mt-1"><?= htmlspecialchars($user['category'] ?? 'STAFF') ?></span>
                        </div>
                    </div>
                    <hr>
                    <div class="row g-2 small">
                        <div class="col-6"><span class="text-muted">Mobile:</span> <strong><?= htmlspecialchars($user['mobile_number'] ?: '-') ?></strong></div>
                        <div class="col-6"><span class="text-muted">Gender:</span> <strong><?= htmlspecialchars($user['gender'] ? ucfirst(strtolower($user['gender'])) : '-') ?></strong></div>
                        <div class="col-6"><span class="text-muted">Joined:</span> <strong><?= htmlspecialchars($user['date_of_joining'] ?: '-') ?></strong></div>
                        <div class="col-6"><span class="text-muted">DOB:</span> <strong><?= htmlspecialchars($user['date_of_birth'] ?: '-') ?></strong></div>
                        <?php if (($user['category'] ?? '') === 'STUDENT'): ?>
                            <div class="col-6"><span class="text-muted">Department:</span> <strong><?= htmlspecialchars($user['department'] ?: '-') ?></strong></div>
                            <div class="col-6"><span class="text-muted">Year:</span> <strong><?= htmlspecialchars($user['study_year'] ?: '-') ?></strong></div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Attendance Status -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3">
                    <h6 class="fw-bold mb-0"><i class="bi bi-calendar-check text-primary me-2"></i>My Attendance Status</h6>
                    <a href="<?= url('/attendance/my') ?>" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                <div class="card-body p-4">
                    <?php if (!empty($todayAttendance)): ?>
                        <?php
                            $tStatus = $todayAttendance['status'];
                            $alertType = match ($tStatus) {
                                'APPROVED' => 'alert-success',
                                'REJECTED' => 'alert-danger',
                                default => 'alert-warning',
                            };
                        ?>
                        <div class="alert <?= $alertType ?> mb-3 small">
                            <div class="fw-bold">
                                Today (<?= htmlspecialchars($todayAttendance['attendance_date']) ?> at <?= htmlspecialchars(date('h:i A', strtotime($todayAttendance['login_time']))) ?>):
                                <?= htmlspecialchars($tStatus) ?>
                            </div>
                            <?php if ($tStatus === 'REJECTED' && !empty($todayAttendance['rejection_reason'])): ?>
                                <div class="mt-1">
                                    <strong>Reason for Rejection:</strong> <?= htmlspecialchars($todayAttendance['rejection_reason']) ?>
                                </div>
                            <?php elseif ($tStatus === 'PENDING'): ?>
                                <div class="mt-1">Awaiting Administrator approval.</div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>Status</th>
                                    <th>Reason</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($recentAttendances)): ?>
                                    <tr><td colspan="4" class="text-muted text-center py-3">No attendance records yet.</td></tr>
                                <?php else: ?>
                                    <?php foreach ($recentAttendances as $att): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($att['attendance_date']) ?></td>
                                            <td><?= htmlspecialchars(date('h:i A', strtotime($att['login_time']))) ?></td>
                                            <td>
                                                <span class="badge <?= ($att['status'] === 'APPROVED') ? 'bg-success-subtle text-success' : (($att['status'] === 'REJECTED') ? 'bg-danger-subtle text-danger' : 'bg-warning-subtle text-warning-emphasis') ?>">
                                                    <?= htmlspecialchars($att['status']) ?>
                                                </span>
                                            </td>
                                            <td class="small text-danger"><?= htmlspecialchars($att['rejection_reason'] ?? '-') ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
