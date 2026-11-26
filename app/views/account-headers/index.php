<?php
$error = Session::flash('error');
$success = Session::flash('success');
?>
<div class="container-fluid py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h1 class="h4 fw-bold text-dark mb-1">
                <i class="bi bi-tags-fill text-primary me-2"></i>Account Headers Management
            </h1>
            <p class="text-muted small mb-0">Define Income and Expense categories (e.g. Project Cost, Accessories, Salary) for the Accounting ledger.</p>
        </div>
        <a href="<?= url('/accounting') ?>" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-cash-stack me-1"></i> Go to Accounting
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

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3">Add New Account Header</h6>
                    <form method="POST" action="<?= url('/account-headers/store') ?>">
                        <div class="mb-3">
                            <label for="name" class="form-label small fw-semibold">Header Label <span class="text-danger">*</span></label>
                            <input type="text" id="name" name="name" class="form-control" placeholder="e.g. Accessories, Salary, Project Cost" required>
                        </div>
                        <div class="mb-3">
                            <label for="type" class="form-label small fw-semibold">Type <span class="text-danger">*</span></label>
                            <select id="type" name="type" class="form-select" required>
                                <option value="INCOME">Income</option>
                                <option value="EXPENSE">Expense</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label small fw-semibold">Description</label>
                            <textarea id="description" name="description" class="form-control" rows="2" placeholder="Optional notes..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-plus-circle me-1"></i> Add Header
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Header Label</th>
                                    <th>Type</th>
                                    <th>Description</th>
                                    <th>Entries</th>
                                    <th class="text-end pe-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($headers)): ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-5 text-muted">No account headers configured yet.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($headers as $h): ?>
                                        <tr>
                                            <td class="ps-4 fw-semibold"><?= htmlspecialchars($h['name']) ?></td>
                                            <td>
                                                <?php if ($h['type'] === 'INCOME'): ?>
                                                    <span class="badge bg-success-subtle text-success">INCOME</span>
                                                <?php else: ?>
                                                    <span class="badge bg-danger-subtle text-danger">EXPENSE</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="small text-muted"><?= htmlspecialchars($h['description'] ?? '-') ?></td>
                                            <td><span class="badge bg-light text-dark border"><?= (int) $h['transaction_count'] ?></span></td>
                                            <td class="text-end pe-4">
                                                <button
                                                    type="button"
                                                    class="btn btn-sm btn-outline-secondary edit-header-btn"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#editHeaderModal"
                                                    data-id="<?= (int) $h['id'] ?>"
                                                    data-name="<?= htmlspecialchars($h['name']) ?>"
                                                    data-type="<?= htmlspecialchars($h['type']) ?>"
                                                    data-description="<?= htmlspecialchars($h['description'] ?? '') ?>"
                                                >
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                                <form method="POST" action="<?= url('/account-headers/delete') ?>" class="d-inline" onsubmit="return confirm('Delete this account header?');">
                                                    <input type="hidden" name="id" value="<?= (int) $h['id'] ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" <?= ((int) $h['transaction_count'] > 0) ? 'disabled title="In use by transactions"' : '' ?>>
                                                        <i class="bi bi-trash"></i>
                                                    </button>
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

<!-- Edit Header Modal -->
<div class="modal fade" id="editHeaderModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="<?= url('/account-headers/update') ?>" class="modal-content border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Edit Account Header</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" id="editHeaderId">
                <div class="mb-3">
                    <label for="editHeaderName" class="form-label small fw-semibold">Header Label <span class="text-danger">*</span></label>
                    <input type="text" id="editHeaderName" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="editHeaderType" class="form-label small fw-semibold">Type <span class="text-danger">*</span></label>
                    <select id="editHeaderType" name="type" class="form-select" required>
                        <option value="INCOME">Income</option>
                        <option value="EXPENSE">Expense</option>
                    </select>
                </div>
                <div class="mb-0">
                    <label for="editHeaderDesc" class="form-label small fw-semibold">Description</label>
                    <textarea id="editHeaderDesc" name="description" class="form-control" rows="2"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.edit-header-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('editHeaderId').value = this.dataset.id;
            document.getElementById('editHeaderName').value = this.dataset.name;
            document.getElementById('editHeaderType').value = this.dataset.type;
            document.getElementById('editHeaderDesc').value = this.dataset.description || '';
        });
    });
});
</script>
