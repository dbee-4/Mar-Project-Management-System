<?php
/**
 * MAR Solutions
 * Login Page
 */

$error = $_SESSION['_flash']['error'] ?? null;
$success = $_SESSION['_flash']['success'] ?? null;

// Clear flash messages after reading
unset($_SESSION['_flash']['error']);
unset($_SESSION['_flash']['success']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Login - <?= htmlspecialchars(APP_NAME) ?></title>

    <link
        rel="stylesheet"
        href="<?= asset('css/style.css') ?>"
    >

    <link
        rel="stylesheet"
        href="<?= asset('css/forms.css') ?>"
    >
</head>

<body>

    <main class="auth-page">

        <div class="auth-container">

            <div class="auth-card">

                <div class="auth-header">

                    <h1><?= htmlspecialchars(APP_NAME) ?></h1>

                    <p>
                        Project Management System
                    </p>

                </div>


                <?php if ($error): ?>

                    <div class="alert alert-error">
                        <?= htmlspecialchars($error) ?>
                    </div>

                <?php endif; ?>


                <?php if ($success): ?>

                    <div class="alert alert-success">
                        <?= htmlspecialchars($success) ?>
                    </div>

                <?php endif; ?>


                <form
                    method="POST"
                    action="<?= url('/login') ?>"
                    class="auth-form"
                >

                    <div class="form-group">

                        <label for="email">
                            Email
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="Enter your email"
                            required
                            autocomplete="email"
                        >

                    </div>


                    <div class="form-group">

                        <label for="password">
                            Password
                        </label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Enter your password"
                            required
                            autocomplete="current-password"
                        >

                    </div>


                    <div class="form-actions">

                        <button
                            type="submit"
                            class="btn btn-primary"
                        >
                            Login
                        </button>

                    </div>


                    <div class="auth-links">

                        <a href="<?= url('/forgot-password') ?>">
                            Forgot Password?
                        </a>

                    </div>

                </form>

            </div>

        </div>

    </main>

</body>

</html>