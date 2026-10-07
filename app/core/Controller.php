<?php

class Controller
{
    /**
     * Load a view.
     */
    protected function view(
        string $view,
        array $data = [],
        bool $useLayout = true
    ): void {
        $viewFile = VIEW_PATH . '/' . $view . '.php';

        if (!file_exists($viewFile)) {
            throw new RuntimeException(
                "View not found: {$viewFile}"
            );
        }

        extract($data);

        if ($useLayout) {
            // Buffer the view content
            ob_start();
            require $viewFile;
            $viewContent = ob_get_clean();

            $pageTitle = $pageTitle ?? $title ?? APP_NAME;

            require VIEW_PATH . '/layouts/header.php';
            require VIEW_PATH . '/layouts/sidebar.php';

            echo '<div class="app-main-wrapper" id="appMainWrapper">';
            require VIEW_PATH . '/layouts/navbar.php';

            echo '<main class="main-content" id="mainContent">';
            echo $viewContent;
            echo '</main>';

            echo '</div><!-- /.app-main-wrapper -->';

            require VIEW_PATH . '/layouts/footer.php';
        } else {
            require $viewFile;
        }
    }

    /**
     * Redirect to another URL.
     */
    protected function redirect(string $url): never
    {
        header('Location: ' . $url);
        exit;
    }

    /**
     * Redirect back to the previous page.
     */
    protected function back(): never
    {
        $url = $_SERVER['HTTP_REFERER'] ?? '/';

        header('Location: ' . $url);
        exit;
    }
}