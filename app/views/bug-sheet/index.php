<?php
$bugs = $bugs ?? [];
$projects = $projects ?? [];
$users = $users ?? [];
$filters = $filters ?? [];
$error = Session::flash('error');
$success = Session::flash('success');
$currentUid = (int) (currentUserId() ?? 0);
?>
<div class="container-fluid py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h1 class="h4 fw-bold text-dark mb-1">
                <i class="bi bi-bug-fill text-danger me-2"></i>QA &amp; Bug Tracking Sheet
            </h1>
            <p class="text-muted small mb-0">Log test executions, track defects across projects, and notify assignees.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <button type="button" class="btn btn-outline-success btn-sm d-inline-flex align-items-center gap-1 shadow-sm" onclick="exportBugSheetCsv()">
                <i class="bi bi-file-earmark-arrow-down"></i>
                <span>Export CSV</span>
            </button>
            <button type="button" class="btn btn-primary btn-sm d-inline-flex align-items-center gap-1 shadow-sm" data-bs-toggle="modal" data-bs-target="#addBugModal">
                <i class="bi bi-plus-lg"></i>
                <span>New Entry</span>
            </button>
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

    <!-- Filters -->
    <div class="card border-0 shadow-sm rounded-4 mb-3">
        <div class="card-body py-3">
            <form method="GET" action="<?= url('/bug-sheet') ?>" id="bugFilterForm" class="row g-2 align-items-end">
                <div class="col-md-2">
                    <label class="form-label small text-muted mb-1">Project</label>
                    <select name="project_id" id="filterProject" class="form-select form-select-sm bug-live-filter">
                        <option value="">All Projects</option>
                        <?php foreach ($projects as $p): ?>
                            <option value="<?= (int) $p['id'] ?>" <?= ((string) ($filters['project_id'] ?? '') === (string) $p['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($p['project_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted mb-1">Execution Status</label>
                    <select name="execution_status" id="filterStatus" class="form-select form-select-sm bug-live-filter">
                        <option value="">All</option>
                        <option value="PASS" <?= (($filters['execution_status'] ?? '') === 'PASS') ? 'selected' : '' ?>>Pass</option>
                        <option value="FAIL" <?= (($filters['execution_status'] ?? '') === 'FAIL') ? 'selected' : '' ?>>Fail</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted mb-1">Severity</label>
                    <select name="bug_severity" id="filterSeverity" class="form-select form-select-sm bug-live-filter">
                        <option value="">All</option>
                        <?php foreach (['LOW' => 'Low', 'MEDIUM' => 'Medium', 'HIGH' => 'High', 'CRITICAL' => 'Critical'] as $val => $lbl): ?>
                            <option value="<?= $val ?>" <?= (($filters['bug_severity'] ?? '') === $val) ? 'selected' : '' ?>><?= $lbl ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted mb-1">Reported To</label>
                    <select name="reported_to_id" id="filterReportedTo" class="form-select form-select-sm bug-live-filter">
                        <option value="">All Users</option>
                        <?php foreach ($users as $u): ?>
                            <option value="<?= (int) $u['id'] ?>" <?= ((string) ($filters['reported_to_id'] ?? '') === (string) $u['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($u['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted mb-1">Search</label>
                    <input type="text" name="search" id="filterSearch" class="form-control form-control-sm bug-live-filter" placeholder="Module, page..." value="<?= htmlspecialchars($filters['search'] ?? '') ?>">
                </div>
                <div class="col-md-2 d-flex gap-1">
                    <button type="button" id="resetBugFilters" class="btn btn-sm btn-outline-secondary w-100">Reset</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Excel-style Sheet View -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0 small" id="bugSheetTable">
                    <thead class="table-light text-nowrap">
                        <tr>
                            <th class="ps-3">Id</th>
                            <th>Project Name</th>
                            <th>Module</th>
                            <th>Page</th>
                            <th>Input Data</th>
                            <th>Expected Results</th>
                            <th>Actual Results</th>
                            <th>Execution Status</th>
                            <th>Bug Severity</th>
                            <th>Bug Priority</th>
                            <th>Tested By</th>
                            <th>Reported To</th>
                            <th>Fixed By</th>
                            <th>Remarks</th>
                            <th class="text-center pe-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($bugs)): ?>
                            <tr>
                                <td colspan="15" class="text-center py-5 text-muted">
                                    No entries yet. Click <strong>New Entry</strong> to add the first QA / bug record.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($bugs as $b): ?>
                                <?php
                                    $statusClass = ($b['execution_status'] === 'PASS')
                                        ? 'bug-outline-success'
                                        : 'bug-outline-danger';
                                    $sevClass = match ($b['bug_severity']) {
                                        'CRITICAL' => 'bug-outline-danger',
                                        'HIGH' => 'bug-outline-warning',
                                        'MEDIUM' => 'bug-outline-info',
                                        default => 'bug-outline-secondary',
                                    };
                                    $priClass = match ($b['bug_priority']) {
                                        'CRITICAL' => 'bug-outline-danger',
                                        'HIGH' => 'bug-outline-warning',
                                        'MEDIUM' => 'bug-outline-primary',
                                        default => 'bug-outline-secondary',
                                    };
                                ?>
                                <tr class="bug-row"
                                    data-project="<?= (int) ($b['project_id'] ?? 0) ?>"
                                    data-status="<?= htmlspecialchars($b['execution_status']) ?>"
                                    data-severity="<?= htmlspecialchars($b['bug_severity']) ?>"
                                    data-reported-to="<?= (int) ($b['reported_to_id'] ?? 0) ?>"
                                    data-search="<?= htmlspecialchars(strtolower(($b['module_name'] ?? '') . ' ' . ($b['page_name'] ?? '') . ' ' . ($b['actual_results'] ?? '') . ' ' . ($b['remarks'] ?? ''))) ?>">
                                    <td class="ps-3 fw-bold"><?= (int) $b['id'] ?></td>
                                    <td class="text-nowrap fw-semibold"><?= htmlspecialchars($b['project_name'] ?? 'General') ?></td>
                                    <td class="text-nowrap"><?= htmlspecialchars($b['module_name']) ?></td>
                                    <td class="text-nowrap font-monospace"><?= htmlspecialchars($b['page_name']) ?></td>
                                    <td style="min-width: 150px;"><?= nl2br(htmlspecialchars($b['input_data'] ?? '-')) ?></td>
                                    <td style="min-width: 220px;"><?= nl2br(htmlspecialchars($b['expected_results'])) ?></td>
                                    <td style="min-width: 220px;"><?= nl2br(htmlspecialchars($b['actual_results'])) ?></td>
                                    <td class="text-nowrap">
                                        <span class="badge <?= $statusClass ?>"><?= htmlspecialchars(ucfirst(strtolower($b['execution_status']))) ?></span>
                                    </td>
                                    <td class="text-nowrap">
                                        <span class="badge <?= $sevClass ?>"><?= htmlspecialchars(ucfirst(strtolower($b['bug_severity']))) ?></span>
                                    </td>
                                    <td class="text-nowrap">
                                        <span class="badge <?= $priClass ?>"><?= htmlspecialchars(ucfirst(strtolower($b['bug_priority']))) ?></span>
                                    </td>
                                    <td class="text-nowrap"><?= htmlspecialchars($b['tested_by_name'] ?? '-') ?></td>
                                    <td class="text-nowrap"><?= htmlspecialchars($b['reported_to_name'] ?? '-') ?></td>
                                    <td class="text-nowrap"><?= htmlspecialchars($b['fixed_by_name'] ?? '-') ?></td>
                                    <td style="min-width: 140px;"><?= nl2br(htmlspecialchars($b['remarks'] ?? '-')) ?></td>
                                    <td class="text-center text-nowrap pe-3">
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-outline-primary edit-bug-btn"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editBugModal"
                                            data-id="<?= (int) $b['id'] ?>"
                                            data-project_id="<?= (int) ($b['project_id'] ?? 0) ?>"
                                            data-module_name="<?= htmlspecialchars($b['module_name']) ?>"
                                            data-page_name="<?= htmlspecialchars($b['page_name']) ?>"
                                            data-input_data="<?= htmlspecialchars($b['input_data'] ?? '') ?>"
                                            data-expected_results="<?= htmlspecialchars($b['expected_results']) ?>"
                                            data-actual_results="<?= htmlspecialchars($b['actual_results']) ?>"
                                            data-execution_status="<?= htmlspecialchars($b['execution_status']) ?>"
                                            data-bug_severity="<?= htmlspecialchars($b['bug_severity']) ?>"
                                            data-bug_priority="<?= htmlspecialchars($b['bug_priority']) ?>"
                                            data-tested_by_id="<?= (int) ($b['tested_by_id'] ?? 0) ?>"
                                            data-reported_to_id="<?= (int) ($b['reported_to_id'] ?? 0) ?>"
                                            data-fixed_by_id="<?= (int) ($b['fixed_by_id'] ?? 0) ?>"
                                            data-remarks="<?= htmlspecialchars($b['remarks'] ?? '') ?>"
                                            title="Edit Entry"
                                        >
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <form method="POST" action="<?= url('/bug-sheet/delete') ?>" class="d-inline" onsubmit="return confirm('Delete entry #<?= (int) $b['id'] ?>?');">
                                            <input type="hidden" name="id" value="<?= (int) $b['id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete Entry">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <tr id="noMatchingBugsRow" class="d-none">
                                <td colspan="15" class="text-center py-4 text-muted">No matching entries found for the selected filters.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add New Entry Modal -->
<div class="modal fade" id="addBugModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <form method="POST" action="<?= url('/bug-sheet/store') ?>" class="modal-content border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="bi bi-plus-circle text-primary me-2"></i>New QA / Bug Entry</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Project Name</label>
                        <select name="project_id" class="form-select">
                            <option value="">-- General / Other --</option>
                            <?php foreach ($projects as $p): ?>
                                <option value="<?= (int) $p['id'] ?>"><?= htmlspecialchars($p['project_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Module <span class="text-danger">*</span></label>
                        <input type="text" name="module_name" class="form-control" placeholder="e.g. Jewel Loan" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Page <span class="text-danger">*</span></label>
                        <input type="text" name="page_name" class="form-control" placeholder="e.g. aster-jewel-loan-receipt.php" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label small fw-semibold">Input Data</label>
                        <textarea name="input_data" class="form-control" rows="2" placeholder="Test inputs or steps..."></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Expected Results <span class="text-danger">*</span></label>
                        <textarea name="expected_results" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Actual Results <span class="text-danger">*</span></label>
                        <textarea name="actual_results" class="form-control" rows="3" required></textarea>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Execution Status <span class="text-danger">*</span></label>
                        <select name="execution_status" class="form-select bug-color-select" required>
                            <option value="FAIL">Fail</option>
                            <option value="PASS">Pass</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Bug Severity <span class="text-danger">*</span></label>
                        <select name="bug_severity" class="form-select bug-color-select" required>
                            <option value="LOW">Low</option>
                            <option value="MEDIUM" selected>Medium</option>
                            <option value="HIGH">High</option>
                            <option value="CRITICAL">Critical</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Bug Priority <span class="text-danger">*</span></label>
                        <select name="bug_priority" class="form-select bug-color-select" required>
                            <option value="LOW">Low</option>
                            <option value="MEDIUM" selected>Medium</option>
                            <option value="HIGH">High</option>
                            <option value="CRITICAL">Critical</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Tested By</label>
                        <select name="tested_by_id" class="form-select">
                            <option value="">-- Select User --</option>
                            <?php foreach ($users as $u): ?>
                                <option value="<?= (int) $u['id'] ?>" <?= ((int) $u['id'] === $currentUid) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($u['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Reported To</label>
                        <select name="reported_to_id" class="form-select">
                            <option value="">-- Select User --</option>
                            <?php foreach ($users as $u): ?>
                                <option value="<?= (int) $u['id'] ?>"><?= htmlspecialchars($u['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Fixed By</label>
                        <select name="fixed_by_id" class="form-select">
                            <option value="">-- Select User --</option>
                            <?php foreach ($users as $u): ?>
                                <option value="<?= (int) $u['id'] ?>"><?= htmlspecialchars($u['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label small fw-semibold">Remarks</label>
                        <textarea name="remarks" class="form-control" rows="2" placeholder="e.g. Issue fixed"></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Entry</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Entry Modal -->
<div class="modal fade" id="editBugModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <form method="POST" action="<?= url('/bug-sheet/update') ?>" class="modal-content border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square text-primary me-2"></i>Update Entry #<span id="editBugIdLabel"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" id="editBugId">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Project Name</label>
                        <select name="project_id" id="editProjectId" class="form-select">
                            <option value="">-- General / Other --</option>
                            <?php foreach ($projects as $p): ?>
                                <option value="<?= (int) $p['id'] ?>"><?= htmlspecialchars($p['project_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Module <span class="text-danger">*</span></label>
                        <input type="text" name="module_name" id="editModuleName" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Page <span class="text-danger">*</span></label>
                        <input type="text" name="page_name" id="editPageName" class="form-control" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label small fw-semibold">Input Data</label>
                        <textarea name="input_data" id="editInputData" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Expected Results <span class="text-danger">*</span></label>
                        <textarea name="expected_results" id="editExpectedResults" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Actual Results <span class="text-danger">*</span></label>
                        <textarea name="actual_results" id="editActualResults" class="form-control" rows="3" required></textarea>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Execution Status <span class="text-danger">*</span></label>
                        <select name="execution_status" id="editExecutionStatus" class="form-select bug-color-select" required>
                            <option value="PASS">Pass</option>
                            <option value="FAIL">Fail</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Bug Severity <span class="text-danger">*</span></label>
                        <select name="bug_severity" id="editBugSeverity" class="form-select bug-color-select" required>
                            <option value="LOW">Low</option>
                            <option value="MEDIUM">Medium</option>
                            <option value="HIGH">High</option>
                            <option value="CRITICAL">Critical</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Bug Priority <span class="text-danger">*</span></label>
                        <select name="bug_priority" id="editBugPriority" class="form-select bug-color-select" required>
                            <option value="LOW">Low</option>
                            <option value="MEDIUM">Medium</option>
                            <option value="HIGH">High</option>
                            <option value="CRITICAL">Critical</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Tested By</label>
                        <select name="tested_by_id" id="editTestedById" class="form-select">
                            <option value="">-- Select User --</option>
                            <?php foreach ($users as $u): ?>
                                <option value="<?= (int) $u['id'] ?>"><?= htmlspecialchars($u['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Reported To</label>
                        <select name="reported_to_id" id="editReportedToId" class="form-select">
                            <option value="">-- Select User --</option>
                            <?php foreach ($users as $u): ?>
                                <option value="<?= (int) $u['id'] ?>"><?= htmlspecialchars($u['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Fixed By</label>
                        <select name="fixed_by_id" id="editFixedById" class="form-select">
                            <option value="">-- Select User --</option>
                            <?php foreach ($users as $u): ?>
                                <option value="<?= (int) $u['id'] ?>"><?= htmlspecialchars($u['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label small fw-semibold">Remarks</label>
                        <textarea name="remarks" id="editRemarks" class="form-control" rows="2"></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<style>
.bug-outline-success,
.bug-outline-danger,
.bug-outline-warning,
.bug-outline-info,
.bug-outline-primary,
.bug-outline-secondary {
    background-color: transparent !important;
    border-width: 1.5px !important;
    border-style: solid !important;
}
.bug-outline-success   { color: #15803d !important; border-color: #16a34a !important; }
.bug-outline-danger    { color: #dc2626 !important; border-color: #dc2626 !important; }
.bug-outline-warning   { color: #b45309 !important; border-color: #f59e0b !important; }
.bug-outline-info      { color: #0369a1 !important; border-color: #0ea5e9 !important; }
.bug-outline-primary   { color: #4338ca !important; border-color: #4f46e5 !important; }
.bug-outline-secondary { color: #475569 !important; border-color: #64748b !important; }
.bug-color-select {
    background-color: #ffffff !important;
    border-width: 1.5px !important;
    font-weight: 600 !important;
}
</style>

<script>
const BUG_SELECT_PALETTE = {
    PASS:     { color: '#15803d', border: '#16a34a' },
    FAIL:     { color: '#dc2626', border: '#dc2626' },
    LOW:      { color: '#475569', border: '#64748b' },
    MEDIUM:   { color: '#0369a1', border: '#0ea5e9' },
    HIGH:     { color: '#b45309', border: '#f59e0b' },
    CRITICAL: { color: '#dc2626', border: '#dc2626' }
};

function applySelectOutlineColor(sel) {
    const palette = BUG_SELECT_PALETTE[sel.value];
    if (palette) {
        sel.style.setProperty('color', palette.color, 'important');
        sel.style.setProperty('border-color', palette.border, 'important');
        sel.style.setProperty('background-color', '#ffffff', 'important');
    }
}

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.bug-color-select').forEach(function (sel) {
        applySelectOutlineColor(sel);
        sel.addEventListener('change', function () {
            applySelectOutlineColor(this);
        });
    });

    function runLiveBugFilter() {
        const proj = document.getElementById('filterProject').value;
        const status = document.getElementById('filterStatus').value;
        const sev = document.getElementById('filterSeverity').value;
        const rep = document.getElementById('filterReportedTo').value;
        const q = document.getElementById('filterSearch').value.trim().toLowerCase();

        let visibleCount = 0;
        document.querySelectorAll('#bugSheetTable tbody tr.bug-row').forEach(function (row) {
            const matchProj = !proj || row.dataset.project === proj;
            const matchStatus = !status || row.dataset.status === status;
            const matchSev = !sev || row.dataset.severity === sev;
            const matchRep = !rep || row.dataset.reportedTo === rep;
            const matchQ = !q || (row.dataset.search || '').includes(q);
            const show = matchProj && matchStatus && matchSev && matchRep && matchQ;
            row.classList.toggle('d-none', !show);
            if (show) visibleCount++;
        });

        const noMatchRow = document.getElementById('noMatchingBugsRow');
        if (noMatchRow) {
            noMatchRow.classList.toggle('d-none', visibleCount > 0);
        }
    }

    document.querySelectorAll('.bug-live-filter').forEach(function (el) {
        el.addEventListener('change', runLiveBugFilter);
        if (el.tagName === 'INPUT') {
            el.addEventListener('input', runLiveBugFilter);
        }
    });

    const resetBtn = document.getElementById('resetBugFilters');
    if (resetBtn) {
        resetBtn.addEventListener('click', function () {
            document.getElementById('filterProject').value = '';
            document.getElementById('filterStatus').value = '';
            document.getElementById('filterSeverity').value = '';
            document.getElementById('filterReportedTo').value = '';
            document.getElementById('filterSearch').value = '';
            runLiveBugFilter();
        });
    }

    document.querySelectorAll('.edit-bug-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('editBugId').value = this.dataset.id;
            document.getElementById('editBugIdLabel').textContent = this.dataset.id;
            document.getElementById('editProjectId').value = this.dataset.project_id === '0' ? '' : this.dataset.project_id;
            document.getElementById('editModuleName').value = this.dataset.module_name;
            document.getElementById('editPageName').value = this.dataset.page_name;
            document.getElementById('editInputData').value = this.dataset.input_data;
            document.getElementById('editExpectedResults').value = this.dataset.expected_results;
            document.getElementById('editActualResults').value = this.dataset.actual_results;
            document.getElementById('editExecutionStatus').value = this.dataset.execution_status;
            document.getElementById('editBugSeverity').value = this.dataset.bug_severity;
            document.getElementById('editBugPriority').value = this.dataset.bug_priority;
            applySelectOutlineColor(document.getElementById('editExecutionStatus'));
            applySelectOutlineColor(document.getElementById('editBugSeverity'));
            applySelectOutlineColor(document.getElementById('editBugPriority'));
            document.getElementById('editTestedById').value = this.dataset.tested_by_id === '0' ? '' : this.dataset.tested_by_id;
            document.getElementById('editReportedToId').value = this.dataset.reported_to_id === '0' ? '' : this.dataset.reported_to_id;
            document.getElementById('editFixedById').value = this.dataset.fixed_by_id === '0' ? '' : this.dataset.fixed_by_id;
            document.getElementById('editRemarks').value = this.dataset.remarks;
        });
    });
});

function exportBugSheetCsv() {
    const table = document.getElementById('bugSheetTable');
    const rows = Array.from(table.querySelectorAll('tr')).filter(r => !r.classList.contains('d-none') && r.id !== 'noMatchingBugsRow');
    const csv = rows.map(row => {
        const cells = Array.from(row.querySelectorAll('th, td'));
        // Exclude last Actions column
        return cells.slice(0, -1).map(c => '"' + c.innerText.replace(/\s+/g, ' ').trim().replace(/"/g, '""') + '"').join(',');
    }).join('\n');
    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = 'qa_bug_sheet_' + new Date().toISOString().slice(0, 10) + '.csv';
    link.click();
}
</script>
