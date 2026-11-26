<?php
/**
 * MAR Solutions - Edit Project View
 */
$pageTitle = 'Edit Project: ' . ($project['project_name'] ?? '');
$flashError = Session::flash('error');
?>

<div class="page-header d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="h2 fw-bold text-dark mb-1">
            <i class="bi bi-pencil-square text-primary me-2"></i>Edit Project
        </h1>
        <p class="text-muted small mb-0">Modify project specifications, schedule, or progress metrics.</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="<?= url('/projects/view?id=' . (int) $project['id']) ?>" class="btn btn-outline-info btn-sm shadow-sm">
            <i class="bi bi-eye me-1"></i> View Details
        </a>
        <a href="<?= url('/projects') ?>" class="btn btn-outline-secondary btn-sm shadow-sm">
            <i class="bi bi-arrow-left me-1"></i> Back to Projects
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
        <h2 class="h6 fw-bold mb-0 text-dark">Update Project Definition</h2>
    </div>
    <div class="card-body p-4">
        <form action="<?= url('/projects/update') ?>" method="POST">
            <input type="hidden" name="id" value="<?= (int) $project['id'] ?>">

            <div class="row g-3 mb-4">
                <div class="col-12 col-md-4">
                    <label for="project_code" class="form-label fw-semibold text-secondary small">Project Code</label>
                    <input type="text" class="form-control" name="project_code" id="project_code" value="<?= htmlspecialchars($project['project_code'] ?? '') ?>">
                </div>

                <div class="col-12 col-md-4">
                    <label for="project_type" class="form-label fw-semibold text-secondary small">Lifecycle Type <span class="text-danger">*</span></label>
                    <select class="form-select" name="project_type" id="project_type" required>
                        <option value="ACTIVE" <?= (($project['project_type'] ?? '') === 'ACTIVE') ? 'selected' : '' ?>>Active / Ongoing</option>
                        <option value="PAST" <?= (($project['project_type'] ?? '') === 'PAST') ? 'selected' : '' ?>>Historical / Completed</option>
                    </select>
                </div>

                <div class="col-12 col-md-4">
                    <label for="client_id" class="form-label fw-semibold text-secondary small">Client Organization <span class="text-danger">*</span></label>
                    <select class="form-select" name="client_id" id="client_id" required>
                        <?php foreach ($clients ?? [] as $client): ?>
                            <option value="<?= (int) $client['id'] ?>" <?= ((int) ($project['client_id'] ?? 0) === (int) $client['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($client['client_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-12">
                    <label for="project_name" class="form-label fw-semibold text-secondary small">Project Title <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="project_name" id="project_name" value="<?= htmlspecialchars($project['project_name'] ?? '') ?>" required>
                </div>
            </div>

            <!-- Leadership -->
            <h6 class="text-uppercase text-muted fw-bold fs-7 border-bottom pb-2 mb-3">Project Leadership</h6>
            <div class="row g-3 mb-4">
                <div class="col-12 col-md-3">
                    <label for="director" class="form-label fw-semibold text-secondary small">Director</label>
                    <input type="text" class="form-control" name="director" id="director" value="<?= htmlspecialchars($project['director'] ?? '') ?>">
                </div>
                <div class="col-12 col-md-3">
                    <label for="staff_coordinator" class="form-label fw-semibold text-secondary small">Staff Coordinator</label>
                    <input type="text" class="form-control" name="staff_coordinator" id="staff_coordinator" value="<?= htmlspecialchars($project['staff_coordinator'] ?? '') ?>">
                </div>
                <div class="col-12 col-md-3">
                    <label for="project_manager" class="form-label fw-semibold text-secondary small">Project Manager</label>
                    <input type="text" class="form-control" name="project_manager" id="project_manager" value="<?= htmlspecialchars($project['project_manager'] ?? '') ?>">
                </div>
                <div class="col-12 col-md-3">
                    <label for="reception_source" class="form-label fw-semibold text-secondary small">
                        Source of Project Reception <span class="text-primary">(Person Name)</span>
                    </label>
                    <input type="text" list="reception_person_list_edit" class="form-control" name="reception_source" id="reception_source" placeholder="Full name of person who brought project" value="<?= htmlspecialchars($project['reception_source'] ?? '') ?>">
                    <datalist id="reception_person_list_edit">
                        <?php foreach (($users ?? []) as $u): ?>
                            <option value="<?= htmlspecialchars($u['name']) ?>"><?= htmlspecialchars($u['role']) ?></option>
                        <?php endforeach; ?>
                    </datalist>
                    <small class="text-muted d-block mt-1" style="font-size: 0.72rem;">Enter or select the name of the person who brought this project to the company from the client.</small>
                </div>
            </div>

            <!-- Schedule & Status -->
            <h6 class="text-uppercase text-muted fw-bold fs-7 border-bottom pb-2 mb-3">Timeline, Status & Budget</h6>
            <div class="row g-3 mb-4">
                <div class="col-12 col-md-3">
                    <label for="start_date" class="form-label fw-semibold text-secondary small">Start Date</label>
                    <input type="date" class="form-control" name="start_date" id="start_date" value="<?= htmlspecialchars($project['start_date'] ?? '') ?>">
                </div>
                <div class="col-12 col-md-3">
                    <label for="expected_end_date" class="form-label fw-semibold text-secondary small">Expected End Date</label>
                    <input type="date" class="form-control" name="expected_end_date" id="expected_end_date" value="<?= htmlspecialchars($project['expected_end_date'] ?? '') ?>">
                </div>
                <div class="col-12 col-md-3">
                    <label for="actual_end_date" class="form-label fw-semibold text-secondary small">Actual End Date</label>
                    <input type="date" class="form-control" name="actual_end_date" id="actual_end_date" value="<?= htmlspecialchars($project['actual_end_date'] ?? '') ?>">
                </div>
                <div class="col-12 col-md-3">
                    <label for="status" class="form-label fw-semibold text-secondary small">Status</label>
                    <select class="form-select" name="status" id="status">
                        <?php foreach (['PLANNED', 'IN_PROGRESS', 'ON_HOLD', 'COMPLETED', 'CANCELLED'] as $st): ?>
                            <option value="<?= $st ?>" <?= (($project['status'] ?? '') === $st) ? 'selected' : '' ?>><?= $st ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12 col-md-3">
                    <label for="priority" class="form-label fw-semibold text-secondary small">Priority</label>
                    <select class="form-select" name="priority" id="priority">
                        <?php foreach (['LOW', 'MEDIUM', 'HIGH', 'URGENT'] as $pr): ?>
                            <option value="<?= $pr ?>" <?= (($project['priority'] ?? '') === $pr) ? 'selected' : '' ?>><?= $pr ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12 col-md-3">
                    <label for="progress_percentage" class="form-label fw-semibold text-secondary small">Progress (%)</label>
                    <input type="number" step="1" min="0" max="100" class="form-control" name="progress_percentage" id="progress_percentage" value="<?= (int) ($project['progress_percentage'] ?? 0) ?>">
                </div>
                <div class="col-12 col-md-3">
                    <label for="budget" class="form-label fw-semibold text-secondary small">Budget Amount</label>
                    <input type="number" step="0.01" min="0" class="form-control" name="budget" id="budget" value="<?= htmlspecialchars($project['budget'] ?? '') ?>">
                </div>
                <div class="col-12 col-md-3">
                    <label for="payment_status" class="form-label fw-semibold text-secondary small">Payment Status</label>
                    <select class="form-select" name="payment_status" id="payment_status">
                        <?php foreach (['PENDING', 'PARTIAL', 'PAID', 'NOT_APPLICABLE'] as $ps): ?>
                            <option value="<?= $ps ?>" <?= (($project['payment_status'] ?? '') === $ps) ? 'selected' : '' ?>><?= $ps ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12 col-md-3 payment-field-group" id="payment_date_group">
                    <label for="payment_date" class="form-label fw-semibold text-secondary small">Payment Date</label>
                    <input type="date" class="form-control" name="payment_date" id="payment_date" value="<?= htmlspecialchars($project['payment_date'] ?? '') ?>">
                </div>
                <div class="col-12 col-md-3 payment-field-group" id="remaining_amount_group">
                    <label for="remaining_amount" class="form-label fw-semibold text-secondary small">Remaining Amount (USD)</label>
                    <input type="number" step="0.01" min="0" class="form-control" name="remaining_amount" id="remaining_amount" value="<?= htmlspecialchars($project['remaining_amount'] ?? '') ?>">
                </div>
                <div class="col-12 col-md-3 payment-field-group" id="remaining_payment_date_group">
                    <label for="remaining_payment_date" class="form-label fw-semibold text-secondary small">Remaining Payment Date</label>
                    <input type="date" class="form-control" name="remaining_payment_date" id="remaining_payment_date" value="<?= htmlspecialchars($project['remaining_payment_date'] ?? '') ?>">
                </div>
            </div>

            <script>
            document.addEventListener('DOMContentLoaded', function() {
                const paymentStatusSelect = document.getElementById('payment_status');
                const paymentDateGroup = document.getElementById('payment_date_group');
                const remainingAmountGroup = document.getElementById('remaining_amount_group');
                const remainingPaymentDateGroup = document.getElementById('remaining_payment_date_group');

                function togglePaymentFields() {
                    const status = paymentStatusSelect.value;
                    if (status === 'PARTIAL') {
                        paymentDateGroup.style.display = 'block';
                        remainingAmountGroup.style.display = 'block';
                        remainingPaymentDateGroup.style.display = 'block';
                    } else if (status === 'PAID') {
                        paymentDateGroup.style.display = 'block';
                        remainingAmountGroup.style.display = 'none';
                        remainingPaymentDateGroup.style.display = 'none';
                    } else {
                        paymentDateGroup.style.display = 'none';
                        remainingAmountGroup.style.display = 'none';
                        remainingPaymentDateGroup.style.display = 'none';
                    }
                }

                paymentStatusSelect.addEventListener('change', togglePaymentFields);
                togglePaymentFields();
            });
            </script>

            <!-- Scope & Specs -->
            <h6 class="text-uppercase text-muted fw-bold fs-7 border-bottom pb-2 mb-3">Scope & Technical Specifications</h6>
            <div class="row g-3 mb-4">
                <div class="col-12 col-md-6">
                    <label for="tech_stack" class="form-label fw-semibold text-secondary small">Technology Stack</label>
                    <input type="text" class="form-control" name="tech_stack" id="tech_stack" value="<?= htmlspecialchars($project['tech_stack'] ?? '') ?>">
                </div>
                <div class="col-12 col-md-6">
                    <label for="risks" class="form-label fw-semibold text-secondary small">Known Risks</label>
                    <input type="text" class="form-control" name="risks" id="risks" value="<?= htmlspecialchars($project['risks'] ?? '') ?>">
                </div>
                <div class="col-12 col-md-6">
                    <label for="purpose" class="form-label fw-semibold text-secondary small">Purpose & Objectives</label>
                    <textarea class="form-control" name="purpose" id="purpose" rows="3"><?= htmlspecialchars($project['purpose'] ?? '') ?></textarea>
                </div>
                <div class="col-12 col-md-6">
                    <label for="scope" class="form-label fw-semibold text-secondary small">Scope Definition</label>
                    <textarea class="form-control" name="scope" id="scope" rows="3"><?= htmlspecialchars($project['scope'] ?? '') ?></textarea>
                </div>
                <div class="col-12">
                    <label for="description" class="form-label fw-semibold text-secondary small">Description</label>
                    <textarea class="form-control" name="description" id="description" rows="3"><?= htmlspecialchars($project['description'] ?? '') ?></textarea>
                </div>
            </div>

            <div class="d-flex align-items-center justify-content-end gap-2 pt-3 border-top">
                <a href="<?= url('/projects') ?>" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary shadow-sm">
                    <i class="bi bi-check-lg me-1"></i> Update Project Record
                </button>
            </div>
        </form>
    </div>
</div>