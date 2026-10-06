<?php

/**
 * Generate a URL for the application.
 */
function url(string $path = ''): string
{
    $baseUrl = '/marproject1/public';

    $path = trim($path, '/');

    if ($path === '') {
        return $baseUrl . '/';
    }

    return $baseUrl . '/' . $path;
}

function asset(string $path): string
{
    $baseUrl = '/marproject1/public';

    $path = trim($path, '/');

    return $baseUrl . '/assets/' . $path;
}


/**
 * Redirect to an application URL.
 */
function redirectTo(string $path): never
{
    header('Location: ' . url($path));
    exit;
}