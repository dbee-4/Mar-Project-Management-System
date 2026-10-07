<?php
/**
 * MAR Solutions - Registration View
 */
$error = $_SESSION['_flash']['error'] ?? $_SESSION['flash']['error'] ?? null;
$success = $_SESSION['_flash']['success'] ?? $_SESSION['flash']['success'] ?? null;
$old = $_SESSION['old'] ?? [];
unset($_SESSION['_flash']['error'], $_SESSION['flash']['error']);
unset($_SESSION['_flash']['success'], $_SESSION['flash']['success']);
unset($_SESSION['old']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create an Account - <?= htmlspecialchars(APP_NAME) ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/forms.css') ?>">
</head>
<body class="bg-light">

<main class="auth-page py-4">
    <div class="auth-container" style="max-width: 500px;">
        <div class="auth-card">
            <div class="auth-header">
                <div class="brand-icon-box mx-auto mb-3" style="width: 52px; height: 52px; font-size: 1.6rem; border-radius: 14px;">
                    <i class="bi bi-person-plus-fill"></i>
                </div>
                <h1 class="h3 fw-bold text-dark">Get Started</h1>
                <p class="text-muted small">Create your <?= htmlspecialchars(APP_NAME) ?> account</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger py-2 px-3 small d-flex align-items-center mb-3">
                    <i class="bi bi-exclamation-triangle-fill me-2 fs-6"></i>
                    <div><?= htmlspecialchars($error) ?></div>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success py-2 px-3 small d-flex align-items-center mb-3">
                    <i class="bi bi-check-circle-fill me-2 fs-6"></i>
                    <div><?= htmlspecialchars($success) ?></div>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?= url('/register') ?>" class="auth-form">
                <div class="form-group mb-3">
                    <label for="name" class="form-label fw-semibold text-secondary small">
                        Full Name <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-person"></i></span>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            class="form-control border-start-0 ps-0"
                            placeholder="e.g. Alex Morgan"
                            value="<?= htmlspecialchars($old['name'] ?? '') ?>"
                            required
                            autocomplete="name"
                            autofocus
                        >
                    </div>
                </div>

                <div class="form-group mb-3">
                    <label for="email" class="form-label fw-semibold text-secondary small">
                        Work Email Address <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-envelope"></i></span>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-control border-start-0 ps-0"
                            placeholder="alex@company.com"
                            value="<?= htmlspecialchars($old['email'] ?? '') ?>"
                            required
                            autocomplete="email"
                        >
                    </div>
                </div>

                <div class="form-group mb-3">
                    <label for="role" class="form-label fw-semibold text-secondary small">
                        Assigned Role <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-shield-lock"></i></span>
                        <select id="role" name="role" class="form-select border-start-0 ps-0" required>
                            <option value="TEAM_MEMBER" <?= (($old['role'] ?? '') === 'TEAM_MEMBER' || empty($old['role'])) ? 'selected' : '' ?>>
                                Team Member (Developer / Contributor)
                            </option>
                            <option value="PROJECT_MANAGER" <?= (($old['role'] ?? '') === 'PROJECT_MANAGER') ? 'selected' : '' ?>>
                                Project Manager (Team Lead / Coordinator)
                            </option>
                            <option value="ADMIN" <?= (($old['role'] ?? '') === 'ADMIN') ? 'selected' : '' ?>>
                                Administrator (Executive / Director)
                            </option>
                        </select>
                    </div>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-sm-6">
                        <label for="password" class="form-label fw-semibold text-secondary small">
                            Password <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-lock"></i></span>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control border-start-0 ps-0"
                                placeholder="Min 6 chars"
                                required
                                autocomplete="new-password"
                            >
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <label for="password_confirmation" class="form-label fw-semibold text-secondary small">
                            Confirm Password <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-shield-check"></i></span>
                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                class="form-control border-start-0 ps-0"
                                placeholder="Re-type password"
                                required
                                autocomplete="new-password"
                            >
                        </div>
                    </div>
                </div>

                <div class="form-actions mt-4">
                    <button type="submit" class="btn btn-primary w-100 py-2 shadow-sm d-flex align-items-center justify-content-center gap-2">
                        <i class="bi bi-person-check-fill"></i>
                        <span>Complete Registration</span>
                    </button>
                </div>
            </form>

            <div class="text-center mt-3 small text-muted">
                Already have an account? <a href="<?= url('/login') ?>" class="text-primary fw-semibold text-decoration-none">Sign in</a>
            </div>
        </div>

        <div class="text-center mt-3 text-muted small">
            &copy; <?= date('Y') ?> <?= htmlspecialchars(APP_NAME) ?>. All rights reserved.
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
