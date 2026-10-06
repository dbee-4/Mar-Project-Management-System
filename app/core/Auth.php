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

        return $id !== null ? (int) $id : null;
    }

    /**
     * Get the logged-in user's role.
     */
    public static function role(): ?string
    {
        return Session::get('role');
    }

    /**
     * Check whether the user has a specific role.
     */
    public static function hasRole(string $role): bool
    {
        return self::role() === $role;
    }

    /**
     * Require authentication.
     */
    public static function requireAuth(): void
    {
        if (!self::check()) {
            header('Location: /marproject1/public/login');
            exit;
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

        header('Location: /marproject1/public/login');
        exit;
    }
}