<?php
/**
 * MAR Solutions - Clients List View
 */
$pageTitle = 'Clients Management';
$flashSuccess = Session::flash('success');
$flashError = Session::flash('error');
?>

<div class="page-header d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="h2 fw-bold text-dark mb-1">
            <i class="bi bi-buildings-fill text-primary me-2"></i>Corporate Clients
        </h1>
        <p class="text-muted small mb-0">Manage customer accounts, contact details, and affiliated projects.</p>
    </div>
    <?php if (isAdmin()): ?>
        <div>
            <a href="<?= url('/clients/create') ?>" class="btn btn-primary btn-sm shadow-sm">
                <i class="bi bi-plus-circle me-1"></i> Add New Client
            </a>
        </div>
    <?php endif; ?>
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

<div class="card shadow-sm">
    <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
        <h2 class="h6 fw-bold mb-0 text-dark">
            All Registered Clients (<?= count($clients ?? []) ?>)
        </h2>
    </div>

    <?php if (empty($clients)): ?>
        <div class="empty-state py-5">
            <div class="empty-state-icon"><i class="bi bi-buildings"></i></div>
            <h4>No clients registered yet</h4>
            <p>Add your first client to start assigning projects and tasks.</p>
            <a href="<?= url('/clients/create') ?>" class="btn btn-primary btn-sm">Add First Client</a>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3" style="width: 60px;">ID</th>
                        <th>Client Organization</th>
                        <th>Primary Contact</th>
                        <th>Contact Phone</th>
                        <th>Email Address</th>
                        <th class="text-center">Projects</th>
                        <th class="text-end pe-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($clients as $client): ?>
                        <tr>
                            <td class="ps-3 font-monospace text-muted small">
                                #<?= (int) $client['id'] ?>
                            </td>
                            <td>
                                <div class="fw-bold text-dark">
                                    <a href="<?= url('/clients/view?id=' . (int) $client['id']) ?>" class="text-dark text-decoration-none">
                                        <?= htmlspecialchars($client['client_name']) ?>
                                    </a>
                                </div>
                                <?php if (!empty($client['address'])): ?>
                                    <div class="text-muted small text-truncate" style="max-width: 250px;" title="<?= htmlspecialchars($client['address']) ?>">
                                        <i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($client['address']) ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="fw-semibold text-secondary">
                                    <?= htmlspecialchars($client['contact_person'] ?? '—') ?>
                                </span>
                            </td>
                            <td>
                                <?php if (!empty($client['phone'])): ?>
                                    <a href="tel:<?= htmlspecialchars($client['phone']) ?>" class="text-decoration-none text-dark small">
                                        <i class="bi bi-telephone me-1 text-muted"></i><?= htmlspecialchars($client['phone']) ?>
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted small">—</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (!empty($client['email'])): ?>
                                    <a href="mailto:<?= htmlspecialchars($client['email']) ?>" class="text-decoration-none text-primary small">
                                        <i class="bi bi-envelope me-1"></i><?= htmlspecialchars($client['email']) ?>
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted small">—</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1">
                                    <?= (int) ($client['project_count'] ?? 0) ?> Projects
                                </span>
                            </td>
                            <td class="text-end pe-3">
                                <div class="action-buttons">
                                    <a href="<?= url('/clients/view?id=' . (int) $client['id']) ?>" class="btn btn-outline-info btn-sm" title="View details">
                                        <i class="bi bi-eye"></i> <?= !isAdmin() ? 'View' : '' ?>
                                    </a>
                                    <?php if (isAdmin()): ?>
                                        <a href="<?= url('/clients/edit?id=' . (int) $client['id']) ?>" class="btn btn-outline-secondary btn-sm" title="Edit client">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="<?= url('/clients/delete?id=' . (int) $client['id']) ?>" class="btn btn-outline-danger btn-sm"
                                           onclick="return confirm('Are you sure you want to delete client: <?= addslashes(htmlspecialchars($client['client_name'])) ?>?');" title="Delete client">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>