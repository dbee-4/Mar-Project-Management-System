<?php
$pageTitle = 'Documents';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="<?= url('/dashboard') ?>" class="text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Documents</li>
            </ol>
        </nav>
        <h2 class="fw-bold mb-0 text-slate-800">Project Documents</h2>
        <p class="text-muted small mb-0">Central repository for project specifications, contracts, architecture diagrams, and files.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= url('/documents/upload') ?>" class="btn btn-primary d-inline-flex align-items-center gap-2 shadow-sm">
            <i class="bi bi-cloud-arrow-up"></i>
            <span>Upload Document</span>
        </a>
    </div>
</div>

<?php 
$flashSuccess = flash('success');
$flashError = flash('error');
?>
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

<?php if (empty($documents)): ?>
    <div class="card border-0 shadow-sm rounded-4 p-5 text-center">
        <div class="py-5">
            <div class="rounded-circle bg-primary-subtle text-primary d-inline-flex align-items-center justify-content-center mb-3" style="width: 72px; height: 72px;">
                <i class="bi bi-file-earmark-arrow-up fs-1"></i>
            </div>
            <h4 class="fw-bold text-slate-800 mb-2">No Documents Uploaded</h4>
            <p class="text-muted mb-4 mx-auto" style="max-width: 420px;">There are no documents uploaded for any projects yet. Upload SRS, wireframes, or agreements to keep files centralized.</p>
            <a href="<?= url('/documents/upload') ?>" class="btn btn-primary px-4 py-2 shadow-sm">
                <i class="bi bi-cloud-arrow-up me-1"></i> Upload First Document
            </a>
        </div>
    </div>
<?php else: ?>
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
        <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0 text-slate-800">All Project Documents (<?= count($documents) ?>)</h5>
            <div class="text-muted small">Secure storage</div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light text-uppercase text-muted small">
                    <tr>
                        <th class="ps-4" style="width: 50px;">#</th>
                        <th>Document</th>
                        <th>Associated Project</th>
                        <th>File Details</th>
                        <th>Uploaded By</th>
                        <th>Uploaded At</th>
                        <th class="text-end pe-4" style="width: 140px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($documents as $index => $doc): ?>
                        <?php
                            $ext = strtolower(pathinfo($doc['document_name'] ?? ($doc['original_name'] ?? ''), PATHINFO_EXTENSION));
                            $iconClass = match($ext) {
                                'pdf' => 'bi-file-earmark-pdf text-danger',
                                'doc', 'docx' => 'bi-file-earmark-word text-primary',
                                'xls', 'xlsx' => 'bi-file-earmark-excel text-success',
                                'png', 'jpg', 'jpeg', 'gif' => 'bi-file-earmark-image text-info',
                                'zip', 'rar' => 'bi-file-earmark-zip text-warning',
                                default => 'bi-file-earmark text-secondary'
                            };
                        ?>
                        <tr>
                            <td class="ps-4 text-muted fw-semibold"><?= $index + 1 ?></td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <i class="bi <?= $iconClass ?> fs-3"></i>
                                    <div>
                                        <div class="fw-bold text-slate-800">
                                            <?= htmlspecialchars($doc['document_name'] ?? ($doc['original_name'] ?? 'Document')) ?>
                                        </div>
                                        <?php if (!empty($doc['description'])): ?>
                                            <div class="text-muted small text-truncate" style="max-width: 250px;">
                                                <?= htmlspecialchars($doc['description']) ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-slate-100 text-dark border">
                                    <i class="bi bi-folder me-1 text-primary"></i>
                                    <?= htmlspecialchars($doc['project_name'] ?? 'Project') ?>
                                </span>
                            </td>
                            <td>
                                <div class="small fw-semibold text-slate-800">
                                    <?= strtoupper($doc['file_type'] ?? ($ext ?: 'FILE')) ?>
                                </div>
                                <small class="text-muted">
                                    <?= htmlspecialchars($doc['file_size_formatted'] ?? ($doc['file_size'] ?? '-')) ?>
                                </small>
                            </td>
                            <td>
                                <small class="text-slate-800 fw-medium">
                                    <?= htmlspecialchars($doc['uploaded_by_name'] ?? '-') ?>
                                </small>
                            </td>
                            <td>
                                <small class="text-muted">
                                    <i class="bi bi-clock me-1"></i>
                                    <?= !empty($doc['created_at']) ? date('M d, Y', strtotime($doc['created_at'])) : '-' ?>
                                </small>
                            </td>
                            <td class="text-end pe-4">
                                <div class="btn-group btn-group-sm">
                                    <?php if (!empty($doc['file_path'])): ?>
                                        <a href="<?= asset($doc['file_path']) ?>" target="_blank" class="btn btn-light border text-primary" title="Download / Open">
                                            <i class="bi bi-box-arrow-up-right"></i>
                                        </a>
                                    <?php endif; ?>
                                    <?php if (isManager() || (int)($doc['uploaded_by'] ?? 0) === Auth::id()): ?>
                                        <form action="<?= url('/documents/delete') ?>" method="POST" class="d-inline" onsubmit="return confirm('Delete this document?');">
                                            <input type="hidden" name="id" value="<?= (int) $doc['id'] ?>">
                                            <button type="submit" class="btn btn-light border text-danger" title="Delete">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>