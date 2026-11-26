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
}
