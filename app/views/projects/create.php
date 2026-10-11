<?php
/**
 * MAR Solutions - Create Project View
 */
$pageTitle = 'Add New Project';
$flashError = Session::flash('error');
$old = $_SESSION['old'] ?? [];
unset($_SESSION['old']);
?>

<div class="page-header d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="h2 fw-bold text-dark mb-1">
            <i class="bi bi-kanban text-primary me-2"></i>Create Project
        </h1>
        <p class="text-muted small mb-0">Initialize project scope, scheduling, stakeholder assignments, and budget.</p>
    </div>
    <div>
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
        <h2 class="h6 fw-bold mb-0 text-dark">Project Definition & Governance</h2>
    </div>
    <div class="card-body p-4">
        <form action="<?= url('/projects/store') ?>" method="POST">
            <!-- Basic Identifiers -->
            <div class="row g-3 mb-4">
                <div class="col-12 col-md-4">
                    <label for="project_code" class="form-label fw-semibold text-secondary small">Project Code</label>
                    <input type="text" class="form-control" name="project_code" id="project_code" placeholder="e.g. PRJ-2026-001" value="<?= htmlspecialchars($old['project_code'] ?? '') ?>">
                </div>

                <div class="col-12 col-md-4">
                    <label for="project_type" class="form-label fw-semibold text-secondary small">Project Lifecycle Type <span class="text-danger">*</span></label>
                    <select class="form-select" name="project_type" id="project_type" required>
                        <option value="ACTIVE" selected>Active / Ongoing</option>
                        <option value="PAST">Historical / Completed</option>
                    </select>
                </div>

                <div class="col-12 col-md-4">
                    <label for="client_id" class="form-label fw-semibold text-secondary small">Client Organization <span class="text-danger">*</span></label>
                    <select class="form-select" name="client_id" id="client_id" required>
                        <option value="">Choose a client...</option>
                        <?php foreach ($clients ?? [] as $client): ?>
                            <option value="<?= (int) $client['id'] ?>" <?= ((int) ($old['client_id'] ?? 0) === (int) $client['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($client['client_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-12">
                    <label for="project_name" class="form-label fw-semibold text-secondary small">Project Name / Title <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="project_name" id="project_name" placeholder="e.g. Enterprise Cloud ERP Modernization" value="<?= htmlspecialchars($old['project_name'] ?? '') ?>" required>
                </div>
            </div>

            <!-- Leadership & Stakeholders -->
            <h6 class="text-uppercase text-muted fw-bold fs-7 border-bottom pb-2 mb-3">Project Leadership</h6>
            <div class="row g-3 mb-4">
                <div class="col-12 col-md-3">
                    <label for="director" class="form-label fw-semibold text-secondary small">Director</label>
                    <input type="text" class="form-control" name="director" id="director" placeholder="Director Name" value="<?= htmlspecialchars($old['director'] ?? '') ?>">
                </div>
                <div class="col-12 col-md-3">
                    <label for="staff_coordinator" class="form-label fw-semibold text-secondary small">Staff Coordinator</label>
                    <input type="text" class="form-control" name="staff_coordinator" id="staff_coordinator" placeholder="Coordinator Name" value="<?= htmlspecialchars($old['staff_coordinator'] ?? '') ?>">
                </div>
                <div class="col-12 col-md-3">
                    <label for="project_manager" class="form-label fw-semibold text-secondary small">Project Manager</label>
                    <input type="text" class="form-control" name="project_manager" id="project_manager" placeholder="PM Name" value="<?= htmlspecialchars($old['project_manager'] ?? '') ?>">
                </div>
                <div class="col-12 col-md-3">
                    <label for="reception_source" class="form-label fw-semibold text-secondary small">
                        Source of Project Reception <span class="text-primary">(Person Name)</span>
                    </label>
                    <input type="text" list="reception_person_list" class="form-control" name="reception_source" id="reception_source" placeholder="Full name of person who brought project" value="<?= htmlspecialchars($old['reception_source'] ?? '') ?>">
                    <datalist id="reception_person_list">
                        <?php foreach (($users ?? []) as $u): ?>
                            <option value="<?= htmlspecialchars($u['name']) ?>"><?= htmlspecialchars($u['role']) ?></option>
                        <?php endforeach; ?>
                    </datalist>
                    <small class="text-muted d-block mt-1" style="font-size: 0.72rem;">Enter or select the name of the person who brought this project to the company from the client.</small>
                </div>
            </div>

            <!-- Scheduling & Metrics -->
            <h6 class="text-uppercase text-muted fw-bold fs-7 border-bottom pb-2 mb-3">Timeline, Status & Budget</h6>
            <div class="row g-3 mb-4">
                <div class="col-12 col-md-3">
                    <label for="start_date" class="form-label fw-semibold text-secondary small">Project Start Date</label>
                    <input type="date" class="form-control" name="start_date" id="start_date" value="<?= htmlspecialchars($old['start_date'] ?? date('Y-m-d')) ?>">
                </div>
                <div class="col-12 col-md-3">
                    <label for="expected_end_date" class="form-label fw-semibold text-secondary small">Expected Project End Date</label>
                    <input type="date" class="form-control" name="expected_end_date" id="expected_end_date" value="<?= htmlspecialchars($old['expected_end_date'] ?? '') ?>">
                </div>
                <div class="col-12 col-md-3">
                    <label for="actual_end_date" class="form-label fw-semibold text-secondary small">Actual Project End Date</label>
                    <input type="date" class="form-control" name="actual_end_date" id="actual_end_date" value="<?= htmlspecialchars($old['actual_end_date'] ?? '') ?>">
                    <small class="text-muted d-block" style="font-size: 0.72rem;">Leave blank if project is currently active.</small>
                </div>
                <div class="col-12 col-md-3">
                    <label for="status" class="form-label fw-semibold text-secondary small">Current Status</label>
                    <select class="form-select" name="status" id="status">
                        <option value="PLANNED">Planned</option>
                        <option value="IN_PROGRESS" selected>In Progress</option>
                        <option value="ON_HOLD">On Hold</option>
                        <option value="COMPLETED">Completed</option>
                        <option value="CANCELLED">Cancelled</option>
                    </select>
                </div>
                <div class="col-12 col-md-3">
                    <label for="priority" class="form-label fw-semibold text-secondary small">Priority</label>
                    <select class="form-select" name="priority" id="priority">
                        <option value="LOW">Low</option>
                        <option value="MEDIUM" selected>Medium</option>
                        <option value="HIGH">High</option>
                        <option value="URGENT">Urgent</option>
                    </select>
                </div>
                <div class="col-12 col-md-3">
                    <label for="progress_percentage" class="form-label fw-semibold text-secondary small">Progress (%)</label>
                    <input type="number" step="1" min="0" max="100" class="form-control" name="progress_percentage" id="progress_percentage" value="<?= htmlspecialchars($old['progress_percentage'] ?? '0') ?>">
                </div>
                <div class="col-12 col-md-3">
                    <label for="expected_duration" class="form-label fw-semibold text-secondary small">Expected Duration (Days)</label>
                    <input type="number" min="0" class="form-control" name="expected_duration" id="expected_duration" placeholder="e.g. 180" value="<?= htmlspecialchars($old['expected_duration'] ?? '') ?>">
                </div>
                <div class="col-12 col-md-3">
                    <label for="budget" class="form-label fw-semibold text-secondary small">Budget Amount (USD)</label>
                    <input type="number" step="0.01" min="0" class="form-control" name="budget" id="budget" placeholder="e.g. 50000.00" value="<?= htmlspecialchars($old['budget'] ?? '') ?>">
                </div>
                <div class="col-12 col-md-3">
                    <label for="payment_status" class="form-label fw-semibold text-secondary small">Payment Status</label>
                    <select class="form-select" name="payment_status" id="payment_status">
                        <option value="PENDING" <?= (($old['payment_status'] ?? 'PENDING') === 'PENDING') ? 'selected' : '' ?>>Pending</option>
                        <option value="PARTIAL" <?= (($old['payment_status'] ?? '') === 'PARTIAL') ? 'selected' : '' ?>>Partial</option>
                        <option value="PAID" <?= (($old['payment_status'] ?? '') === 'PAID') ? 'selected' : '' ?>>Paid</option>
                        <option value="NOT_APPLICABLE" <?= (($old['payment_status'] ?? '') === 'NOT_APPLICABLE') ? 'selected' : '' ?>>N/A</option>
                    </select>
                </div>
                <div class="col-12 col-md-3 payment-field-group" id="payment_date_group">
                    <label for="payment_date" class="form-label fw-semibold text-secondary small">Payment Date</label>
                    <input type="date" class="form-control" name="payment_date" id="payment_date" value="<?= htmlspecialchars($old['payment_date'] ?? '') ?>">
                </div>
                <div class="col-12 col-md-3 payment-field-group" id="remaining_amount_group">
                    <label for="remaining_amount" class="form-label fw-semibold text-secondary small">Remaining Amount (USD)</label>
                    <input type="number" step="0.01" min="0" class="form-control" name="remaining_amount" id="remaining_amount" placeholder="e.g. 25000.00" value="<?= htmlspecialchars($old['remaining_amount'] ?? '') ?>">
                </div>
                <div class="col-12 col-md-3 payment-field-group" id="remaining_payment_date_group">
                    <label for="remaining_payment_date" class="form-label fw-semibold text-secondary small">Remaining Payment Date</label>
                    <input type="date" class="form-control" name="remaining_payment_date" id="remaining_payment_date" value="<?= htmlspecialchars($old['remaining_payment_date'] ?? '') ?>">
                </div>
            </div>

            <script>
            document.addEventListener('DOMContentLoaded', function() {
                const paymentStatusSelect = document.getElementById('payment_status');
                const paymentDateGroup = document.getElementById('payment_date_group');
                const remainingAmountGroup = document.getElementById('remaining_amount_group');
                const remainingPaymentDateGroup = document.getElementById('remaining_payment_date_group');

                const paymentDateInput = document.getElementById('payment_date');
                const remainingAmountInput = document.getElementById('remaining_amount');
                const remainingPaymentDateInput = document.getElementById('remaining_payment_date');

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

            <!-- Scope, Description & Tech Stack -->
            <h6 class="text-uppercase text-muted fw-bold fs-7 border-bottom pb-2 mb-3">Scope & Technical Specifications</h6>
            <div class="row g-3 mb-4">
                <div class="col-12 col-md-6">
                    <label for="tech_stack" class="form-label fw-semibold text-secondary small">Technology Stack</label>
                    <input type="text" class="form-control" name="tech_stack" id="tech_stack" placeholder="PHP 8, MySQL, Docker, React, AWS" value="<?= htmlspecialchars($old['tech_stack'] ?? '') ?>">
                </div>
                <div class="col-12 col-md-6">
                    <label for="risks" class="form-label fw-semibold text-secondary small">Known Risks & Mitigation</label>
                    <input type="text" class="form-control" name="risks" id="risks" placeholder="API rate limits, third-party SLA" value="<?= htmlspecialchars($old['risks'] ?? '') ?>">
                </div>
                <div class="col-12 col-md-6">
                    <label for="purpose" class="form-label fw-semibold text-secondary small">Project Purpose / Objectives</label>
                    <textarea class="form-control" name="purpose" id="purpose" rows="3" placeholder="Core mission and measurable deliverables"><?= htmlspecialchars($old['purpose'] ?? '') ?></textarea>
                </div>
                <div class="col-12 col-md-6">
                    <label for="scope" class="form-label fw-semibold text-secondary small">Project Scope & Deliverables</label>
                    <textarea class="form-control" name="scope" id="scope" rows="3" placeholder="Key deliverables, boundary of work"><?= htmlspecialchars($old['scope'] ?? '') ?></textarea>
                </div>
                <div class="col-12">
                    <label for="description" class="form-label fw-semibold text-secondary small">Comprehensive Description</label>
                    <textarea class="form-control" name="description" id="description" rows="3" placeholder="Detailed architectural and business requirements"><?= htmlspecialchars($old['description'] ?? '') ?></textarea>
                </div>
            </div>

            <div class="d-flex align-items-center justify-content-end gap-2 pt-3 border-top">
                <a href="<?= url('/projects') ?>" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary shadow-sm">
                    <i class="bi bi-check-lg me-1"></i> Save Project Record
                </button>
            </div>
        </form>
    </div>
</div>