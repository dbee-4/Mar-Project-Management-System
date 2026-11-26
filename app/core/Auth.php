<?php

class Auth
{
    /**
     * Attempt to log in a user.
     */
    public static function attempt(
        string $email,
        string $password
    ): bool {
        $userModel = new User();

        $user = $userModel->findByEmail($email);

        if (!$user) {
            return false;
        }

        if (
            isset($user['status'])
            && $user['status'] !== 'ACTIVE'
        ) {
            return false;
        }

        if (!password_verify($password, $user['password'])) {
            return false;
        }

        Session::set('user', $user);
        Session::set('user_id', $user['id']);

        if (isset($user['role'])) {
            Session::set('role', $user['role']);
        }

        // Record first daily login attendance for all users (including Admin)
        if (class_exists('Attendance')) {
            (new Attendance())->recordFirstLogin($user);
        }

        return true;
    }

    /**
     * Check whether a user is logged in.
     */
    public static function check(): bool
    {
        return Session::has('user_id');
    }

    /**
     * Get the logged-in user.
     */
    public static function user(): ?array
    {
        return Session::get('user');
    }

    /**
     * Get the logged-in user's ID.
     */
    public static function id(): ?int
    {
        $id = Session::get('user_id');

        if ($id !== null) {
            return (int) $id;
        }

        $user = self::user();
        return isset($user['id']) ? (int) $user['id'] : null;
    }

    /**
     * Get the logged-in user's role.
     */
    public static function role(): ?string
    {
        $role = Session::get('role');

        if ($role !== null) {
            return $role;
        }

        $user = self::user();
        return $user['role'] ?? null;
    }

    /**
     * Check whether the user has a specific role.
     */
    public static function hasRole(string $role): bool
    {
        return self::role() === $role;
    }

    /**
     * Check if user is an Administrator.
     */
    public static function isAdmin(): bool
    {
        return self::role() === 'ADMIN';
    }

    /**
     * Check if user is a Project Manager or Admin.
     */
    public static function isManager(): bool
    {
        $role = self::role();
        return $role === 'ADMIN' || $role === 'PROJECT_MANAGER';
    }

    /**
     * Check if user is a Team Member.
     */
    public static function isTeamMember(): bool
    {
        return self::role() === 'TEAM_MEMBER';
    }

    /**
     * Check if user is a Trainee.
     */
    public static function isTrainee(): bool
    {
        return self::role() === 'TRAINEE';
    }

    /**
     * Refresh the logged-in user session from DB.
     */
    public static function refreshUser(): void
    {
        $id = self::id();
        if ($id !== null) {
            $fresh = (new User())->findById($id);
            if ($fresh) {
                Session::set('user', $fresh);
                Session::set('role', $fresh['role']);
            }
        }
    }

    /**
     * Require authentication.
     */
    public static function requireAuth(): void
    {
        if (!self::check()) {
            redirectTo('login');
        }
    }

    /**
     * Require a specific role.
     */
    public static function requireRole(string $role): void
    {
        self::requireAuth();

        if (!self::hasRole($role)) {
            http_response_code(403);

            echo '403 - Access Denied';
            exit;
        }
    }

    /**
     * Log the user out.
     */
    public static function logout(): void
    {
        Session::destroy();
        redirectTo('login');
    }
}