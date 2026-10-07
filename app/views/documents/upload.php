<?php
$pageTitle = 'Upload Document';
?>

<div class="mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-1">
            <li class="breadcrumb-item"><a href="<?= url('/dashboard') ?>" class="text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="<?= url('/documents') ?>" class="text-decoration-none">Documents</a></li>
            <li class="breadcrumb-item active" aria-current="page">Upload</li>
        </ol>
    </nav>
    <h2 class="fw-bold mb-0 text-slate-800">Upload Project Document</h2>
    <p class="text-muted small mb-0">Attach architectural diagrams, requirement specs, contracts, or reference files.</p>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-white border-0 py-3 px-4 d-flex align-items-center gap-2">
                <div class="rounded-circle bg-primary-subtle text-primary p-2 d-inline-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                    <i class="bi bi-cloud-arrow-up"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-0 text-slate-800">Document Upload</h5>
                    <small class="text-muted">Select target project and upload file</small>
                </div>
            </div>
            
            <div class="card-body p-4">
                <form action="<?= url('/documents/store') ?>" method="POST" enctype="multipart/form-data">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="project_id" class="form-label fw-semibold text-slate-800">
                                Target Project <span class="text-danger">*</span>
                            </label>
                            <select name="project_id" id="project_id" class="form-select" required>
                                <option value="">Select Project</option>
                                <?php foreach ($projects ?? [] as $project): ?>
                                    <option value="<?= (int) $project['id'] ?>" <?= (isset($_GET['project_id']) && (int) $_GET['project_id'] === (int) $project['id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($project['project_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="document_name" class="form-label fw-semibold text-slate-800">
                                Document Title <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="document_name" id="document_name" class="form-control" placeholder="e.g. System Architecture Diagram v1.2" required>
                        </div>

                        <div class="col-12">
                            <label for="document" class="form-label fw-semibold text-slate-800">
                                Choose File <span class="text-danger">*</span>
                            </label>
                            <input type="file" name="document" id="document" class="form-control" required>
                            <div class="form-text small">Accepted formats: PDF, DOCX, XLSX, PNG, JPG, ZIP (Max 10MB)</div>
                        </div>

                        <div class="col-12">
                            <label for="description" class="form-label fw-semibold text-slate-800">Description / File Notes</label>
                            <textarea name="description" id="description" rows="3" class="form-control" placeholder="Brief summary of document content, revisions, or usage instructions..."></textarea>
                        </div>
                    </div>

                    <hr class="my-4 text-muted">

                    <div class="d-flex justify-content-end gap-2">
                        <a href="<?= url('/documents') ?>" class="btn btn-light border px-4">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4 d-inline-flex align-items-center gap-2">
                            <i class="bi bi-cloud-arrow-up"></i>
                            <span>Upload File</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>