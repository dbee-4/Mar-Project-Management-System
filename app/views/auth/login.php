<?php
/**
 * MAR Solutions - Login View
 */
$error = $_SESSION['_flash']['error'] ?? $_SESSION['flash']['error'] ?? null;
$success = $_SESSION['_flash']['success'] ?? $_SESSION['flash']['success'] ?? null;
unset($_SESSION['_flash']['error'], $_SESSION['flash']['error']);
unset($_SESSION['_flash']['success'], $_SESSION['flash']['success']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - <?= htmlspecialchars(APP_NAME) ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/forms.css') ?>">
</head>
<body class="bg-light">

<main class="auth-page">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <div class="brand-icon-box mx-auto mb-3" style="width: 52px; height: 52px; font-size: 1.6rem; border-radius: 14px;">
                    <i class="bi bi-layers-half"></i>
                </div>
                <h1 class="h3 fw-bold text-dark"><?= htmlspecialchars(APP_NAME) ?></h1>
                <p class="text-muted small">Project Management & Collaboration Suite</p>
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

            <form method="POST" action="<?= url('/login') ?>" class="auth-form">
                <div class="form-group mb-3">
                    <label for="email" class="form-label fw-semibold text-secondary small">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-envelope"></i></span>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-control border-start-0 ps-0"
                            placeholder="name@company.com"
                            value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                            required
                            autocomplete="email"
                        >
                    </div>
                </div>

                <div class="form-group mb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <label for="password" class="form-label fw-semibold text-secondary small">Password</label>
                        <a href="<?= url('/forgot-password') ?>" class="small text-decoration-none text-primary">Forgot?</a>
                    </div>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-lock"></i></span>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control border-start-0 ps-0"
                            placeholder="••••••••"
                            required
                            autocomplete="current-password"
                        >
                    </div>
                </div>

                <div class="form-actions mt-4">
                    <button type="submit" class="btn btn-primary w-100 py-2 shadow-sm">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Sign In to Account
                    </button>
                </div>
            </form>

            <div class="text-center mt-3 small text-muted">
                Don't have an account? <a href="<?= url('/register') ?>" class="text-primary fw-semibold text-decoration-none">Sign up</a>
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