<?php
/**
 * MAR Solutions - View Client View
 */
$pageTitle = 'Client: ' . ($client['client_name'] ?? '');
?>

<div class="page-header d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="h2 fw-bold text-dark mb-1">
            <i class="bi bi-building text-primary me-2"></i><?= htmlspecialchars($client['client_name'] ?? 'Client') ?>
        </h1>
        <p class="text-muted small mb-0">Client profile, registered contact information, and associated project contracts.</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="<?= url('/clients/edit?id=' . (int) $client['id']) ?>" class="btn btn-outline-primary btn-sm shadow-sm">
            <i class="bi bi-pencil me-1"></i> Edit Profile
        </a>
        <a href="<?= url('/clients') ?>" class="btn btn-outline-secondary btn-sm shadow-sm">
            <i class="bi bi-arrow-left me-1"></i> Back to Clients
        </a>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Client Info Card -->
    <div class="col-12 col-lg-4">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white py-3">
                <h2 class="h6 fw-bold mb-0 text-dark">
                    <i class="bi bi-info-circle me-1 text-primary"></i> Company Overview
                </h2>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <div class="text-muted small text-uppercase fw-bold">Organization Name</div>
                    <div class="fw-bold fs-5 text-dark"><?= htmlspecialchars($client['client_name'] ?? '—') ?></div>
                </div>

                <div class="mb-3">
                    <div class="text-muted small text-uppercase fw-bold">Primary Contact</div>
                    <div class="fw-semibold text-secondary">
                        <i class="bi bi-person me-1"></i> <?= htmlspecialchars($client['contact_person'] ?? '—') ?>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="text-muted small text-uppercase fw-bold">Phone Number</div>
                    <div>
                        <?php if (!empty($client['phone'])): ?>
                            <a href="tel:<?= htmlspecialchars($client['phone']) ?>" class="text-decoration-none text-dark">
                                <i class="bi bi-telephone text-primary me-1"></i> <?= htmlspecialchars($client['phone']) ?>
                            </a>
                        <?php else: ?>
                            <span class="text-muted">Not specified</span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="text-muted small text-uppercase fw-bold">Email Address</div>
                    <div>
                        <?php if (!empty($client['email'])): ?>
                            <a href="mailto:<?= htmlspecialchars($client['email']) ?>" class="text-decoration-none text-primary">
                                <i class="bi bi-envelope text-primary me-1"></i> <?= htmlspecialchars($client['email']) ?>
                            </a>
                        <?php else: ?>
                            <span class="text-muted">Not specified</span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="mb-0">
                    <div class="text-muted small text-uppercase fw-bold">Headquarters Address</div>
                    <div class="text-secondary small mt-1">
                        <i class="bi bi-geo-alt text-danger me-1"></i>
                        <?= nl2br(htmlspecialchars($client['address'] ?? 'No address provided.')) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Associated Projects Table -->
    <div class="col-12 col-lg-8">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
                <h2 class="h6 fw-bold mb-0 text-dark">
                    <i class="bi bi-kanban me-1 text-primary"></i> Contracted Projects (<?= count($projects ?? []) ?>)
                </h2>
                <a href="<?= url('/projects/create') ?>" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus me-1"></i> Add Project
                </a>
            </div>

            <?php if (empty($projects)): ?>
                <div class="empty-state py-5">
                    <div class="empty-state-icon"><i class="bi bi-kanban"></i></div>
                    <h5>No projects assigned</h5>
                    <p>There are no active or historical projects linked with this client yet.</p>
                    <a href="<?= url('/projects/create') ?>" class="btn btn-primary btn-sm">Create Project for Client</a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Project Title</th>
                                <th>Code</th>
                                <th>Status</th>
                                <th style="width: 140px;">Progress</th>
                                <th class="text-end pe-3">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($projects as $prj): ?>
                                <tr>
                                    <td class="ps-3 fw-bold text-dark">
                                        <a href="<?= url('/projects/view?id=' . (int) $prj['id']) ?>" class="text-dark text-decoration-none">
                                            <?= htmlspecialchars($prj['project_name']) ?>
                                        </a>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border font-monospace">
                                            <?= htmlspecialchars($prj['project_code'] ?? 'PRJ-' . $prj['id']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php $st = strtoupper($prj['status'] ?? 'PLANNED'); ?>
                                        <span class="badge-status status-<?= $st ?>">
                                            <?= htmlspecialchars($prj['status'] ?? 'PLANNED') ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php $pct = (float) ($prj['progress_percentage'] ?? 0); ?>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="progress flex-grow-1" style="height: 6px;">
                                                <div class="progress-bar <?= $pct >= 100 ? 'bg-success' : ($pct >= 50 ? 'bg-primary' : 'bg-warning') ?>"
                                                     role="progressbar" style="width: <?= $pct ?>%" aria-valuenow="<?= $pct ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                            <span class="small fw-semibold text-muted" style="min-width: 32px;"><?= (int) $pct ?>%</span>
                                        </div>
                                    </td>
                                    <td class="text-end pe-3">
                                        <a href="<?= url('/projects/view?id=' . (int) $prj['id']) ?>" class="btn btn-outline-primary btn-sm">
                                            View
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>