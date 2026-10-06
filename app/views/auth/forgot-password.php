<?php
/**
 * MAR Solutions
 * Forgot Password Page
 */

$error = $_SESSION['flash']['error'] ?? null;
$success = $_SESSION['flash']['success'] ?? null;

// Clear flash messages after reading
unset($_SESSION['flash']['error']);
unset($_SESSION['flash']['success']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Forgot Password - <?= htmlspecialchars(APP_NAME) ?>
    </title>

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

                    <h1>Forgot Password</h1>

                    <p>
                        Enter your email address to reset your password.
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
                    action="<?= url('/forgot-password') ?>"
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


                    <div class="form-actions">

                        <button
                            type="submit"
                            class="btn btn-primary"
                        >
                            Send Reset Link
                        </button>

                    </div>


                    <div class="auth-links">

                        <a href="<?= url('/login') ?>">
                            Back to Login
                        </a>

                    </div>

                </form>

            </div>

        </div>

    </main>

</body>

</html>