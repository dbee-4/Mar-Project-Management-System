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
            require VIEW_PATH . '/layouts/header.php';
            require VIEW_PATH . '/layouts/navbar.php';
            require VIEW_PATH . '/layouts/sidebar.php';

            require $viewFile;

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