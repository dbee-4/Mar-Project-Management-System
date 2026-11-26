<?php

class NotificationController extends Controller
{
    /**
     * Mark a single notification as read and redirect to its link.
     */
    public function read(): void
    {
        requireLogin();

        $id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
        $redirect = trim($_GET['redirect'] ?? '/dashboard');
        if ($id > 0) {
            (new Notification())->markRead($id, (int) currentUserId());
        }

        $this->redirect(url($redirect));
    }

    /**
     * Mark all notifications as read for the current user.
     */
    public function markAllRead(): void
    {
        requireLogin();

        (new Notification())->markAllRead((int) currentUserId());
        $this->back();
    }
}
