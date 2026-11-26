<?php

/**
 * Check whether the user is logged in.
 */
function isLoggedIn(): bool
{
    return Auth::check();
}

/**
 * Get the currently logged-in user.
 */
function currentUser(): ?array
{
    return Auth::user();
}

/**
 * Get the current user's ID.
 */
function currentUserId(): ?int
{
    return Auth::id();
}

/**
 * Get the current user's role.
 */
function currentUserRole(): ?string
{
    return Auth::role();
}

/**
 * Check whether the current user has a specific role.
 */
function userHasRole(string $role): bool
{
    return Auth::hasRole($role);
}

/**
 * Require the user to be logged in.
 */
function requireLogin(): void
{
    Auth::requireAuth();
}

/**
 * Require a specific role.
 */
function requireRole(string $role): void
{
    Auth::requireRole($role);
}

/**
 * Check if current user is an Admin.
 */
function isAdmin(): bool
{
    return Auth::isAdmin();
}

/**
 * Check if current user is a Project Manager or Admin.
 */
function isManager(): bool
{
    return Auth::isManager();
}

/**
 * Check if current user is a Team Member.
 */
function isTeamMember(): bool
{
    return Auth::isTeamMember();
}

/**
 * Check if current user is a Trainee.
 */
function isTrainee(): bool
{
    return Auth::isTrainee();
}

/**
 * Block Trainee users from accessing restricted project/company modules.
 */
function requireNonTrainee(): void
{
    requireLogin();
    if (isTrainee()) {
        Session::flash('error', 'Access restricted. Your account is currently a Trainee; please contact an Administrator.');
        redirectTo('dashboard');
    }
}

/**
 * Helper to get or set a flash message.
 */
function flash(string $key, ?string $message = null): ?string
{
    return Session::flash($key, $message);
}