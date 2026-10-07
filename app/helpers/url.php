<?php

/**
 * MAR Solutions - URL Helpers
 */

/**
 * Get base URL path for the application.
 */
function getBaseUrl(): string
{
    if (defined('APP_URL') && !empty(APP_URL)) {
        $path = parse_url(APP_URL, PHP_URL_PATH);
        if ($path !== null && $path !== false && $path !== '') {
            return rtrim($path, '/');
        }
    }

    if (isset($_SERVER['SCRIPT_NAME'])) {
        $dir = dirname($_SERVER['SCRIPT_NAME']);
        $normalized = rtrim(str_replace('\\', '/', $dir), '/');
        if ($normalized !== '' && $normalized !== '.') {
            return $normalized;
        }
    }

    return '';
}

/**
 * Generate a URL for the application.
 */
function url(string $path = ''): string
{
    $baseUrl = getBaseUrl();
    $path = trim($path, '/');

    if ($path === '') {
        return $baseUrl !== '' ? $baseUrl . '/' : '/';
    }

    return ($baseUrl !== '' ? $baseUrl : '') . '/' . $path;
}

/**
 * Generate an asset URL.
 */
function asset(string $path): string
{
    $baseUrl = getBaseUrl();
    $path = trim($path, '/');

    return ($baseUrl !== '' ? $baseUrl : '') . '/assets/' . $path;
}

/**
 * Redirect to an application URL.
 */
function redirectTo(string $path): never
{
    header('Location: ' . url($path));
    exit;
}