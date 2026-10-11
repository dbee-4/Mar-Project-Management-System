<?php
$pageTitle = 'Daily Work Sheet';

// Identify active member
$activeMember = null;
if ($activeTab !== 'all') {
    foreach ($members as $m) {
        if ((string)$m['id'] === (string)$activeTab) {
            $activeMember = $m;
            break;
        }
    }
}

// Current sheet reports
$currentSheetReports = ($activeTab === 'all') ? ($allReports ?? []) : ($reportsByUser[$activeTab] ?? []);

// Calculate sheet metrics
$totalHours = 0;
$completedCount = 0;
$blockedCount = 0;
foreach ($currentSheetReports as $r) {
    $totalHours += (float) ($r['hours_spent'] ?? 0);
    $st = strtoupper($r['status'] ?? '');
    if ($st === 'COMPLETED') $completedCount++;
    if ($st === 'BLOCKED') $blockedCount++;
}
$totalRows = count($currentSheetReports);

$flashSuccess = flash('success');
$flashError = flash('error');
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-3">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="<?= url('/dashboard') ?>" class="text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="<?= url('/daily-work-reports') ?>" class="text-decoration-none">Daily Reports</a></li>
                <li class="breadcrumb-item active" aria-current="page">Daily Work Sheet</li>
            </ol>
        </nav>
        <div class="d-flex align-items-center gap-2">
            <div class="rounded-3 bg-success-subtle text-success p-2 d-inline-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                <i class="bi bi-file-earmark-spreadsheet-fill fs-5"></i>
            </div>
            <div>
                <h2 class="fw-bold mb-0 text-slate-800 fs-4">Daily Work Sheet</h2>
                <p class="text-muted small mb-0">Multi-tab collaborative spreadsheet tracking tasks, modules, page URLs, database tables, and effort.</p>
            </div>
        </div>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2">
        <a href="<?= url('/daily-work-reports') ?>" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1 shadow-sm">
            <i class="bi bi-list-ul"></i>
            <span>List View</span>
        </a>
        <button type="button" class="btn btn-outline-success btn-sm d-inline-flex align-items-center gap-1 shadow-sm" onclick="exportSheetToCsv()">
            <i class="bi bi-file-earmark-arrow-down"></i>
            <span>Export CSV</span>
        </button>
        <button type="button" class="btn btn-outline-primary btn-sm d-inline-flex align-items-center gap-1 shadow-sm d-print-none" onclick="window.print()">
            <i class="bi bi-printer"></i>
            <span>Print Sheet</span>
        </button>
        <button type="button" class="btn btn-primary btn-sm d-inline-flex align-items-center gap-1 shadow-sm" data-bs-toggle="modal" data-bs-target="#addWorkRowModal">
            <i class="bi bi-plus-lg"></i>
            <span>Add Row to Sheet</span>
        </button>
    </div>
</div>

<?php if ($flashSuccess): ?>
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
        <i class="bi bi-check-circle-fill me-2 fs-5"></i>
        <div><?= htmlspecialchars($flashSuccess) ?></div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>
<?php if ($flashError): ?>
    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
        <div><?= htmlspecialchars($flashError) ?></div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<!-- Sheet Summary KPI Strip -->
<div class="row g-2 mb-3">
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small text-uppercase fw-semibold d-block">Current Sheet</span>
                    <h6 class="fw-bold text-slate-800 mb-0 mt-1 text-truncate" style="max-width: 170px;">
                        <?= $activeTab === 'all' ? 'Consolidated (All Members)' : htmlspecialchars($activeMember['name'] ?? 'Member') ?>
                    </h6>
                </div>
                <div class="rounded-circle bg-primary-subtle text-primary p-2 d-inline-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                    <i class="bi bi-person-workspace"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small text-uppercase fw-semibold d-block">Total Entries</span>
                    <h5 class="fw-bold text-slate-800 mb-0 mt-1"><?= $totalRows ?> <small class="text-muted fw-normal" style="font-size: 0.8rem;">rows</small></h5>
                </div>
                <div class="rounded-circle bg-info-subtle text-info p-2 d-inline-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                    <i class="bi bi-table"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small text-uppercase fw-semibold d-block">Total Time</span>
                    <h5 class="fw-bold text-success mb-0 mt-1"><?= number_format($totalHours, 2) ?> <small class="text-muted fw-normal" style="font-size: 0.8rem;">hrs</small></h5>
                </div>
                <div class="rounded-circle bg-success-subtle text-success p-2 d-inline-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                    <i class="bi bi-clock-history"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small text-uppercase fw-semibold d-block">Completion</span>
                    <h5 class="fw-bold text-primary mb-0 mt-1">
                        <?= $completedCount ?> <small class="text-muted fw-normal" style="font-size: 0.8rem;">completed</small>
                        <?php if ($blockedCount > 0): ?>
                            <span class="badge bg-danger-subtle text-danger ms-1" style="font-size: 0.7rem;"><?= $blockedCount ?> blocked</span>
                        <?php endif; ?>
                    </h5>
                </div>
                <div class="rounded-circle bg-warning-subtle text-warning p-2 d-inline-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                    <i class="bi bi-check2-circle"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Main Spreadsheet Container -->
<div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4 worksheet-card">
    
    <!-- Top Google Sheet Style Tab Bar -->
    <div class="card-header bg-light border-bottom p-0 px-2 pt-2 d-print-none">
        <ul class="nav nav-tabs border-0 flex-nowrap overflow-x-auto sheet-tab-bar" id="worksheetTabs" role="tablist">
            <?php if (isManager()): ?>
                <li class="nav-item me-1" role="presentation">
                    <a href="<?= url('/daily-work-reports/sheet?tab=all') ?>" 
                       class="nav-link sheet-tab-link <?= $activeTab === 'all' ? 'active' : '' ?>">
                        <i class="bi bi-grid-3x3-gap-fill me-1 text-primary"></i>
                        <span class="fw-semibold">All Members</span>
                        <span class="badge rounded-pill bg-secondary-subtle text-secondary ms-1"><?= count($allReports) ?></span>
                    </a>
                </li>
            <?php endif; ?>

            <?php foreach ($members as $member): ?>
                <?php
                    $isCurrent = (string)$member['id'] === (string)$activeTab;
                    $isSelf = (int)$member['id'] === (int)Auth::id();
                    $memberRowCount = count($reportsByUser[$member['id']] ?? []);
                ?>
                <li class="nav-item me-1" role="presentation">
                    <a href="<?= url('/daily-work-reports/sheet?tab=' . (int)$member['id']) ?>" 
                       class="nav-link sheet-tab-link <?= $isCurrent ? 'active' : '' ?>">
                        <i class="bi <?= $isSelf ? 'bi-person-check-fill text-success' : 'bi-file-earmark-spreadsheet text-secondary' ?> me-1"></i>
                        <span class="fw-semibold text-truncate" style="max-width: 140px; display: inline-block; vertical-align: bottom;">
                            <?= htmlspecialchars($member['name']) ?>
                            <?php if ($isSelf): ?>
                                <small class="text-primary fw-bold">(You)</small>
                            <?php endif; ?>
                        </span>
                        <span class="badge rounded-pill <?= $isCurrent ? 'bg-primary text-white' : 'bg-secondary-subtle text-secondary' ?> ms-1">
                            <?= $memberRowCount ?>
                        </span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>

    <!-- Sheet Controls Bar -->
    <div class="p-3 bg-white border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2 d-print-none">
        <div class="d-flex align-items-center gap-2 flex-grow-1" style="max-width: 400px;">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-search"></i></span>
                <input type="text" id="sheetFilterInput" class="form-control bg-light border-start-0" placeholder="Filter rows in sheet by module, task, table..." onkeyup="filterSheetRows()">
            </div>
        </div>
        <div class="d-flex align-items-center gap-2 small text-muted">
            <span class="badge bg-light text-dark border">
                <i class="bi bi-info-circle me-1 text-primary"></i>
                Active Sheet: <strong class="text-slate-800"><?= $activeTab === 'all' ? 'Consolidated Portfolio' : htmlspecialchars($activeMember['name'] ?? 'Member') ?></strong>
            </span>
            <span class="d-none d-md-inline text-muted">•</span>
            <span class="d-none d-md-inline"><i class="bi bi-arrow-left-right me-1"></i>Horizontal scroll enabled</span>
        </div>
    </div>

    <!-- The Spreadsheet Table -->
    <div class="table-responsive sheet-table-container">
        <table class="table table-bordered table-hover align-middle mb-0 sheet-grid-table" id="worksheetDataTable">
            <thead class="sheet-table-head text-uppercase text-muted">
                <tr>
                    <th class="text-center sheet-th-index" style="width: 45px;">#</th>
                    <th class="sheet-th" style="width: 110px;">Date</th>
                    <th class="sheet-th" style="width: 150px;">Project</th>
                    <th class="sheet-th" style="width: 140px;">Module</th>
                    <th class="sheet-th" style="width: 180px;">Page Link</th>
                    <th class="sheet-th" style="width: 170px;">Tasks</th>
                    <th class="sheet-th" style="width: 170px;">Tables used</th>
                    <th class="sheet-th" style="width: 170px;">New Table / Fields if any</th>
                    <th class="sheet-th" style="min-width: 250px;">Description</th>
                    <th class="sheet-th text-end" style="width: 100px;">Time (Hrs)</th>
                    <th class="sheet-th" style="min-width: 150px;">Remarks</th>
                    <th class="sheet-th text-center" style="width: 120px;">Status</th>
                    <th class="sheet-th text-center d-print-none" style="width: 80px;">Action</th>
                </tr>
            </thead>
            <tbody id="sheetTableBody">
                <?php if (empty($currentSheetReports)): ?>
                    <tr class="empty-sheet-row">
                        <td colspan="13" class="text-center py-5">
                            <div class="py-4">
                                <div class="rounded-circle bg-light text-muted d-inline-flex align-items-center justify-content-center mb-2" style="width: 54px; height: 54px;">
                                    <i class="bi bi-file-earmark-spreadsheet fs-3"></i>
                                </div>
                                <h6 class="fw-bold text-slate-800 mb-1">No Entries on This Sheet Tab</h6>
                                <p class="text-muted small mb-3">No work has been logged for this sheet yet. Click below to add the first row.</p>
                                <button type="button" class="btn btn-sm btn-primary d-inline-flex align-items-center gap-1 shadow-sm" data-bs-toggle="modal" data-bs-target="#addWorkRowModal">
                                    <i class="bi bi-plus-lg"></i>
                                    <span>Add Row Now</span>
                                </button>
                            </div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($currentSheetReports as $index => $row): ?>
                        <?php
                            $status = strtoupper($row['status'] ?? 'IN_PROGRESS');
                            $statusBadge = match($status) {
                                'COMPLETED' => 'bg-success-subtle text-success border border-success-subtle',
                                'IN_PROGRESS' => 'bg-primary-subtle text-primary border border-primary-subtle',
                                'BLOCKED' => 'bg-danger-subtle text-danger border border-danger-subtle',
                                default => 'bg-secondary-subtle text-secondary border border-secondary-subtle'
                            };
                            $canDelete = isManager() || ((int)($row['user_id'] ?? 0) === (int)Auth::id());
                        ?>
                        <tr class="sheet-data-row" data-search="<?= strtolower(htmlspecialchars(($row['project_name'] ?? '') . ' ' . ($row['module_name'] ?? '') . ' ' . ($row['task_name'] ?? '') . ' ' . ($row['tables_used'] ?? '') . ' ' . ($row['work_description'] ?? '') . ' ' . ($row['user_name'] ?? ''))) ?>">
                            <!-- Row # -->
                            <td class="text-center sheet-cell-index text-muted small fw-semibold">
                                <?= $index + 1 ?>
                            </td>

                            <!-- 1. Date -->
                            <td class="sheet-cell text-nowrap fw-semibold text-slate-800 small">
                                <i class="bi bi-calendar3 me-1 text-muted"></i>
                                <?= !empty($row['report_date']) ? date('M d, Y', strtotime($row['report_date'])) : '-' ?>
                                <?php if ($activeTab === 'all' && !empty($row['user_name'])): ?>
                                    <small class="d-block text-muted fw-normal">
                                        <i class="bi bi-person me-1"></i><?= htmlspecialchars($row['user_name']) ?>
                                    </small>
                                <?php endif; ?>
                            </td>

                            <!-- 2. Project -->
                            <td class="sheet-cell fw-semibold text-slate-800 small">
                                <span class="d-inline-block text-truncate" style="max-width: 140px;" title="<?= htmlspecialchars($row['project_name'] ?? '-') ?>">
                                    <i class="bi bi-folder2 text-primary me-1"></i>
                                    <?= htmlspecialchars($row['project_name'] ?? '-') ?>
                                </span>
                            </td>

                            <!-- 3. Module -->
                            <td class="sheet-cell small text-slate-800">
                                <span class="badge bg-light text-dark border d-inline-block text-truncate" style="max-width: 130px;" title="<?= htmlspecialchars($row['module_name'] ?? '-') ?>">
                                    <i class="bi bi-boxes me-1 text-secondary"></i>
                                    <?= htmlspecialchars($row['module_name'] ?? '-') ?>
                                </span>
                            </td>

                            <!-- 4. Page Link -->
                            <td class="sheet-cell small">
                                <?php if (!empty($row['page_link'])): ?>
                                    <a href="<?= htmlspecialchars($row['page_link']) ?>" target="_blank" class="sheet-page-link text-decoration-none d-inline-flex align-items-center gap-1" title="<?= htmlspecialchars($row['page_link']) ?>">
                                        <i class="bi bi-box-arrow-up-right text-primary"></i>
                                        <span class="text-truncate" style="max-width: 150px;"><?= htmlspecialchars($row['page_link']) ?></span>
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted fst-italic">—</span>
                                <?php endif; ?>
                            </td>

                            <!-- 5. Tasks -->
                            <td class="sheet-cell small fw-semibold text-slate-800">
                                <a href="<?= url('/tasks/view?id=' . (int)($row['task_id'] ?? 0)) ?>" class="text-decoration-none text-slate-800 text-truncate d-block" style="max-width: 160px;" title="<?= htmlspecialchars($row['task_name'] ?? 'Task') ?>">
                                    <i class="bi bi-check2-square text-success me-1"></i>
                                    <?= htmlspecialchars($row['task_name'] ?? 'Task') ?>
                                </a>
                            </td>

                            <!-- 6. Tables used -->
                            <td class="sheet-cell small font-monospace">
                                <?php if (!empty($row['tables_used'])): ?>
                                    <span class="sheet-code-pill d-inline-block text-truncate" style="max-width: 160px;" title="<?= htmlspecialchars($row['tables_used']) ?>">
                                        <?= htmlspecialchars($row['tables_used']) ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted fst-italic">—</span>
                                <?php endif; ?>
                            </td>

                            <!-- 7. New Table / Fields if any (Optional) -->
                            <td class="sheet-cell small font-monospace">
                                <?php if (!empty($row['new_tables_fields'])): ?>
                                    <span class="sheet-code-pill-new d-inline-block text-truncate" style="max-width: 160px;" title="<?= htmlspecialchars($row['new_tables_fields']) ?>">
                                        <?= htmlspecialchars($row['new_tables_fields']) ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted fst-italic">—</span>
                                <?php endif; ?>
                            </td>

                            <!-- 8. Description -->
                            <td class="sheet-cell small text-secondary" style="line-height: 1.4;">
                                <div class="sheet-desc-text" title="<?= htmlspecialchars($row['work_description'] ?? '') ?>">
                                    <?= htmlspecialchars($row['work_description'] ?? '-') ?>
                                </div>
                            </td>

                            <!-- 9. Time (Hrs) -->
                            <td class="sheet-cell text-end fw-bold text-slate-800 small font-monospace">
                                <span class="badge badge-hours px-2 py-1">
                                    <?= number_format((float)($row['hours_spent'] ?? 0), 2) ?> hrs
                                </span>
                            </td>

                            <!-- 10. Remarks (Optional) -->
                            <td class="sheet-cell small text-muted">
                                <?php if (!empty($row['remarks'])): ?>
                                    <span class="d-inline-block text-truncate" style="max-width: 160px;" title="<?= htmlspecialchars($row['remarks']) ?>">
                                        <i class="bi bi-chat-left-text me-1 text-secondary"></i>
                                        <?= htmlspecialchars($row['remarks']) ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted fst-italic">—</span>
                                <?php endif; ?>
                            </td>

                            <!-- 11. Status -->
                            <td class="sheet-cell text-center">
                                <span class="badge rounded-pill px-2 py-1 fw-semibold small <?= $statusBadge ?>">
                                    <?= htmlspecialchars(str_replace('_', ' ', $status)) ?>
                                </span>
                            </td>

                            <!-- Action -->
                            <td class="sheet-cell text-center d-print-none">
                                <div class="btn-group btn-group-sm">
                                    <a href="<?= url('/daily-work-reports/view?id=' . (int)$row['id']) ?>" class="btn btn-light border text-primary" title="View Detail Card">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <?php if ($canDelete): ?>
                                        <form action="<?= url('/daily-work-reports/delete') ?>" method="POST" class="d-inline" onsubmit="return confirm('Delete this work row?');">
                                            <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                            <input type="hidden" name="redirect_to" value="daily-work-reports/sheet?tab=<?= htmlspecialchars($activeTab) ?>">
                                            <button type="submit" class="btn btn-light border text-danger" title="Delete Row">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Bottom Sheet Status Bar (Google Sheets Style) -->
    <div class="card-footer bg-light border-top px-3 py-2 d-flex flex-wrap align-items-center justify-content-between small text-muted">
        <div class="d-flex align-items-center gap-3">
            <span><i class="bi bi-grid me-1"></i>Sheet: <strong><?= $activeTab === 'all' ? 'All Members' : htmlspecialchars($activeMember['name'] ?? 'Member') ?></strong></span>
            <span>•</span>
            <span><i class="bi bi-list-ol me-1"></i><strong id="sheetVisibleRowCount"><?= $totalRows ?></strong> rows</span>
            <span>•</span>
            <span><i class="bi bi-clock me-1"></i>Sum Hours: <strong class="text-success"><?= number_format($totalHours, 2) ?> hrs</strong></span>
        </div>
        <div>
            <span class="text-muted"><i class="bi bi-shield-check me-1 text-success"></i>Synced & Secure</span>
        </div>
    </div>
</div>

<!-- Quick Add Row Modal -->
<div class="modal fade" id="addWorkRowModal" tabindex="-1" aria-labelledby="addWorkRowModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom py-3 px-4">
                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-circle bg-primary-subtle text-primary p-2 d-inline-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                        <i class="bi bi-table"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold text-slate-800" id="addWorkRowModalLabel">Add Row to Daily Work Sheet</h5>
                        <small class="text-muted">Enter task work details to append directly to the sheet</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form action="<?= url('/daily-work-reports/store') ?>" method="POST">
                <input type="hidden" name="redirect_to" value="daily-work-reports/sheet?tab=<?= htmlspecialchars($activeTab) ?>">
                
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <!-- Date -->
                        <div class="col-md-6">
                            <label for="modal_report_date" class="form-label fw-semibold text-slate-800">
                                Date <span class="text-danger">*</span>
                            </label>
                            <input type="date" id="modal_report_date" class="form-control bg-light" value="<?= date('Y-m-d') ?>" readonly disabled>
                            <input type="hidden" name="report_date" value="<?= date('Y-m-d') ?>">
                        </div>

                        <!-- Member Assignment -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-slate-800">
                                <?= isTeamMember() ? 'Team Member' : 'Assigned Member <span class="text-danger">*</span>' ?>
                            </label>
                            <?php if (isTeamMember()): ?>
                                <input type="hidden" name="user_id" value="<?= (int) Auth::id() ?>">
                                <div class="form-control bg-light d-flex align-items-center gap-2 py-2">
                                    <div class="rounded-circle bg-primary-subtle text-primary fw-bold d-inline-flex align-items-center justify-content-center" style="width: 24px; height: 24px; font-size: 0.7rem;">
                                        <?= strtoupper(substr(Auth::user()['name'] ?? 'U', 0, 1)) ?>
                                    </div>
                                    <span class="fw-semibold text-slate-800"><?= htmlspecialchars(Auth::user()['name'] ?? 'You') ?></span>
                                    <span class="badge bg-primary-subtle text-primary ms-auto" style="font-size: 0.65rem;">Logged In</span>
                                </div>
                            <?php else: ?>
                                <select name="user_id" id="modal_user_id" class="form-select" required>
                                    <?php foreach ($members as $m): ?>
                                        <?php 
                                            $isSelected = ($activeTab !== 'all' && (int)$activeTab === (int)$m['id']) || ($activeTab === 'all' && (int)$m['id'] === (int)Auth::id());
                                        ?>
                                        <option value="<?= (int) $m['id'] ?>" <?= $isSelected ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($m['name']) ?> (<?= htmlspecialchars($m['role']) ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            <?php endif; ?>
                        </div>

                        <!-- Task -->
                        <div class="col-12">
                            <label for="modal_task_id" class="form-label fw-semibold text-slate-800">
                                Tasks <span class="text-danger">*</span>
                            </label>
                            <select name="task_id" id="modal_task_id" class="form-select" required>
                                <option value="">Select Task from pipeline...</option>
                                <?php foreach ($tasks ?? [] as $t): ?>
                                    <option value="<?= (int) $t['id'] ?>">
                                        <?= htmlspecialchars($t['task_name']) ?> — [<?= htmlspecialchars($t['project_name'] ?? 'Project') ?> / <?= htmlspecialchars($t['module_name'] ?? 'Module') ?>]
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Page Link -->
                        <div class="col-12">
                            <label for="modal_page_link" class="form-label fw-semibold text-slate-800">
                                Page Link
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted"><i class="bi bi-link-45deg"></i></span>
                                <input type="text" name="page_link" id="modal_page_link" class="form-control" placeholder="e.g. /projects/view?id=1 or https://crm.marsolutions.com/orders">
                            </div>
                            <small class="text-muted">Target interface page URL, PR link, or endpoint tested.</small>
                        </div>

                        <!-- Tables Used -->
                        <div class="col-md-6">
                            <label for="modal_tables_used" class="form-label fw-semibold text-slate-800">
                                Tables Used
                            </label>
                            <input type="text" name="tables_used" id="modal_tables_used" class="form-control font-monospace small" placeholder="e.g. users, tasks, projects">
                            <small class="text-muted">Database tables queried or altered during work.</small>
                        </div>

                        <!-- New Table / Fields if any -->
                        <div class="col-md-6">
                            <label for="modal_new_tables_fields" class="form-label fw-semibold text-slate-800">
                                New Table / Fields if any <span class="badge bg-secondary-subtle text-secondary fw-normal">Optional</span>
                            </label>
                            <input type="text" name="new_tables_fields" id="modal_new_tables_fields" class="form-control font-monospace small" placeholder="e.g. Added page_link to daily_work_reports">
                            <small class="text-muted">Schema additions, migrations, or newly introduced columns.</small>
                        </div>

                        <!-- Time (Hrs) -->
                        <div class="col-md-6">
                            <label for="modal_hours_spent" class="form-label fw-semibold text-slate-800">
                                Time (Hrs) <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <input type="number" step="0.25" min="0.25" max="24" name="hours_spent" id="modal_hours_spent" class="form-control" placeholder="e.g. 4.0" required>
                                <span class="input-group-text bg-light text-muted">hours</span>
                            </div>
                        </div>

                        <!-- Status -->
                        <div class="col-md-6">
                            <label for="modal_status" class="form-label fw-semibold text-slate-800">
                                Status <span class="text-danger">*</span>
                            </label>
                            <select name="status" id="modal_status" class="form-select" required>
                                <option value="IN_PROGRESS" selected>In Progress</option>
                                <option value="COMPLETED">Completed</option>
                                <option value="BLOCKED">Blocked</option>
                                <option value="PLANNED">Planned</option>
                            </select>
                        </div>

                        <!-- Description -->
                        <div class="col-12">
                            <label for="modal_work_description" class="form-label fw-semibold text-slate-800">
                                Description <span class="text-danger">*</span>
                            </label>
                            <textarea name="work_description" id="modal_work_description" rows="3" class="form-control" placeholder="Specific deliverables, features implemented, or bugs resolved..." required></textarea>
                        </div>

                        <!-- Remarks -->
                        <div class="col-12">
                            <label for="modal_remarks" class="form-label fw-semibold text-slate-800">
                                Remarks <span class="badge bg-secondary-subtle text-secondary fw-normal">Optional</span>
                            </label>
                            <textarea name="remarks" id="modal_remarks" rows="2" class="form-control" placeholder="Any impediments, technical dependencies, or notes for review..."></textarea>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-top py-3 px-4">
                    <button type="button" class="btn btn-light border px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4 d-inline-flex align-items-center gap-2">
                        <i class="bi bi-plus-circle"></i>
                        <span>Append Row</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
/* Google Sheets Aesthetic Styling */
.sheet-tab-bar {
    gap: 2px;
}
.sheet-tab-link {
    color: var(--slate-600);
    border: 1px solid transparent !important;
    border-bottom: none !important;
    border-top-left-radius: 8px !important;
    border-top-right-radius: 8px !important;
    padding: 8px 16px !important;
    font-size: 0.85rem;
    transition: all 0.15s ease-in-out;
    background-color: transparent;
}
.sheet-tab-link:hover {
    background-color: rgba(255, 255, 255, 0.7);
    color: var(--slate-900);
}
.sheet-tab-link.active {
    background-color: #ffffff !important;
    color: #107c41 !important; /* Authentic Excel / Google Sheets green accent */
    border-color: #cbd5e1 #cbd5e1 #ffffff !important;
    border-top: 3px solid #107c41 !important;
    box-shadow: 0 -2px 5px rgba(0,0,0,0.03);
}

.sheet-grid-table {
    font-size: 0.85rem;
    border-collapse: separate;
    border-spacing: 0;
}
.sheet-table-head th {
    background-color: #f8fafc;
    color: #475569;
    font-size: 0.73rem;
    letter-spacing: 0.04em;
    font-weight: 700;
    padding: 10px 12px;
    border-top: none;
    border-bottom: 2px solid #cbd5e1 !important;
    white-space: nowrap;
}
.sheet-cell {
    padding: 8px 12px;
    vertical-align: middle;
    background-color: #ffffff;
    border-color: #e2e8f0;
}
.sheet-cell-index {
    background-color: #f8fafc;
    border-color: #e2e8f0;
}
.sheet-data-row:hover .sheet-cell {
    background-color: #f1f5f9;
}
.sheet-data-row:hover .sheet-cell-index {
    background-color: #e2e8f0;
}

.sheet-code-pill {
    background-color: #f1f5f9;
    color: #334155;
    padding: 2px 6px;
    border-radius: 4px;
    border: 1px solid #e2e8f0;
    font-size: 0.78rem;
}
.sheet-code-pill-new {
    background-color: #eff6ff;
    color: #1d4ed8;
    padding: 2px 6px;
    border-radius: 4px;
    border: 1px solid #bfdbfe;
    font-size: 0.78rem;
}
.sheet-desc-text {
    max-width: 320px;
    white-space: normal;
    word-break: break-word;
}
.sheet-page-link {
    color: #2563eb;
    font-weight: 500;
}
.sheet-page-link:hover {
    text-decoration: underline !important;
}

@media print {
    @page {
        size: landscape;
        margin: 10mm;
    }
    .d-print-none, .sidebar, .top-navbar, .footer {
        display: none !important;
    }
    .worksheet-card {
        border: none !important;
        box-shadow: none !important;
        background: transparent !important;
    }
    .table-responsive, .sheet-table-container {
        overflow: visible !important;
        overflow-x: visible !important;
        display: block !important;
        width: 100% !important;
    }
    .sheet-grid-table {
        width: 100% !important;
        max-width: 100% !important;
        font-size: 0.75rem !important;
        table-layout: auto !important;
    }
    .sheet-th, .sheet-cell {
        width: auto !important;
        min-width: 0 !important;
        white-space: normal !important;
        padding: 4px 6px !important;
    }
    .sheet-desc-text, .sheet-code-pill, .sheet-code-pill-new, .sheet-page-link .text-truncate {
        max-width: none !important;
    }
    body {
        background: #fff !important;
    }
}
</style>

<script>
// Live Filter rows inside spreadsheet
function filterSheetRows() {
    const input = document.getElementById('sheetFilterInput');
    const filter = input.value.toLowerCase().trim();
    const rows = document.querySelectorAll('.sheet-data-row');
    let visibleCount = 0;

    rows.forEach(row => {
        const text = row.getAttribute('data-search') || '';
        if (text.includes(filter)) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });

    const countElem = document.getElementById('sheetVisibleRowCount');
    if (countElem) {
        countElem.textContent = visibleCount;
    }
}

// Client-side CSV export
function exportSheetToCsv() {
    const table = document.getElementById('worksheetDataTable');
    if (!table) return;

    let csv = [];
    const rows = table.querySelectorAll('tr');

    rows.forEach(row => {
        if (row.classList.contains('empty-sheet-row') || row.style.display === 'none') {
            return;
        }

        let rowData = [];
        const cols = row.querySelectorAll('th, td');
        
        // Skip action column (last column)
        const maxCols = cols.length - 1;
        for (let i = 0; i < maxCols; i++) {
            let text = cols[i].innerText.replace(/(\r\n|\n|\r)/gm, ' ').trim();
            // Escape double quotes
            text = text.replace(/"/g, '""');
            rowData.push('"' + text + '"');
        }

        if (rowData.length > 0) {
            csv.push(rowData.join(','));
        }
    });

    const csvContent = 'data:text/csv;charset=utf-8,' + encodeURIComponent(csv.join('\n'));
    const link = document.createElement('a');
    link.setAttribute('href', csvContent);
    const activeTabName = "<?= $activeTab === 'all' ? 'All_Members' : preg_replace('/[^a-zA-Z0-9_-]/', '_', $activeMember['name'] ?? 'Member') ?>";
    const dateStr = "<?= date('Y-m-d') ?>";
    link.setAttribute('download', `Daily_Work_Sheet_${activeTabName}_${dateStr}.csv`);
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}
</script>
