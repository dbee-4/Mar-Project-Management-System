<?php

/**
 * MAR Solutions
 * Application Configuration
 */

// --------------------------------------------------
// Basic Paths
// --------------------------------------------------

define('ROOT_PATH', dirname(__DIR__));

define('APP_PATH', ROOT_PATH . '/app');

define('CONFIG_PATH', ROOT_PATH . '/config');

define('DATABASE_PATH', ROOT_PATH . '/database');

define('PUBLIC_PATH', ROOT_PATH . '/public');

define('STORAGE_PATH', ROOT_PATH . '/storage');

define('VIEW_PATH', APP_PATH . '/views');


// --------------------------------------------------
// Load Environment Variables
// --------------------------------------------------

$envFile = ROOT_PATH . '/.env';

if (file_exists($envFile)) {

    $envLines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($envLines as $line) {

        $line = trim($line);

        // Ignore comments
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }

        // Ignore invalid lines
        if (!str_contains($line, '=')) {
            continue;
        }

        [$key, $value] = explode('=', $line, 2);

        $key = trim($key);
        $value = trim($value);

        // Remove surrounding quotes
        $value = trim($value, "\"'");

        $_ENV[$key] = $value;
        $_SERVER[$key] = $value;
    }
}


// --------------------------------------------------
// Application Settings
// --------------------------------------------------

define(
    'APP_NAME',
    $_ENV['APP_NAME'] ?? 'Mar Ephraem Digital Solutions'
);

define(
    'APP_ENV',
    $_ENV['APP_ENV'] ?? 'development'
);

define(
    'APP_DEBUG',
    filter_var(
        $_ENV['APP_DEBUG'] ?? true,
        FILTER_VALIDATE_BOOLEAN
    )
);

define(
    'APP_URL',
    rtrim(
        $_ENV['APP_URL'] ?? 'http://localhost/marproject1/public',
        '/'
    )
);

define(
    'APP_TIMEZONE',
    $_ENV['APP_TIMEZONE'] ?? 'Asia/Kolkata'
);


// --------------------------------------------------
// Set Timezone
// --------------------------------------------------

date_default_timezone_set(APP_TIMEZONE);


// --------------------------------------------------
// Error Reporting
// --------------------------------------------------

if (APP_DEBUG) {

    error_reporting(E_ALL);

    ini_set('display_errors', '1');

} else {

    error_reporting(0);

    ini_set('display_errors', '0');
}


// --------------------------------------------------
// Session
// --------------------------------------------------

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


// --------------------------------------------------
// Autoloader
// --------------------------------------------------

spl_autoload_register(function ($className) {

    $directories = [
        APP_PATH . '/core/',
        APP_PATH . '/controllers/',
        APP_PATH . '/models/'
    ];

    foreach ($directories as $directory) {

        $file = $directory . $className . '.php';

        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});


// --------------------------------------------------
// Helpers
// --------------------------------------------------

require_once APP_PATH . '/helpers/url.php';
require_once APP_PATH . '/helpers/auth.php';
require_once APP_PATH . '/helpers/validation.php';
require_once APP_PATH . '/helpers/file.php';