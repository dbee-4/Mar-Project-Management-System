<?php
$error = Session::flash('error');
$success = Session::flash('success');
$totalIncome = (float) ($summary['total_income'] ?? 0);
$totalExpense = (float) ($summary['total_expense'] ?? 0);
$netBalance = (float) ($summary['net_balance'] ?? 0);
?>
<div class="container-fluid py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h1 class="h4 fw-bold text-dark mb-1">
                <i class="bi bi-cash-stack text-primary me-2"></i>Accounting (Income &amp; Expense)
            </h1>
            <p class="text-muted small mb-0">Track company-wide income and expenses across configured account headers.</p>
        </div>
        <a href="<?= url('/account-headers') ?>" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-tags me-1"></i> Manage Account Headers
        </a>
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

    <!-- Summary Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <div class="text-muted small fw-semibold text-uppercase">Total Income</div>
                    <div class="h4 fw-bold text-success mt-1 mb-0">₹<?= number_format($totalIncome, 2) ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <div class="text-muted small fw-semibold text-uppercase">Total Expense</div>
                    <div class="h4 fw-bold text-danger mt-1 mb-0">₹<?= number_format($totalExpense, 2) ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <div class="text-muted small fw-semibold text-uppercase">Net Balance</div>
                    <div class="h4 fw-bold <?= ($netBalance >= 0) ? 'text-primary' : 'text-danger' ?> mt-1 mb-0">
                        ₹<?= number_format($netBalance, 2) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Add Transaction Form -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3">Record Entry</h6>
                    <form method="POST" action="<?= url('/accounting/store') ?>">
                        <div class="mb-3">
                            <label for="header_id" class="form-label small fw-semibold">Account Header <span class="text-danger">*</span></label>
                            <select id="header_id" name="header_id" class="form-select" required>
                                <option value="">Select Header</option>
                                <?php foreach ($headers as $h): ?>
                                    <option value="<?= (int) $h['id'] ?>">
                                        <?= htmlspecialchars($h['name']) ?> (<?= htmlspecialchars($h['type']) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-sm-6">
                                <label for="amount" class="form-label small fw-semibold">Amount (₹) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" min="0.01" id="amount" name="amount" class="form-control" placeholder="0.00" required>
                            </div>
                            <div class="col-sm-6">
                                <label for="transaction_date" class="form-label small fw-semibold">Date <span class="text-danger">*</span></label>
                                <input type="date" id="transaction_date" name="transaction_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="project_id" class="form-label small fw-semibold">Related Project (Optional)</label>
                            <select id="project_id" name="project_id" class="form-select">
                                <option value="">-- None --</option>
                                <?php foreach ($projects as $p): ?>
                                    <option value="<?= (int) $p['id'] ?>">
                                        <?= htmlspecialchars($p['project_code'] . ' - ' . $p['project_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="reference_no" class="form-label small fw-semibold">Reference / Bill No.</label>
                            <input type="text" id="reference_no" name="reference_no" class="form-control" placeholder="e.g. INV-1024">
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label small fw-semibold">Description / Notes</label>
                            <textarea id="description" name="description" class="form-control" rows="2" placeholder="Optional details..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-plus-circle me-1"></i> Save Entry
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Ledger Table & Filters -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-bottom py-3">
                    <form method="GET" action="<?= url('/accounting') ?>" class="row g-2 align-items-end">
                        <div class="col-sm-3">
                            <label class="form-label small text-muted mb-1">Type</label>
                            <select name="type" class="form-select form-select-sm">
                                <option value="">All</option>
                                <option value="INCOME" <?= (($filters['type'] ?? '') === 'INCOME') ? 'selected' : '' ?>>Income</option>
                                <option value="EXPENSE" <?= (($filters['type'] ?? '') === 'EXPENSE') ? 'selected' : '' ?>>Expense</option>
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <label class="form-label small text-muted mb-1">Header</label>
                            <select name="header_id" class="form-select form-select-sm">
                                <option value="">All Headers</option>
                                <?php foreach ($headers as $h): ?>
                                    <option value="<?= (int) $h['id'] ?>" <?= ((string) ($filters['header_id'] ?? '') === (string) $h['id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($h['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-sm-2">
                            <label class="form-label small text-muted mb-1">From</label>
                            <input type="date" name="from_date" class="form-control form-control-sm" value="<?= htmlspecialchars($filters['from_date'] ?? '') ?>">
                        </div>
                        <div class="col-sm-2">
                            <label class="form-label small text-muted mb-1">To</label>
                            <input type="date" name="to_date" class="form-control form-control-sm" value="<?= htmlspecialchars($filters['to_date'] ?? '') ?>">
                        </div>
                        <div class="col-sm-2 d-flex gap-1">
                            <button type="submit" class="btn btn-sm btn-primary w-100">Filter</button>
                            <a href="<?= url('/accounting') ?>" class="btn btn-sm btn-outline-secondary">Reset</a>
                        </div>
                    </form>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Date</th>
                                    <th>Header</th>
                                    <th>Type</th>
                                    <th>Project / Ref</th>
                                    <th class="text-end">Amount</th>
                                    <th class="text-end pe-4">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($transactions)): ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-5 text-muted">No accounting entries found.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($transactions as $tx): ?>
                                        <tr>
                                            <td class="ps-4 small fw-semibold"><?= htmlspecialchars($tx['transaction_date']) ?></td>
                                            <td>
                                                <div class="fw-semibold text-dark"><?= htmlspecialchars($tx['header_name']) ?></div>
                                                <?php if (!empty($tx['description'])): ?>
                                                    <div class="text-muted small"><?= htmlspecialchars($tx['description']) ?></div>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($tx['type'] === 'INCOME'): ?>
                                                    <span class="badge bg-success-subtle text-success">INCOME</span>
                                                <?php else: ?>
                                                    <span class="badge bg-danger-subtle text-danger">EXPENSE</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="small text-muted">
                                                <?= htmlspecialchars($tx['project_name'] ?? '-') ?>
                                                <?php if (!empty($tx['reference_no'])): ?>
                                                    <div>Ref: <?= htmlspecialchars($tx['reference_no']) ?></div>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-end fw-bold <?= ($tx['type'] === 'INCOME') ? 'text-success' : 'text-danger' ?>">
                                                <?= ($tx['type'] === 'INCOME' ? '+' : '-') ?>₹<?= number_format((float) $tx['amount'], 2) ?>
                                            </td>
                                            <td class="text-end pe-4">
                                                <form method="POST" action="<?= url('/accounting/delete') ?>" class="d-inline" onsubmit="return confirm('Delete this entry?');">
                                                    <input type="hidden" name="id" value="<?= (int) $tx['id'] ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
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
    </div>
</div>
