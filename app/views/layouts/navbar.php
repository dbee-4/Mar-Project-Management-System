<header class="top-navbar">

    <div class="navbar-left">

        <button
            type="button"
            class="sidebar-toggle"
            id="sidebarToggle"
            aria-label="Toggle sidebar"
        >
            ☰
        </button>

        <a
            href="<?= url('/dashboard') ?>"
            class="navbar-brand"
        >
            <?= htmlspecialchars(APP_NAME) ?>
        </a>

    </div>

    <div class="navbar-right">

        <?php if (Auth::check()): ?>

            <span class="navbar-user">
                <?= htmlspecialchars(Auth::user()['name'] ?? 'User') ?>
            </span>

            <a
                href="<?= url('/logout') ?>"
                class="logout-link"
            >
                Logout
            </a>

        <?php endif; ?>

    </div>

</header>