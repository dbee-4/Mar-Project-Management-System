<?php
/**
 * MAR Solutions - Create Client View
 */
$pageTitle = 'Add New Client';
$flashError = Session::flash('error');
$old = $_SESSION['old'] ?? [];
unset($_SESSION['old']);
?>

<div class="page-header d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="h2 fw-bold text-dark mb-1">
            <i class="bi bi-building-add text-primary me-2"></i>Add Corporate Client
        </h1>
        <p class="text-muted small mb-0">Register a new client company or organization.</p>
    </div>
    <div>
        <a href="<?= url('/clients') ?>" class="btn btn-outline-secondary btn-sm shadow-sm">
            <i class="bi bi-arrow-left me-1"></i> Back to Clients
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
        <h2 class="h6 fw-bold mb-0 text-dark">Client Organization Information</h2>
    </div>
    <div class="card-body p-4">
        <form method="POST" action="<?= url('/clients/store') ?>" class="needs-validation">
            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <label for="client_name" class="form-label fw-semibold text-secondary small">
                        Client Company / Name <span class="text-danger">*</span>
                    </label>
                    <input
                        type="text"
                        class="form-control"
                        id="client_name"
                        name="client_name"
                        placeholder="e.g. Acme Corporation"
                        value="<?= htmlspecialchars($old['client_name'] ?? '') ?>"
                        required
                    >
                </div>

                <div class="col-12 col-md-6">
                    <label for="contact_person" class="form-label fw-semibold text-secondary small">
                        Primary Contact Person
                    </label>
                    <input
                        type="text"
                        class="form-control"
                        id="contact_person"
                        name="contact_person"
                        placeholder="e.g. John Doe, VP Technology"
                        value="<?= htmlspecialchars($old['contact_person'] ?? '') ?>"
                    >
                </div>

                <div class="col-12 col-md-6">
                    <label for="phone" class="form-label fw-semibold text-secondary small">
                        Phone Number
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted"><i class="bi bi-telephone"></i></span>
                        <input
                            type="text"
                            class="form-control"
                            id="phone"
                            name="phone"
                            placeholder="+1 (555) 000-0000"
                            value="<?= htmlspecialchars($old['phone'] ?? '') ?>"
                        >
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <label for="email" class="form-label fw-semibold text-secondary small">
                        Email Address
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted"><i class="bi bi-envelope"></i></span>
                        <input
                            type="email"
                            class="form-control"
                            id="email"
                            name="email"
                            placeholder="contact@client.com"
                            value="<?= htmlspecialchars($old['email'] ?? '') ?>"
                        >
                    </div>
                </div>

                <div class="col-12">
                    <label for="address" class="form-label fw-semibold text-secondary small">
                        Office / Headquarters Address
                    </label>
                    <textarea
                        class="form-control"
                        id="address"
                        name="address"
                        rows="3"
                        placeholder="Street, City, State, Country, Postal Code"
                    ><?= htmlspecialchars($old['address'] ?? '') ?></textarea>
                </div>
            </div>

            <div class="d-flex align-items-center justify-content-end gap-2 mt-4 pt-3 border-top">
                <a href="<?= url('/clients') ?>" class="btn btn-secondary">
                    Cancel
                </a>
                <button type="submit" class="btn btn-primary shadow-sm">
                    <i class="bi bi-check-lg me-1"></i> Save Client Record
                </button>
            </div>
        </form>
    </div>
</div>