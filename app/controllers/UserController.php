<?php

class UserController extends Controller
{
    /**
     * Admin-only list of all users and signup details.
     */
    public function index(): void
    {
        requireRole('ADMIN');

        $users = (new User())->getAllUsers();

        $this->view('users/index', [
            'pageTitle' => 'Users & Role Management',
            'users' => $users
        ]);
    }

    /**
     * Admin-only role & status update.
     */
    public function updateRole(): void
    {
        requireRole('ADMIN');

        $userId = (int) ($_POST['user_id'] ?? 0);
        $role = trim($_POST['role'] ?? '');
        $status = trim($_POST['status'] ?? 'ACTIVE');

        $allowedRoles = ['ADMIN', 'PROJECT_MANAGER', 'TEAM_MEMBER', 'TRAINEE'];
        $allowedStatuses = ['ACTIVE', 'INACTIVE'];

        if ($userId <= 0 || !in_array($role, $allowedRoles, true) || !in_array($status, $allowedStatuses, true)) {
            Session::flash('error', 'Invalid user, role, or status selection.');
            redirectTo('users');
        }

        if ($userId === currentUserId() && $role !== 'ADMIN') {
            Session::flash('error', 'You cannot remove your own Administrator role.');
            redirectTo('users');
        }

        (new User())->updateRoleAndStatus($userId, $role, $status);

        if ($userId === currentUserId()) {
            Auth::refreshUser();
        }

        Session::flash('success', 'User role and status updated successfully.');
        redirectTo('users');
    }

    /**
     * Admin-only bulk role & status update.
     */
    public function bulkUpdateRole(): void
    {
        requireRole('ADMIN');

        $userIds = array_values(array_unique(array_filter(array_map('intval', $_POST['user_ids'] ?? []))));
        $role = trim($_POST['role'] ?? '');
        $status = trim($_POST['status'] ?? 'ACTIVE');

        $allowedRoles = ['ADMIN', 'PROJECT_MANAGER', 'TEAM_MEMBER', 'TRAINEE'];
        $allowedStatuses = ['ACTIVE', 'INACTIVE'];

        if (empty($userIds)) {
            Session::flash('error', 'Please select at least one user for bulk update.');
            redirectTo('users');
        }

        if (!in_array($role, $allowedRoles, true) || !in_array($status, $allowedStatuses, true)) {
            Session::flash('error', 'Invalid role or status selection.');
            redirectTo('users');
        }

        $userModel = new User();
        $updated = 0;
        $skippedSelf = false;

        foreach ($userIds as $uid) {
            if ($uid === currentUserId() && $role !== 'ADMIN') {
                $skippedSelf = true;
                continue;
            }
            $userModel->updateRoleAndStatus($uid, $role, $status);
            $updated++;
        }

        $msg = $updated . ' user(s) updated.';
        if ($skippedSelf) {
            $msg .= ' (Skipped your own Admin role.)';
        }
        Session::flash('success', $msg);
        redirectTo('users');
    }
}
