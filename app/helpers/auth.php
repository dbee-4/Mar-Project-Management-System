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